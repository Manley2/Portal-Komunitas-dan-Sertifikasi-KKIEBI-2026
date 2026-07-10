<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\SertifikasiRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SertifikasiRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_is_accessible(): void
    {
        $this->get(route('pendaftaran.sertifikasi'))
            ->assertOk()
            ->assertSeeText('Pendaftaran Sertifikasi');
    }

    public function test_user_can_submit_registration_data(): void
    {
        Storage::fake('public');

        $payload = [
            'nama' => 'Satria Purnama',
            'nip' => '198900123',
            'status_pegawai' => 'Tetap',
            'program_studi' => 'Teknik Logistik',
            'kategori' => 'Pelatihan dan Sertifikasi',
            'judul_sertifikasi' => 'Sertifikasi Cloud Practitioner',
            'waktu_pelaksanaan' => '09:00 - 12:00',
            'tempat' => 'Online',
            'penyelenggara' => 'LSP Digital',
            'cp_penyelenggara' => '081234567899',
            'web_penyelenggara' => 'https://lsp-digital.example.com',
            'biaya' => 'Rp1.000.000',
            'justifikasi_pemilihan_judul' => 'Sertifikasi ini relevan dengan roadmap pembelajaran.',
            'email' => 'satria.purnama@example.com',
            'whatsapp' => '089876543210',
            'tanggal_pelaksanaan' => '2025-05-20',
            'poster_sertifikasi' => $this->fakePoster(),
        ];

        $response = $this->post(route('pendaftaran.sertifikasi.store'), $payload);

        $expectedStatus = 'Terima kasih! Data pendaftaran sertifikasi Anda telah kami terima. Kami akan segera menghubungi Anda untuk informasi selanjutnya. Untuk briefing jadwal belajar dan pengumpulan berkas, segera gabung ke channel WhatsApp ' . config('komunitas.sertifikasi.name') . '.';

        $response
            ->assertRedirect(route('pendaftaran.sertifikasi'))
            ->assertSessionHas('status', $expectedStatus);

        $registration = SertifikasiRegistration::first();

        $this->assertNotNull($registration);
        $this->assertEquals('Satria Purnama', $registration->nama);
        $this->assertEquals('198900123', $registration->nip);
        $this->assertEquals('Teknik Logistik', $registration->program_studi);
        $this->assertEquals('089876543210', $registration->whatsapp);
        $this->assertEquals('2025-05-20', $registration->tanggal_pelaksanaan);
        Storage::disk('public')->assertExists($registration->poster_path);
    }

    public function test_user_can_submit_certification_registration_with_plus_62_number(): void
    {
        Storage::fake('public');

        $payload = [
            'nama' => 'Gilang Raharja',
            'nip' => '199900001',
            'status_pegawai' => 'Kontrak',
            'program_studi' => 'Bisnis Digital',
            'kategori' => 'Pelatihan dan Sertifikasi',
            'judul_sertifikasi' => 'Sertifikasi Data Analyst',
            'waktu_pelaksanaan' => '13:00 - 16:00',
            'tempat' => 'Hybrid',
            'penyelenggara' => 'LSP Teknologi',
            'cp_penyelenggara' => '081233445566',
            'web_penyelenggara' => 'https://lsp-teknologi.example.com',
            'biaya' => 'Rp1.200.000',
            'justifikasi_pemilihan_judul' => 'Mendukung kebutuhan pembelajaran analitik data.',
            'email' => 'gilang.raharja@example.com',
            'whatsapp' => '+628229991111',
            'tanggal_pelaksanaan' => '2025-06-15',
            'poster_sertifikasi' => $this->fakePoster('poster-plus.png'),
        ];

        $response = $this->post(route('pendaftaran.sertifikasi.store'), $payload);

        $response
            ->assertRedirect(route('pendaftaran.sertifikasi'))
            ->assertSessionHas('status');

        $registration = SertifikasiRegistration::first();

        $this->assertNotNull($registration);
        $this->assertEquals('Gilang Raharja', $registration->nama);
        $this->assertEquals('199900001', $registration->nip);
        $this->assertEquals('Bisnis Digital', $registration->program_studi);
        $this->assertEquals('+628229991111', $registration->whatsapp);
        $this->assertEquals('2025-06-15', $registration->tanggal_pelaksanaan);
        Storage::disk('public')->assertExists($registration->poster_path);
    }

    public function test_certification_registration_rejects_invalid_whatsapp_number(): void
    {
        Storage::fake('public');

        $payload = [
            'nama' => 'Hani Putri',
            'nip' => '199900999',
            'status_pegawai' => 'Tetap',
            'program_studi' => 'Sistem Informasi',
            'kategori' => 'Pelatihan dan Sertifikasi',
            'judul_sertifikasi' => 'Sertifikasi UI/UX',
            'waktu_pelaksanaan' => '10:00 - 12:00',
            'tempat' => 'Offline',
            'penyelenggara' => 'LSP Kreatif',
            'cp_penyelenggara' => '081277788899',
            'web_penyelenggara' => 'https://lsp-kreatif.example.com',
            'biaya' => 'Rp900.000',
            'justifikasi_pemilihan_judul' => 'Mendukung penguatan kompetensi desain.',
            'email' => 'hani.putri@example.com',
            'whatsapp' => '98765',
            'tanggal_pelaksanaan' => '2025-06-20',
            'poster_sertifikasi' => $this->fakePoster('invalid-wa.png'),
        ];

        $this->post(route('pendaftaran.sertifikasi.store'), $payload)
            ->assertSessionHasErrors('whatsapp');

        $this->assertDatabaseCount('sertifikasi_registrations', 0);
    }

    public function test_admin_dashboard_displays_registration_records(): void
    {
        $admin = Admin::factory()->create();

        $registration = SertifikasiRegistration::factory()->create([
            'nama' => 'Nadya Kusuma',
            'nip' => '19981112223',
            'program_studi' => 'RPL',
            'whatsapp' => '082233445566',
            'tanggal_pelaksanaan' => '2025-07-10',
        ]);

        $this->actingAs($admin, 'admin')->get(route('admin.sertifikasi'))
            ->assertOk()
            ->assertSeeText($registration->nama)
            ->assertSeeText($registration->nip)
            ->assertSeeText($registration->tanggal_pelaksanaan);
    }

    private function fakePoster(string $name = 'poster.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO6p0X8AAAAASUVORK5CYII=', true) ?: ''
        );
    }
}
