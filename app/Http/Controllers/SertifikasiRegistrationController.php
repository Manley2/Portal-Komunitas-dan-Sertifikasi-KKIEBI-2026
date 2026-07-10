<?php

namespace App\Http\Controllers;

use App\Models\SertifikasiRegistration;
use App\Rules\IndonesianPhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikasiRegistrationController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create(): View
    {
        $config = \App\Http\Controllers\AdminSertifikasiFormController::getConfig();

        return view('modules.sertifikasi.pendaftaran-sertifikasi', [
            'config' => $config,
        ]);
    }

    /**
     * Store a new certification registration.
     */
   public function store(Request $request): RedirectResponse
{
    $config = \App\Http\Controllers\AdminSertifikasiFormController::getConfig();
    $fieldsConfig = $config['fields'] ?? [];

    $normalizePhone = function (?string $value) {
        if ($value === null) {
            return null;
        }

        // Hapus spasi, strip, dan tanda kurung
        $value = preg_replace('/[\s\-\(\)]/', '', $value);

        // Jika user mengetik +620857..., ubah menjadi +62857...
        $value = preg_replace('/^\+620/', '+62', $value);

        return $value;
    };

    $request->merge([
        'whatsapp' => $normalizePhone($request->input('whatsapp')),
        'cp_penyelenggara' => $normalizePhone($request->input('cp_penyelenggara')),
    ]);
        

        $getRule = function ($fieldName, $defaultRules) use ($fieldsConfig) {
            $fieldConfig = $fieldsConfig[$fieldName] ?? [];
            $isVisible = $fieldConfig['visible'] ?? true;
            $isRequired = $fieldConfig['required'] ?? true;

            if (!$isVisible) {
                return ['nullable'];
            }

            $rules = [];
            if ($isRequired) {
                $rules[] = 'required';
            } else {
                $rules[] = 'nullable';
            }

            return array_merge($rules, $defaultRules);
        };

        $validated = $request->validate([
            'nama' => $getRule('nama', ['string', 'max:255']),
            'nip' => $getRule('nip', ['string', 'max:255']),
            'email' => $getRule('email', ['email', 'max:255']),
            'program_studi' => $getRule('program_studi', ['string', 'max:255']),
            'whatsapp' => $getRule('whatsapp', ['string', 'max:255', new IndonesianPhoneNumber()]),
            'status_pegawai' => $getRule('status_pegawai', ['string', 'max:255']),
            'kategori' => $getRule('kategori', ['string', 'max:255']),
            'judul_sertifikasi' => $getRule('judul_sertifikasi', ['string', 'max:255']),
            'waktu_pelaksanaan' => $getRule('waktu_pelaksanaan', ['string', 'max:255']),
            'tempat' => $getRule('tempat', ['string', 'max:255']),
            'penyelenggara' => $getRule('penyelenggara', ['string', 'max:255']),
            'cp_penyelenggara' => $getRule('cp_penyelenggara', ['string', 'max:255']),
            'web_penyelenggara' => $getRule('web_penyelenggara', ['string', 'max:255']),
            'biaya' => $getRule('biaya', ['string', 'max:255']),
            'justifikasi_pemilihan_judul' => $getRule('justifikasi_pemilihan_judul', ['string', 'max:1000']),
            'tanggal_pelaksanaan' => $getRule('tanggal_pelaksanaan', ['date']),
            'poster_sertifikasi' => $getRule('poster_sertifikasi', ['image', 'max:2048']),
        ]);

        $posterPath = null;
        if (isset($validated['poster_sertifikasi'])) {
            $posterPath = $validated['poster_sertifikasi']->store('poster-sertifikasi', 'public');
        }

        $payload = [
            'nama' => $validated['nama'] ?? null,
            'nip' => $validated['nip'] ?? null,
            'email' => $validated['email'] ?? null,
            'program_studi' => $validated['program_studi'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'status_pegawai' => $validated['status_pegawai'] ?? null,
            'kategori' => $validated['kategori'] ?? null,
            'judul_sertifikasi' => $validated['judul_sertifikasi'] ?? null,
            'waktu_pelaksanaan' => $validated['waktu_pelaksanaan'] ?? null,
            'tempat' => $validated['tempat'] ?? null,
            'penyelenggara' => $validated['penyelenggara'] ?? null,
            'cp_penyelenggara' => $validated['cp_penyelenggara'] ?? null,
            'web_penyelenggara' => $validated['web_penyelenggara'] ?? null,
            'biaya' => $validated['biaya'] ?? null,
            'justifikasi_pemilihan_judul' => $validated['justifikasi_pemilihan_judul'] ?? null,
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? null,
            'poster_path' => $posterPath,
        ];

        SertifikasiRegistration::create($payload);

        $communityName = config('komunitas.sertifikasi.name');

        return redirect()
            ->route('pendaftaran.sertifikasi')
            ->with('status', "Terima kasih! Data pendaftaran sertifikasi Anda telah kami terima. Kami akan segera menghubungi Anda untuk informasi selanjutnya. Untuk briefing jadwal belajar dan pengumpulan berkas, segera gabung ke channel WhatsApp {$communityName}.");
    }

    /**
     * Display the certification registrations for admins.
     */
    public function index(): View
    {
        $sertifikasiTableExists = Schema::hasTable('sertifikasi_registrations');

        $sertifikasiRegistrations = $sertifikasiTableExists
            ? SertifikasiRegistration::latest()->get()
            : collect();

        return view('modules.admin.sertifikasi', [
            'activeTab' => 'sertifikasi',
            'tableExists' => $sertifikasiTableExists,
            'registrations' => $sertifikasiRegistrations,
        ]);
    }

    public function downloadAdminRegistrations(): StreamedResponse
    {
        $tableExists = Schema::hasTable('sertifikasi_registrations');

        $registrations = $tableExists
            ? SertifikasiRegistration::query()->latest()->get()
            : collect();

        $headers = [
            'No',
            'Nama',
            'NIP',
            'Email',
            'Lokasi Kerja / Homebase Prodi',
            'No. WhatsApp',
            'Status Pegawai',
            'Kategori',
            'Judul Sertifikasi',
            'Waktu Pelaksanaan',
            'Tempat',
            'Penyelenggara',
            'CP Penyelenggara',
            'Web Penyelenggara',
            'Biaya',
            'Justifikasi Pemilihan Judul',
            'Tanggal Pelaksanaan',
            'Poster Sertifikasi',
            'Tanggal Pendaftaran',
        ];

        return response()->streamDownload(function () use ($registrations, $headers) {
            $escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

            echo '<table border="1">';
            echo '<thead><tr>';

            foreach ($headers as $header) {
                echo '<th>' . $escape($header) . '</th>';
            }

            echo '</tr></thead>';
            echo '<tbody>';

            foreach ($registrations as $index => $registration) {
                $formattedDate = $registration->created_at
                    ? $registration->created_at->format('Y-m-d H:i:s')
                    : '';

                echo '<tr>';
                echo '<td>' . $escape($index + 1) . '</td>';
                echo '<td>' . $escape($registration->nama) . '</td>';
                echo '<td>' . $escape($registration->nip) . '</td>';
                echo '<td>' . $escape($registration->email) . '</td>';
                echo '<td>' . $escape($registration->program_studi) . '</td>';
                echo '<td>' . $escape($registration->whatsapp) . '</td>';
                echo '<td>' . $escape($registration->status_pegawai) . '</td>';
                echo '<td>' . $escape($registration->kategori) . '</td>';
                echo '<td>' . $escape($registration->judul_sertifikasi) . '</td>';
                echo '<td>' . $escape($registration->waktu_pelaksanaan) . '</td>';
                echo '<td>' . $escape($registration->tempat) . '</td>';
                echo '<td>' . $escape($registration->penyelenggara) . '</td>';
                echo '<td>' . $escape($registration->cp_penyelenggara) . '</td>';
                echo '<td>' . $escape($registration->web_penyelenggara) . '</td>';
                echo '<td>' . $escape($registration->biaya) . '</td>';
                echo '<td>' . $escape($registration->justifikasi_pemilihan_judul) . '</td>';
                echo '<td>' . $escape($registration->tanggal_pelaksanaan) . '</td>';

                $posterUrl = $registration->poster_path
                    ? Storage::disk('public')->url($registration->poster_path)
                    : '';

                echo '<td>' . ($posterUrl ? '<a href="' . $escape($posterUrl) . '">Lihat Poster</a>' : '-') . '</td>';
                echo '<td>' . $escape($formattedDate) . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }, 'data-pendaftaran-sertifikasi.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function showPoster(SertifikasiRegistration $sertifikasiRegistration): View|RedirectResponse
{
    $posterPath = $sertifikasiRegistration->poster_path;

    if (! $posterPath || ! Storage::disk('public')->exists($posterPath)) {
        return redirect()
            ->route('admin.sertifikasi')
            ->with('status', 'Poster sertifikasi tidak ditemukan.');
    }

    return view('modules.admin.sertifikasi-poster', [
        'posterUrl' => route('admin.sertifikasi.poster.file', $sertifikasiRegistration),
        'backUrl' => route('admin.sertifikasi'),
        'title' => 'Poster Sertifikasi',
    ]);
}


    public function showPosterFile(SertifikasiRegistration $sertifikasiRegistration)
{
    $posterPath = $sertifikasiRegistration->poster_path;

    if (! $posterPath || ! Storage::disk('public')->exists($posterPath)) {
        abort(404, 'Poster sertifikasi tidak ditemukan.');
    }

    return response()->file(Storage::disk('public')->path($posterPath));
}
    
    public function destroy(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('sertifikasi_registrations')) {
            return back()->with('status', 'Tabel pendaftaran sertifikasi belum tersedia.');
        }

        $validated = $request->validate([
            'ids' => ['array'],
            'ids.*' => ['integer'],
            'clear_all' => ['nullable', 'boolean'],
        ]);

        $clearAll = (bool) ($validated['clear_all'] ?? false);

        if ($clearAll) {
            SertifikasiRegistration::query()->delete();

            return back()->with('status', 'Semua data pendaftaran sertifikasi berhasil dihapus.');
        }

        $ids = $validated['ids'] ?? [];

        if (! empty($ids)) {
            SertifikasiRegistration::query()->whereIn('id', $ids)->delete();

            return back()->with('status', 'Data pendaftaran sertifikasi terpilih berhasil dihapus.');
        }

        return back()->with('status', 'Tidak ada data yang dipilih untuk dihapus.');
    }
}
