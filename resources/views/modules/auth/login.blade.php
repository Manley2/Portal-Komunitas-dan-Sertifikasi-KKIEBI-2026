@extends('layouts.guest')

@section('title', 'Masuk Akun - Pendaftaran Komunitas & Sertifikasi')

@push('styles')
    <style>
            :root {
                color-scheme: light;
            }

            *,
            *::before,
            *::after {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: grid;
                place-items: center;
                padding: 40px 16px;
                background: linear-gradient(135deg, #eef2f6 0%, #e0e8f3 100%);
                font-family: "Instrument Sans", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                color: #1f2a44;
            }

            .login-shell {
                width: min(500px, 100%);
                min-height: 600px;
                border-radius: 32px;
                background: #ffffff;
                box-shadow: 0px 40px 80px rgba(31, 42, 68, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.8);
                display: grid;
                grid-template-columns: 1fr;
                overflow: hidden;
            }

            .login-banner {
                background: linear-gradient(135deg, #1f4db1 0%, #15347a 100%);
                padding: clamp(32px, 5vw, 64px);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                color: #ffffff;
                position: relative;
                overflow: hidden;
            }

            .login-banner::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle at center, rgba(255,255,255,0.08) 0%, transparent 50%);
                pointer-events: none;
            }

            .banner-content {
                position: relative;
                z-index: 1;
                display: grid;
                gap: 16px;
                margin: auto 0;
            }

            .banner-title {
                font-size: clamp(2rem, 4vw, 2.8rem);
                font-weight: 700;
                margin: 0;
                line-height: 1.2;
                letter-spacing: -0.02em;
            }

            .banner-subtitle {
                font-size: clamp(1rem, 1.5vw, 1.15rem);
                margin: 0;
                color: rgba(255, 255, 255, 0.85);
                line-height: 1.6;
                max-width: 400px;
            }

            .login-form-container {
                padding: clamp(32px, 5vw, 56px);
                display: flex;
                flex-direction: column;
                justify-content: center;
                background: #ffffff;
            }

            .login-header {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 32px;
            }

            .avatar {
                width: 120px;
                margin-bottom: 16px;
            }

            .avatar img {
                width: 100%;
                height: auto;
                display: block;
                object-fit: contain;
            }

            h1 {
                margin: 0;
                font-size: clamp(1.6rem, 3vw, 2rem);
                font-weight: 700;
                color: #1f2a44;
                letter-spacing: -0.01em;
            }

            .subtitle {
                margin: 0;
                font-size: 0.95rem;
                color: #4b5a86;
            }

            form {
                display: grid;
                gap: 20px;
            }

            .input-field {
                display: grid;
                gap: 8px;
            }

            label {
                font-weight: 600;
                font-size: 0.92rem;
                color: #24345a;
            }

            input[type="text"],
            input[type="email"],
            input[type="password"] {
                width: 100%;
                border-radius: 14px;
                border: 1px solid rgba(76, 98, 144, 0.22);
                padding: 14px 16px;
                font-size: 1rem;
                font-family: inherit;
                color: #1f2a44;
                background: #f7f8fb;
                transition: border 0.2s ease, box-shadow 0.2s ease;
            }

            input[type="text"]:focus,
            input[type="email"]:focus,
            input[type="password"]:focus {
                outline: none;
                border-color: rgba(30, 75, 169, 0.6);
                box-shadow: 0 0 0 4px rgba(30, 75, 169, 0.12);
                background: #ffffff;
            }

            .password-field {
                position: relative;
                display: flex;
                align-items: center;
            }

            .password-field input {
                padding-right: 48px;
            }

            .toggle-password {
                position: absolute;
                top: 50%;
                right: 14px;
                transform: translateY(-50%);
                border: 0;
                background: transparent;
                cursor: pointer;
                padding: 6px;
                display: grid;
                place-items: center;
                color: #4b5a86;
            }

            .toggle-password:hover,
            .toggle-password:focus {
                color: #1e4ba9;
                outline: none;
            }

            .toggle-password svg {
                width: 20px;
                height: 20px;
            }

            button[type="submit"] {
                border: 0;
                border-radius: 14px;
                background: linear-gradient(135deg, #1e4ba9 0%, #15347a 100%);
                color: white;
                font-weight: 600;
                padding: 16px 20px;
                font-size: 1rem;
                cursor: pointer;
                box-shadow: 0 10px 24px rgba(30, 75, 169, 0.25);
                transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
                margin-top: 8px;
            }

            button[type="submit"]:hover {
                filter: brightness(1.1);
                box-shadow: 0 14px 32px rgba(30, 75, 169, 0.3);
                transform: translateY(-1px);
            }

            button[type="submit"]:active {
                transform: translateY(0);
            }

            .help-text {
                margin: 24px 0 0;
                font-size: 0.95rem;
                color: #4b5a86;
                line-height: 1.6;
            }

            .help-text a {
                color: #1e4ba9;
                font-weight: 600;
                text-decoration: none;
            }

            .help-text a:hover {
                text-decoration: underline;
            }

            @media (max-width: 860px) {
                .login-shell {
                    grid-template-columns: 1fr;
                    min-height: auto;
                }

                .login-banner {
                    padding: 40px 32px;
                    text-align: center;
                    align-items: center;
                }

                .banner-subtitle {
                    margin: 0 auto;
                }

                .login-header {
                    align-items: center;
                    text-align: center;
                }
            }
    </style>
@endpush

@section('content')
<main class="login-shell">

    <div class="login-form-container">
        <header class="login-header">
            <div class="avatar" aria-hidden="true">
                <img src="{{ asset('images/iebi logo_crop.png') }}" alt="Logo IEBI" />
            </div>
            <div>
                <h1>Masuk Akun</h1>
                <p class="subtitle">Harap masukkan kredensial Anda.</p>
            </div>
        </header>

        @if (session('success'))
            <div style="background: rgba(34, 197, 94, 0.12); color: #15803d; border: 1px solid rgba(21, 128, 61, 0.2); padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-weight: 500; font-size: 0.95rem;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="post" novalidate>
            @csrf
            <div class="input-field">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username anda"
                    autocomplete="username"
                    value="{{ old('username') }}"
                />
                @error('username')
                    <p style="margin: 0; color: #c0392b; font-size: 0.9rem;">{{ $message }}</p>
                @enderror
            </div>

            <div class="input-field">
                <label for="password">Kata Sandi</label>
                <div class="password-field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi anda"
                        autocomplete="current-password"
                    />
                    <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi">
                        <svg viewBox="0 0 24 24" fill="currentColor" role="img">
                            <path
                                d="M12 5c-5 0-9.27 3.11-11 7.5 1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5C21.27 8.11 17 5 12 5zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"
                            />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p style="margin: 0; color: #c0392b; font-size: 0.9rem;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" id="loginSubmitBtn">Masuk Dashboard</button>
        </form>


    </div>
</main>

@endsection

@push('scripts')
    <script>
        const passwordField = document.querySelector("#password");
        const toggleButton = document.querySelector(".toggle-password");
        const usernameInput = document.querySelector("#username");
        const loginSubmitBtn = document.querySelector("#loginSubmitBtn");

        function togglePasswordVisibility() {
            const isHidden = passwordField.getAttribute("type") === "password";
            passwordField.setAttribute("type", isHidden ? "text" : "password");
            toggleButton.setAttribute(
                "aria-label",
                isHidden ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"
            );
        }

        toggleButton?.addEventListener("click", togglePasswordVisibility);

        function updateButtonText() {
            if (!usernameInput || !loginSubmitBtn) return;
            const val = usernameInput.value.trim().toLowerCase();
            if (val === 'admin') {
                loginSubmitBtn.textContent = 'Masuk Dashboard';
            } else {
                loginSubmitBtn.textContent = 'Masuk';
            }
        }

        usernameInput?.addEventListener('input', updateButtonText);
        // Panggil sekali saat dimuat (untuk handle old input/autofill)
        updateButtonText();
    </script>
@endpush
