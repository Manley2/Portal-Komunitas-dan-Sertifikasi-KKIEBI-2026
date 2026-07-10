@extends('layouts.guest')

@section('title', 'Portal Pendaftaran Sertifikasi')

@php
    $flowSteps = collect($flowSteps ?? []);
    $sertifikasiWhatsappName = config('komunitas.sertifikasi.name', 'WhatsApp Panitia Sertifikasi');
    $sertifikasiWhatsappLink = config('komunitas.sertifikasi.whatsapp_link');
@endphp

@push('styles')
    <style>
:root {
                color-scheme: light;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: flex-start;
                font-family: "Instrument Sans", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                background: linear-gradient(180deg, #f3f7ff 0%, #f9fbff 48%, #ffffff 100%);
                color: #000000;
                padding: clamp(40px, 6vw, 72px) clamp(16px, 6vw, 40px);
            }

            .page-wrapper {
                width: min(960px, 100%);
                background: #ffffff;
                border-radius: 28px;
                border: 1px solid rgba(93, 123, 214, 0.18);
                box-shadow: 0 30px 70px rgba(28, 42, 74, 0.08);
                overflow: hidden;
            }

            header {
                padding: clamp(40px, 6vw, 56px) clamp(32px, 6vw, 80px) clamp(24px, 4vw, 32px);
                text-align: center;
                background: linear-gradient(180deg, rgba(226, 233, 255, 0.65) 0%, rgba(255, 255, 255, 0) 100%);
                border-bottom: 1px solid rgba(93, 123, 214, 0.12);
            }

            header h1 {
                margin: 0 0 14px;
                font-size: clamp(2rem, 4.5vw, 2.7rem);
                font-weight: 600;
                color: #000000;
                letter-spacing: -0.02em;
            }

            header p {
                margin: 0 auto;
                max-width: 720px;
                font-size: clamp(1rem, 2vw, 1.05rem);
                line-height: 1.65;
                color: #000000;
            }

            .main-card {
                padding: clamp(32px, 5vw, 52px) clamp(32px, 6vw, 80px);
                display: grid;
                gap: clamp(32px, 6vw, 60px);
            }

            .link-block {
                display: grid;
                gap: 16px;
            }

            .card-title {
                font-size: clamp(1.4rem, 2.8vw, 1.68rem);
                font-weight: 600;
                color: #000000;
                text-decoration: underline;
                text-decoration-thickness: 2px;
                text-underline-offset: 6px;
            }

            .card-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: linear-gradient(140deg, #1e4ba9 0%, #2e62db 100%);
                color: #ffffff;
                font-weight: 600;
                font-size: 0.92rem;
                padding: 11px 22px;
                border-radius: 14px;
                text-decoration: none;
                box-shadow: 0 10px 26px rgba(30, 75, 169, 0.24);
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
                width: fit-content;
            }

            .card-button:hover,
            .card-button:focus {
                transform: translateY(-1px);
                box-shadow: 0 14px 30px rgba(30, 75, 169, 0.28);
                background: linear-gradient(140deg, #1a4192 0%, #244fb6 100%);
            }

            .secondary-link {
                color: #000000;
                font-weight: 600;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .secondary-link:hover,
            .secondary-link:focus {
                color: #000000;
                text-decoration: underline;
            }

            .flow-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: clamp(24px, 5vw, 48px);
                padding-top: clamp(16px, 3vw, 28px);
            }

            .flow-card {
                display: grid;
                gap: clamp(20px, 4vw, 32px);
                position: relative;
                z-index: 1;
            }

            .flow-card h3 {
                margin: 0;
                font-size: 1.08rem;
                font-weight: 600;
                color: #000000;
            }

            .flow-diagram {
                margin: 0;
                padding: clamp(18px, 3vw, 28px);
                background: linear-gradient(135deg, rgba(14, 165, 233, 0.08) 0%, rgba(59, 130, 246, 0.06) 100%);
                border-radius: clamp(24px, 4vw, 32px);
                border: 1px solid rgba(22, 78, 99, 0.18);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
                display: grid;
                gap: clamp(18px, 3vw, 28px);
            }

            .timeline {
                list-style: none;
                margin: 0;
                padding: 0;
                display: grid;
                gap: clamp(18px, 3vw, 28px);
            }

            .timeline-step {
                position: relative;
                display: flex;
                align-items: flex-start;
                gap: clamp(16px, 3vw, 28px);
                padding: clamp(18px, 3vw, 26px);
                border-radius: clamp(20px, 3vw, 28px);
                background: #ffffff;
                border: 1px solid rgba(30, 64, 175, 0.08);
                box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
                transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            }

            .timeline-step:hover,
            .timeline-step:focus-within {
                transform: translateY(-3px);
                box-shadow: 0 22px 44px rgba(31, 73, 224, 0.16);
                border-color: rgba(59, 130, 246, 0.22);
            }

            .timeline-step:focus-within {
                outline: none;
                box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.16), 0 22px 44px rgba(31, 73, 224, 0.16);
            }

            .step-badge {
                flex-shrink: 0;
                width: clamp(56px, 6vw, 72px);
                aspect-ratio: 1 / 1;
                border-radius: 50%;
                display: grid;
                place-items: center;
                color: #ffffff;
                font-size: clamp(1.35rem, 3.2vw, 1.6rem);
                font-weight: 700;
                position: relative;
                background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
                box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.25), 0 16px 32px rgba(37, 99, 235, 0.26);
            }

            .step-badge::after {
                content: "";
                position: absolute;
                inset: -12%;
                border-radius: 50%;
                background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.12), transparent 65%);
                z-index: -1;
            }

            .timeline li:nth-child(2) .step-badge {
                background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
                box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.25), 0 16px 32px rgba(37, 99, 235, 0.26);
            }

            .timeline li:nth-child(3) .step-badge {
                background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
                box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.25), 0 16px 32px rgba(37, 99, 235, 0.26);
            }

            .step-content {
                display: grid;
                gap: clamp(6px, 1.8vw, 12px);
            }

            .step-heading {
                margin: 0;
                font-size: clamp(1.05rem, 2.2vw, 1.22rem);
                font-weight: 600;
                color: #0f172a;
            }

            .step-description {
                margin: 0;
                font-size: clamp(0.92rem, 1.8vw, 1rem);
                line-height: 1.6;
                color: rgba(15, 23, 42, 0.78);
            }

            .step-meta {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-top: clamp(6px, 1.4vw, 10px);
                font-size: clamp(0.82rem, 1.6vw, 0.92rem);
                font-weight: 600;
                color: rgba(37, 99, 235, 0.96);
            }

            .step-link {
                color: inherit;
                text-decoration: none;
                display: inline-flex;
                align-items: baseline;
                gap: 6px;
                cursor: pointer;
            }

            .step-heading.step-link {
                display: inline-block;
                gap: 0;
            }

            .step-meta.step-link {
                align-items: center;
            }

            .step-link:hover,
            .step-link:focus-visible {
                text-decoration: underline;
            }

            .step-link:focus-visible {
                outline: none;
            }

            .step-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: clamp(10px, 2vw, 14px);
            }

            .support-box {
                padding: clamp(18px, 3vw, 24px);
                border-radius: clamp(18px, 3vw, 24px);
                background: rgba(59, 130, 246, 0.06);
                border: 1px solid rgba(59, 130, 246, 0.28);
                display: grid;
                gap: 10px;
            }

            .policy-box {
                padding: clamp(16px, 3vw, 22px);
                border-radius: clamp(18px, 3vw, 24px);
                background: rgba(30, 75, 169, 0.05);
                border: 1px solid rgba(30, 75, 169, 0.2);
                display: grid;
                gap: 8px;
            }

            .support-box strong {
                font-size: clamp(0.95rem, 1.8vw, 1.05rem);
                font-weight: 600;
                color: #0f172a;
            }

            .support-box p,
            .policy-box p {
                margin: 0;
                font-size: clamp(0.88rem, 1.6vw, 0.96rem);
                color: rgba(15, 23, 42, 0.78);
            }

            .policy-box strong {
                font-size: clamp(0.95rem, 1.8vw, 1.05rem);
                font-weight: 700;
                color: #0f172a;
            }

            .logout-button {
                background: linear-gradient(135deg, #1f4db1, #355ed8);
                border: 1px solid rgba(31, 77, 177, 0.26);
                border-radius: 50%;
                color: #ffffff;
                font-weight: 600;
                cursor: pointer;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                padding: 0;
                font-family: inherit;
                box-shadow: 0 12px 24px rgba(31, 77, 177, 0.2);
                transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            }

            .logout-button svg {
                width: 18px;
                height: 18px;
            }

            .logout-button:hover,
            .logout-button:focus {
                transform: translateY(-1px);
                background: linear-gradient(135deg, #dc2626, #b91c1c);
                border-color: rgba(185, 28, 28, 0.38);
                box-shadow: 0 16px 30px rgba(185, 28, 28, 0.3);
                outline: none;
            }

            .empty-flow-message {
                margin: 0;
                padding: clamp(18px, 3vw, 26px);
                border-radius: clamp(18px, 3vw, 24px);
                border: 1px dashed rgba(59, 130, 246, 0.4);
                background: rgba(255, 255, 255, 0.8);
                font-weight: 500;
                color: rgba(15, 23, 42, 0.74);
                text-align: center;
            }

            .visually-hidden {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            footer {
                position: relative;
                min-height: 74px;
                display: flex;
                align-items: flex-end;
                justify-content: center;
                text-align: center;
                padding: 8px 24px 24px;
                color: #000000;
                font-size: 0.85rem;
            }

            .portal-footer-logout {
                position: absolute;
                left: 24px;
                bottom: 16px;
                margin: 0;
            }

            @media (max-width: 720px) {
                body {
                    padding: 32px 16px;
                }

                header {
                    padding: 32px 20px 18px;
                }

                .main-card {
                    padding: 28px 20px 36px;
                }

                .flow-diagram {
                    padding: clamp(16px, 6vw, 24px);
                }

                footer {
                    min-height: 70px;
                    padding: 8px 16px 20px;
                }

                .portal-footer-logout {
                    left: 16px;
                    bottom: 12px;
                }
            }
    </style>
@endpush

@section('content')
<div class="page-wrapper">
            <header style="position: relative;">
                <h1 style="text-align: {{ $sertifikasiTitleAlign ?? 'center' }};">{{ $headerTitle ?? 'Portal Pendaftaran Sertifikasi' }}</h1>
                <p style="text-align: {{ $sertifikasiDescriptionAlign ?? 'center' }};">
                    {{ $headerDescription ?? 'Dapatkan sertifikasi profesional untuk menguatkan kompetensi, portofolio, dan jenjang karier Anda.' }}
                </p>
            </header>

            <main class="main-card">
                <div class="flow-grid">
                    <div class="flow-card">
                        <h3>Alur Pendaftaran Sertifikasi</h3>
                        <div class="flow-diagram">
                            @if ($flowSteps->isNotEmpty())
                                <ol class="timeline" role="list">
                                    @foreach ($flowSteps as $step)
                                        @php
                                            $stepNumber = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                                            $link = $step->link;
                                            $openInNewTab = $link && (str_starts_with($link, 'http://') || str_starts_with($link, 'https://'));
                                        @endphp
                                        <li>
                                            <div class="timeline-step">
                                                <span class="step-badge">{{ $stepNumber }}</span>
                                                <div class="step-content">
                                                    <h4 class="step-heading">{{ $step->title }}</h4>
                                                    <p class="step-description">{!! nl2br(e($step->description)) !!}</p>
                                                    @if ($link)
                                                        <a
                                                            class="step-meta step-link"
                                                            href="{{ $link }}"
                                                            @if ($openInNewTab) target="_blank" rel="noopener" @endif
                                                        >
                                                            Buka tautan pendukung
                                                        </a>
                                                    @endif
                                                    @if($loop->first)
                                                        <div class="step-actions">
                                                            <a href="{{ route('pendaftaran.sertifikasi') }}" class="card-button">
                                                                Daftar Sertifikasi Sekarang
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="empty-flow-message">
                                    Konten alur sertifikasi akan segera diumumkan. Silakan cek kembali secara berkala.
                                </p>
                            @endif

                            

                            <div class="support-box">
                                <strong>Helpdesk Resmi Panitia</strong>
                                <p>
                                    Jika membutuhkan bantuan teknis pendaftaran, silakan hubungi panitia melalui tombol WhatsApp di bawah ini.
                                </p>
                                @if ($sertifikasiWhatsappLink)
                                    <a class="card-button" href="{{ $sertifikasiWhatsappLink }}" target="_blank" rel="noopener">
                                        Hubungi Panitia via WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer>
    {{-- 
    @if(Auth::guard('participant')->check() || Auth::guard('admin')->check() || Auth::guard('lecturer')->check())
        <form class="portal-footer-logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button" aria-label="Keluar" title="Keluar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            </button>
        </form>
    @endif
    --}}
    &copy; {{ date('Y') }} Program Kompetisi &amp; Sertifikasi
</footer>
        </div>
@endsection
