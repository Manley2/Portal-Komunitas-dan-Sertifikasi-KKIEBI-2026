<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminSertifikasiFormController extends Controller
{
    private const CONFIG_FILE = 'sertifikasi_form.json';

    public static function getDefaultConfig(): array
    {
        return [
            'title' => 'Pendaftaran Sertifikasi',
            'description' => 'Formulir ini digunakan untuk pendataan dosen yang akan mengikuti jadwal sertifikasi di Kawasan Kampus RIIB. Mohon isi informasi berikut dengan lengkap sesuai identitas dan kebutuhan sertifikasi Anda agar tim dapat memverifikasi data dengan akurat.',
            'instruction_header' => 'Harap diperhatikan sebelum mengisi formulir:',
            'instruction_list' => "Pastikan nama dan NIP sesuai dengan data resmi institusi.\nGunakan email dan nomor WhatsApp aktif agar mudah dihubungi oleh tim sertifikasi.\nSiapkan poster sertifikasi yang relevan untuk dilampirkan pada formulir.",
            'footer_note' => 'Setelah formulir dikirim, tim sertifikasi akan menghubungi melalui email dan WhatsApp untuk proses verifikasi dan penjadwalan sesi.',
            'fields' => [
                'nama' => ['label' => '1. Nama Lengkap', 'placeholder' => 'Tuliskan nama lengkap Anda', 'required' => true, 'visible' => true],
                'nip' => ['label' => '2. NIP', 'placeholder' => 'Masukkan NIP aktif', 'required' => true, 'visible' => true],
                'whatsapp' => ['label' => '3. Nomor WhatsApp', 'placeholder' => 'Contoh: 0812-3456-7890 atau +62812-3456-7890', 'required' => true, 'visible' => true],
                'status_pegawai' => ['label' => '4. Status Pegawai', 'placeholder' => 'Contoh: Tetap, Kontrak, atau lainnya', 'required' => true, 'visible' => true],
                'program_studi' => ['label' => '5. Lokasi Kerja / Homebase Prodi', 'placeholder' => '', 'required' => true, 'visible' => true],
                'kategori' => ['label' => '6. Kategori', 'placeholder' => 'Contoh: Pelatihan dan Sertifikasi', 'required' => true, 'visible' => true],
                'judul_sertifikasi' => ['label' => '7. Judul Sertifikasi', 'placeholder' => 'Tuliskan judul sertifikasi yang dipilih', 'required' => true, 'visible' => true],
                'tanggal_pelaksanaan' => ['label' => '8. Hari, Tanggal Pelaksanaan', 'placeholder' => '', 'required' => true, 'visible' => true],
                'waktu_pelaksanaan' => ['label' => '9. Waktu Pelaksanaan (Jam)', 'placeholder' => '', 'required' => true, 'visible' => true],
                'tempat' => ['label' => '10. Tempat', 'placeholder' => 'Contoh: Online via Zoom atau Gedung A', 'required' => true, 'visible' => true],
                'penyelenggara' => ['label' => '11. Penyelenggara', 'placeholder' => 'Nama institusi penyelenggara', 'required' => true, 'visible' => true],
                'cp_penyelenggara' => ['label' => '12. CP Penyelenggara', 'placeholder' => 'Contoh: 0812-3456-7890', 'required' => true, 'visible' => true],
                'biaya' => ['label' => '13. Biaya', 'placeholder' => 'Contoh: Rp1.500.000', 'required' => true, 'visible' => true],
                'justifikasi_pemilihan_judul' => ['label' => '14. Justifikasi Pemilihan Judul', 'placeholder' => 'Jelaskan alasan memilih judul sertifikasi tersebut', 'required' => true, 'visible' => true],
                'email' => ['label' => '15. Email Aktif', 'placeholder' => 'nama@kampus.ac.id', 'required' => true, 'visible' => true],
                'web_penyelenggara' => ['label' => '16. WEB Penyelenggara', 'placeholder' => 'Contoh: https://penyelenggara.com', 'required' => true, 'visible' => true],
                'poster_sertifikasi' => ['label' => '17. Unggah Poster Sertifikasi (gambar)', 'placeholder' => '', 'required' => true, 'visible' => true],
            ],
        ];
    }

    public static function getConfig(): array
{
    $defaults = self::getDefaultConfig();

    if (Storage::disk('local')->exists(self::CONFIG_FILE)) {
        $json = Storage::disk('local')->get(self::CONFIG_FILE);
        $data = json_decode($json, true);

        if (is_array($data)) {
            $config = array_merge($defaults, $data);

            $savedFields = $data['fields'] ?? [];
            $orderedFields = [];

            foreach ($defaults['fields'] as $key => $defaultField) {
                $orderedFields[$key] = array_merge(
                    $defaultField,
                    $savedFields[$key] ?? []
                );
            }

            foreach ($savedFields as $key => $field) {
                if (! array_key_exists($key, $orderedFields)) {
                    $orderedFields[$key] = $field;
                }
            }

            $config['fields'] = $orderedFields;

            return $config;
        }
    }

    return $defaults;
}

    public function index(): View
    {
        $config = self::getConfig();

        return view('modules.admin.sertifikasi-form', [
            'activeTab' => 'form_sertifikasi',
            'config' => $config,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'instruction_header' => ['required', 'string', 'max:255'],
            'instruction_list' => ['required', 'string'],
            'footer_note' => ['required', 'string'],
            'fields' => ['required', 'array'],
            'fields.*.label' => ['required', 'string', 'max:255'],
            'fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'fields.*.required' => ['nullable', 'string'],
            'fields.*.visible' => ['nullable', 'string'],
        ]);

        if (isset($validated['fields'])) {
            foreach ($validated['fields'] as $key => $field) {
                $validated['fields'][$key]['required'] = filter_var($field['required'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $validated['fields'][$key]['visible'] = filter_var($field['visible'] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        }

        Storage::disk('local')->put(self::CONFIG_FILE, json_encode($validated, JSON_PRETTY_PRINT));

        return redirect()->route('admin.form_sertifikasi')->with('status', 'Pengaturan form sertifikasi berhasil diperbarui.');
    }
}
