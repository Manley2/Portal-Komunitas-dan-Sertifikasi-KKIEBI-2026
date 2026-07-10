<?php

namespace App\Http\Controllers;

use App\Models\LombaRegistration;
use App\Rules\IndonesianPhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LombaRegistrationController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create(): View
    {
        $config = \App\Http\Controllers\AdminLombaFormController::getConfig();
        return view('modules.lomba.pendaftaran-lomba', [
            'config' => $config,
        ]);
    }

    public function downloadAdminRegistrations(): StreamedResponse
    {
        $tableExists = Schema::hasTable('lomba_registrations');

        $registrations = $tableExists
            ? LombaRegistration::query()->latest()->get()
            : collect();

        $headers = [
            'No',
            'Nama',
            'NIM',
            'Email',
            'Program Studi',
            'No. WhatsApp',
            'Peran Tim',
            'Status Tim',
            'Pernyataan Komitmen',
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
                echo '<td>' . $escape($registration->nim) . '</td>';
                echo '<td>' . $escape($registration->email) . '</td>';
                echo '<td>' . $escape($registration->program_studi) . '</td>';
                echo '<td>' . $escape($registration->whatsapp) . '</td>';
                echo '<td>' . $escape($registration->pilihan_peran) . '</td>';
                echo '<td>' . $escape($registration->status_tim) . '</td>';
                echo '<td>' . $escape($registration->pernyataan_komitmen ? 'Ya' : 'Tidak') . '</td>';
                echo '<td>' . $escape($formattedDate) . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }, 'data-pendaftaran-lomba.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * Store a new registration in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $config = \App\Http\Controllers\AdminLombaFormController::getConfig();
        $fieldsConfig = $config['fields'] ?? [];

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
            'nim' => $getRule('nim', ['string', 'max:255']),
            'email' => $getRule('email', ['email', 'max:255']),
            'program_studi' => $getRule('program_studi', ['string', 'max:255']),
            'whatsapp' => $getRule('whatsapp', ['string', 'max:255', new IndonesianPhoneNumber()]),
            'pilihan_peran' => $getRule('pilihan_peran', ['string', 'max:255']),
            'motivasi' => $getRule('motivasi', ['string']),
            'status_tim' => $getRule('status_tim', ['string', 'max:255']),
            'pernyataan_komitmen' => $getRule('pernyataan_komitmen', ['accepted']),
        ]);

        $payload = [
            'nama' => $validated['nama'] ?? null,
            'nim' => $validated['nim'] ?? null,
            'email' => $validated['email'] ?? null,
            'program_studi' => $validated['program_studi'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'pilihan_peran' => $validated['pilihan_peran'] ?? null,
            'motivasi' => $validated['motivasi'] ?? null,
            'status_tim' => $validated['status_tim'] ?? null,
            'pernyataan_komitmen' => isset($validated['pernyataan_komitmen']) ? (bool) $validated['pernyataan_komitmen'] : false,
        ];

        LombaRegistration::create($payload);

        $communityName = config('komunitas.lomba.name');

        return redirect()
            ->route('pendaftaran.lomba')
            ->with('status', "Terima kasih! Data pendaftaran komunitas Anda telah kami simpan. Kami akan segera menghubungi Anda melalui Whatsapp untuk informasi lebih lanjut.");
    }

    /**
     * Display a listing of the registrations for admins.
     */
    public function index(): View
    {
        $lombaTableExists = Schema::hasTable('lomba_registrations');

        $lombaRegistrations = $lombaTableExists
            ? LombaRegistration::latest()->get()
            : collect();

        return view('modules.admin.lomba', [
            'activeTab' => 'lomba',
            'tableExists' => $lombaTableExists,
            'registrations' => $lombaRegistrations,
        ]);
    }

    /**
     * Display a simplified dashboard for lecturers.
     */
    public function lecturerDashboard(Request $request): View
    {
        $lecturer = Auth::guard('lecturer')->user();

        $tableExists = Schema::hasTable('lomba_registrations');

        $registrations = collect();
        $statusOptions = collect();
        $roleOptions = collect();
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status_tim' => trim((string) $request->query('status_tim', '')),
            'pilihan_peran' => trim((string) $request->query('pilihan_peran', '')),
        ];

        if ($tableExists && $lecturer && filled($lecturer->program_studi)) {
            $baseQuery = LombaRegistration::query()
                ->where('program_studi', $lecturer->program_studi);

            $statusOptions = (clone $baseQuery)
                ->whereNotNull('status_tim')
                ->select('status_tim')
                ->distinct()
                ->orderBy('status_tim')
                ->pluck('status_tim')
                ->values();

            $dbRoleOptions = (clone $baseQuery)
                ->whereNotNull('pilihan_peran')
                ->select('pilihan_peran')
                ->distinct()
                ->orderBy('pilihan_peran')
                ->pluck('pilihan_peran')
                ->values();

            $roleOptions = collect(['Hustler', 'Hacker', 'Hipster'])
                ->merge($dbRoleOptions)
                ->filter(static fn ($value) => filled($value))
                ->map(static fn ($value) => trim((string) $value))
                ->unique(static fn ($value) => strtolower($value))
                ->values();

            if ($filters['q'] !== '') {
                $term = $filters['q'];
                $baseQuery->where(function ($query) use ($term) {
                    $like = '%' . $term . '%';
                    $query->where('nama', 'like', $like)
                        ->orWhere('nim', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('whatsapp', 'like', $like);
                });
            }

            if ($filters['status_tim'] !== '') {
                $baseQuery->where('status_tim', $filters['status_tim']);
            }

            if ($filters['pilihan_peran'] !== '') {
                $baseQuery->where('pilihan_peran', $filters['pilihan_peran']);
            }

            $registrations = $baseQuery
                ->latest()
                ->get();
        }

        $lecturerAccount = $lecturer
            ? [
                'name' => $lecturer->name,
                'email' => $lecturer->email,
                'phone' => $lecturer->phone,
                'program_studi' => $lecturer->program_studi,
            ]
            : null;

        return view('modules.dosen.lomba-dashboard', [
            'registrations' => $registrations,
            'tableExists' => $tableExists,
            'lecturerAccount' => $lecturerAccount,
            'filters' => $filters,
            'statusOptions' => $statusOptions,
            'roleOptions' => $roleOptions,
        ]);
    }

    public function downloadLecturerRegistrations(Request $request): StreamedResponse
    {
        $lecturer = Auth::guard('lecturer')->user();

        if (! $lecturer || blank($lecturer->program_studi)) {
            abort(403, 'Akun dosen belum memiliki informasi program studi.');
        }

        $tableExists = Schema::hasTable('lomba_registrations');

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status_tim' => trim((string) $request->query('status_tim', '')),
            'pilihan_peran' => trim((string) $request->query('pilihan_peran', '')),
        ];

        $registrations = collect();

        if ($tableExists) {
            $query = LombaRegistration::query()
                ->where('program_studi', $lecturer->program_studi);

            if ($filters['q'] !== '') {
                $term = $filters['q'];
                $query->where(function ($subQuery) use ($term) {
                    $like = '%' . $term . '%';
                    $subQuery->where('nama', 'like', $like)
                        ->orWhere('nim', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('whatsapp', 'like', $like);
                });
            }

            if ($filters['status_tim'] !== '') {
                $query->where('status_tim', $filters['status_tim']);
            }

            if ($filters['pilihan_peran'] !== '') {
                $query->where('pilihan_peran', $filters['pilihan_peran']);
            }

            $registrations = $query
                ->latest()
                ->get();
        }

        $headers = [
            'No',
            'Nama',
            'NIM',
            'Email',
            'Program Studi',
            'No. WhatsApp',
            'Peran Tim',
            'Status Tim',
            'Pernyataan Komitmen',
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
                echo '<td>' . $escape($registration->nim) . '</td>';
                echo '<td>' . $escape($registration->email) . '</td>';
                echo '<td>' . $escape($registration->program_studi) . '</td>';
                echo '<td>' . $escape($registration->whatsapp) . '</td>';
                echo '<td>' . $escape($registration->pilihan_peran) . '</td>';
                echo '<td>' . $escape($registration->status_tim) . '</td>';
                echo '<td>' . $escape($registration->pernyataan_komitmen ? 'Ya' : 'Tidak') . '</td>';
                echo '<td>' . $escape($formattedDate) . '</td>';
                echo '</tr>';
            }

            echo '</tbody>';
            echo '</table>';
        }, 'data-pendaftaran-lomba.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    public function updateLecturerAccount(Request $request): RedirectResponse
    {
        $lecturer = Auth::guard('lecturer')->user();

        if (! $lecturer) {
            abort(403, 'Akun dosen tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('dosens', 'email')->ignore($lecturer->id),
            ],
            'phone' => ['nullable', 'string', 'max:30', new IndonesianPhoneNumber()],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $payload = [
            'name' => $validated['name'],
        ];

        if (array_key_exists('email', $validated)) {
            $payload['email'] = $validated['email'];
        }

        if (array_key_exists('phone', $validated)) {
            $payload['phone'] = $validated['phone'];
        }

        $lecturer->fill($payload);

        if (! empty($validated['password'])) {
            $lecturer->password = Hash::make($validated['password']);
        }

        $lecturer->save();

        return back()->with('status', 'Informasi akun dosen berhasil diperbarui.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('lomba_registrations')) {
            return back()->with('status', 'Tabel pendaftaran lomba belum tersedia.');
        }

        $validated = $request->validate([
            'ids' => ['array'],
            'ids.*' => ['integer'],
            'clear_all' => ['nullable', 'boolean'],
        ]);

        $clearAll = (bool) ($validated['clear_all'] ?? false);

        if ($clearAll) {
            LombaRegistration::query()->delete();

            return back()->with('status', 'Semua data pendaftaran lomba berhasil dihapus.');
        }

        $ids = $validated['ids'] ?? [];

        if (! empty($ids)) {
            LombaRegistration::query()->whereIn('id', $ids)->delete();

            return back()->with('status', 'Data pendaftaran lomba terpilih berhasil dihapus.');
        }

        return back()->with('status', 'Tidak ada data yang dipilih untuk dihapus.');
    }

}
