<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Dosen;
use App\Models\Participant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Display the login view.
     */
    public function show(): View
{
    $this->seedConfiguredAccounts();
    
    return view('modules.auth.login');
}

    /**
     * Handle an incoming authentication request for admin or lecturer.
     */
    public function login(Request $request): RedirectResponse
    {
        

        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $guardCandidates = [];

        if (Admin::query()->where('username', $validated['username'])->exists()) {
            $guardCandidates['admin'] = route('admin.lomba');
        }

        if (Dosen::query()->where('username', $validated['username'])->exists()) {
            $guardCandidates['lecturer'] = route('dosen.lomba');
        }

        if (Participant::query()->where('username', $validated['username'])->exists()) {
            // Check their role dynamically
            $participant = Participant::where('username', $validated['username'])->first();
            $redirectPath = $participant->role === 'peserta_sertifikasi' ? route('portal.sertifikasi') : route('portal.lomba');
            $guardCandidates['participant'] = $redirectPath;
        }

        $hasKnownAccount = ! empty($guardCandidates);

        if (empty($guardCandidates)) {
            $guardCandidates = [
                'admin' => route('admin.lomba'),
                'lecturer' => route('dosen.lomba'),
                'participant' => route('pendaftaran.lomba'),
            ];
        }

        $throttleKey = strtolower($validated['username'])
            . '|' . implode(',', array_keys($guardCandidates))
            . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'username' => __('Terlalu banyak percobaan login. Silakan coba lagi nanti.'),
            ])->status(429);
        }

        $credentials = [
            'username' => $validated['username'],
            'password' => $validated['password'],
        ];

        foreach ($guardCandidates as $guard => $redirectRoute) {
            if (Auth::guard($guard)->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();
                RateLimiter::clear($throttleKey);

                return redirect()->intended($redirectRoute);
            }
        }

        RateLimiter::hit($throttleKey, 60);

        if ($hasKnownAccount) {
            throw ValidationException::withMessages([
                'password' => 'kata sandi salah',
            ]);
        }

        throw ValidationException::withMessages([
            'username' => __('Kredensial tidak sesuai dengan akun yang terdaftar.'),
        ]);
    }

    /**
     * Log the authenticated user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        foreach (['admin', 'lecturer', 'participant'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function seedConfiguredAccounts(): void
    {
        if (! config('accounts.seed_on_boot', false)) {
            return;
        }

        if (! Schema::hasTable('admins') || ! Schema::hasTable('dosens')) {
            return;
        }

        $adminConfig = config('accounts.admin', []);

        if ($this->hasSeedableAccountConfig($adminConfig)) {
            Admin::query()->firstOrCreate(
                ['username' => $adminConfig['username']],
                [
                    'name' => $adminConfig['name'],
                    'email' => $adminConfig['email'],
                    'password' => Hash::make($adminConfig['password']),
                ],
            );
        }

        $lecturerConfig = config('accounts.lecturer', []);

        if ($this->hasSeedableAccountConfig($lecturerConfig)) {
            $dosen = Dosen::query()->firstOrCreate(
                ['username' => $lecturerConfig['username']],
                [
                    'name' => $lecturerConfig['name'],
                    'email' => $lecturerConfig['email'],
                    'phone' => $lecturerConfig['phone'],
                    'program_studi' => $lecturerConfig['program_studi'] ?? null,
                    'password' => Hash::make($lecturerConfig['password']),
                ],
            );

            if (
                isset($lecturerConfig['program_studi'])
                && $dosen->program_studi !== $lecturerConfig['program_studi']
            ) {
                $dosen->forceFill([
                    'program_studi' => $lecturerConfig['program_studi'],
                ])->save();
            }
        }
    }

    /**
     * @param array<string, mixed> $config
     */
    protected function hasSeedableAccountConfig(array $config): bool
    {
        foreach (['name', 'username', 'email', 'password'] as $key) {
            if (blank($config[$key] ?? null)) {
                return false;
            }
        }

        return strlen((string) $config['password']) >= 8;
    }
}
