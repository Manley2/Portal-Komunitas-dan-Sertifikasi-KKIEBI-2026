@extends('layouts.guest')

@section('title', 'Pendaftaran Sertifikasi Resmi Dosen Pembina')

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
                background: linear-gradient(180deg, #eef3ff 0%, #f8faff 40%, #ffffff 100%);
                color: #14213d;
                padding: clamp(32px, 6vw, 64px) clamp(16px, 5vw, 40px);
            }

            .page-container {
                width: min(880px, 100%);
                background: #ffffff;
                border-radius: 28px;
                border: 1px solid rgba(82, 112, 204, 0.18);
                box-shadow: 0 24px 60px rgba(20, 33, 61, 0.08);
                overflow: hidden;
            }

            header {
                padding: clamp(40px, 6vw, 60px) clamp(32px, 7vw, 72px) clamp(16px, 4vw, 28px);
                background: linear-gradient(180deg, rgba(229, 236, 255, 0.75) 0%, rgba(255, 255, 255, 0) 100%);
                border-bottom: 1px solid rgba(82, 112, 204, 0.12);
            }

            .back-link {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-bottom: clamp(20px, 4vw, 28px);
                font-size: 0.98rem;
                font-weight: 600;
                color: #2e4eb8;
                text-decoration: none;
                background: rgba(236, 243, 255, 0.7);
                border-radius: 999px;
                padding: 10px 18px;
                transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            }

            .back-link svg {
                width: 18px;
                height: 18px;
            }

            .back-link:hover,
            .back-link:focus {
                transform: translateY(-1px);
                box-shadow: 0 10px 24px rgba(46, 110, 248, 0.18);
                background: rgba(219, 233, 255, 0.9);
                outline: none;
            }

            header p.eyebrow {
                font-size: 0.92rem;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #4f6ab8;
                font-weight: 600;
                margin: 0 0 12px;
            }

            header h1 {
                margin: 0 0 18px;
                font-size: clamp(2rem, 4.8vw, 2.7rem);
                font-weight: 600;
                color: #132452;
                letter-spacing: -0.015em;
            }

            header .lead {
                margin: 0 0 18px;
                font-size: clamp(1.02rem, 2vw, 1.12rem);
                line-height: 1.65;
                color: #475a86;
            }

            header strong {
                display: block;
                margin-bottom: 12px;
                font-size: 0.98rem;
                color: #324a84;
                text-transform: uppercase;
                letter-spacing: 0.08em;
            }

            header ul {
                margin: 0 0 18px;
                padding-left: 1.2rem;
                color: #4a5d88;
                line-height: 1.6;
            }

            header .note {
                margin: 0;
                font-size: 0.94rem;
                color: #51638f;
            }

            main {
                padding: clamp(32px, 6vw, 56px) clamp(32px, 7vw, 72px) clamp(40px, 6vw, 60px);
                display: grid;
                gap: clamp(28px, 5vw, 48px);
            }

            .success-panel {
                display: flex;
                gap: 20px;
                padding: clamp(20px, 3vw, 28px);
                background: linear-gradient(135deg, rgba(76, 130, 253, 0.12), rgba(99, 156, 255, 0.08));
                border: 1px solid rgba(65, 105, 225, 0.2);
                border-radius: 22px;
                box-shadow: 0 18px 45px rgba(33, 68, 147, 0.15);
                align-items: flex-start;
            }

            .success-panel__icon {
                width: 48px;
                height: 48px;
                border-radius: 16px;
                background: #ffffff;
                display: grid;
                place-items: center;
                color: #2e4eb8;
                flex-shrink: 0;
            }

            .success-panel__content {
                display: grid;
                gap: 16px;
            }

            .success-panel__message {
                margin: 0;
                font-size: 1.02rem;
                line-height: 1.6;
                color: #1d2c57;
            }

            .community-cta {
                border-radius: 18px;
                background: #ffffff;
                padding: clamp(16px, 2vw, 22px);
                border: 1px solid rgba(19, 36, 82, 0.08);
                display: flex;
                flex-wrap: wrap;
                gap: 18px;
                align-items: center;
                justify-content: space-between;
            }

            .community-cta h2 {
                margin: 0 0 6px;
                font-size: 1.1rem;
                color: #10204d;
            }

            .community-cta p {
                margin: 0;
                color: #4a5a87;
                line-height: 1.5;
            }

            .community-cta .cta-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 14px 22px;
                border-radius: 999px;
                background: #2e4eb8;
                color: #ffffff;
                font-weight: 600;
                text-decoration: none;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                min-width: 220px;
                text-align: center;
            }

            .community-cta .cta-button:hover,
            .community-cta .cta-button:focus-visible {
                transform: translateY(-1px);
                box-shadow: 0 14px 30px rgba(46, 78, 184, 0.35);
                outline: none;
            }

            form {
                display: grid;
                gap: clamp(24px, 4vw, 36px);
            }

            .field-group {
                display: grid;
                gap: 12px;
            }

            .field-group legend,
            .field-group label {
                font-size: 1rem;
                font-weight: 600;
                color: #1d2e56;
            }

            input[type="text"],
            input[type="email"],
            input[type="tel"],
            input[type="date"],
            select,
            textarea {
                width: 100%;
                font: inherit;
                padding: 14px 16px;
                border-radius: 14px;
                border: 1px solid rgba(82, 112, 204, 0.24);
                background: rgba(243, 247, 255, 0.6);
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            select {
                appearance: none;
                -webkit-appearance: none;
                padding-right: 52px;
                background-image: linear-gradient(45deg, transparent 50%, #2e4eb8 50%),
                    linear-gradient(135deg, #2e4eb8 50%, transparent 50%),
                    linear-gradient(0deg, #d5defa, #d5defa);
                background-position: calc(100% - 26px) calc(50% - 6px), calc(100% - 16px) calc(50% - 6px),
                    calc(100% - 36px) 50%;
                background-size: 10px 10px, 10px 10px, 1px 60%;
                background-repeat: no-repeat;
            }

            input[type="date"] {
                appearance: auto;
                -webkit-appearance: auto;
                padding-right: 16px;
                background-image: none;
            }

            input[type="date"]::-webkit-calendar-picker-indicator {
                opacity: 1;
                cursor: pointer;
            }

            textarea {
                min-height: 120px;
                resize: vertical;
            }

            input:focus,
            select:focus,
            textarea:focus {
                outline: none;
                border-color: #3d63f5;
                box-shadow: 0 0 0 3px rgba(61, 99, 245, 0.15);
                background: #ffffff;
            }

            .options {
                display: grid;
                gap: 10px;
                padding-left: 4px;
            }

            .option-item {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                font-size: 0.98rem;
                color: #425580;
                background: rgba(239, 244, 255, 0.6);
                border-radius: 14px;
                padding: 12px 14px;
                border: 1px solid rgba(82, 112, 204, 0.16);
            }

            .option-item input {
                margin-top: 4px;
            }

            .submit-row {
                display: flex;
                justify-content: flex-end;
            }

            .alert {
                border-radius: 16px;
                padding: 16px 20px;
                font-size: 0.95rem;
                font-weight: 500;
            }

            .alert-success {
                background: rgba(46, 171, 115, 0.12);
                color: #1b7c4b;
                border: 1px solid rgba(46, 171, 115, 0.28);
            }

            .error-messages {
                display: grid;
                gap: 6px;
                background: rgba(196, 31, 58, 0.08);
                color: #a31f33;
                border: 1px solid rgba(196, 31, 58, 0.2);
                border-radius: 16px;
                padding: 14px 18px;
                font-size: 0.92rem;
            }

            .error-messages strong {
                font-weight: 600;
            }

            button[type="submit"] {
                font: inherit;
                font-weight: 600;
                padding: 14px 28px;
                border-radius: 999px;
                border: none;
                background: linear-gradient(135deg, #2e6ef8 0%, #315ff0 100%);
                color: #ffffff;
                cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            }

            button[type="submit"]:hover,
            button[type="submit"]:focus {
                transform: translateY(-1px);
                box-shadow: 0 10px 24px rgba(49, 95, 240, 0.32);
                filter: brightness(1.05);
                outline: none;
            }

            @media (max-width: 720px) {
                body {
                    padding: 24px 16px 40px;
                }

                header,
                main {
                    padding-left: clamp(20px, 6vw, 32px);
                    padding-right: clamp(20px, 6vw, 32px);
                }

                .submit-row {
                    justify-content: stretch;
                }

                button[type="submit"] {
                    width: 100%;
                }
            }
    </style>
@endpush

@section('content')
<div class="page-container">
            <header>
                <a class="back-link" href="{{ route('portal.sertifikasi') }}">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                    <span>Kembali ke Halaman Utama</span>
                </a>
                <p class="eyebrow">Formulir Pendaftaran</p>
                <h1>{{ $config['title'] ?? 'Pendaftaran Sertifikasi' }}</h1>
                <p class="lead">
                    {{ $config['description'] ?? '' }}
                </p>
                
                @if(!empty($config['instruction_header']))
                    <strong>{{ $config['instruction_header'] }}</strong>
                @endif
                
                @if(!empty($config['instruction_list']))
                    <ul>
                        @foreach(explode("\n", str_replace("\r", "", $config['instruction_list'])) as $item)
                            @if(trim($item) !== '')
                                <li>{{ trim($item) }}</li>
                            @endif
                        @endforeach
                    </ul>
                @endif
                
                @if(!empty($config['footer_note']))
                    <p class="note">
                        {{ $config['footer_note'] }}
                    </p>
                @endif
            </header>

            <main>
                @if (session('status'))
                    <section class="success-panel" role="status" aria-live="polite">
                        <div class="success-panel__icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </div>
                        <div class="success-panel__content">
                            <p class="success-panel__message">
                                Terima kasih! Data pendaftaran sertifikasi Anda telah kami terima. Kami akan
                                menghubungi Anda melalui WhatsApp untuk informasi lebih lanjut.
                            </p>
                        </div>
                    </section>
                @endif

                @if ($errors->any())
                    <div class="error-messages" role="alert">
                        <strong>Terjadi kesalahan pada data yang dikirim:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pendaftaran.sertifikasi.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                   @if($config['fields']['nama']['visible'] ?? true)
                    <div class="field-group">
                        <label for="nama">{{ $config['fields']['nama']['label'] ?? '1. Nama Lengkap' }}</label>
                        <input
                            id="nama"
                            name="nama"
                            type="text"
                            placeholder="{{ $config['fields']['nama']['placeholder'] ?? 'Tuliskan nama lengkap Anda' }}"
                            value="{{ old('nama') }}"
                            {{ ($config['fields']['nama']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                    @if($config['fields']['nip']['visible'] ?? true)
                        <div class="field-group">
                        <label for="nip">{{ $config['fields']['nip']['label'] ?? '2. NIP' }}</label>
                        <input
                            id="nip"
                            name="nip"
                            type="text"
                            placeholder="{{ $config['fields']['nip']['placeholder'] ?? 'Masukkan NIP aktif' }}"
                            value="{{ old('nip') }}"
                            {{ ($config['fields']['nip']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                    @if($config['fields']['whatsapp']['visible'] ?? true)
                        <div class="field-group">
                        <label for="whatsapp">{{ $config['fields']['whatsapp']['label'] ?? '16. Nomor WhatsApp' }}</label>
                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="tel"
                            inputmode="tel"
                            pattern="^(?:\+?62|0)[0-9\s\-()]{8,20}$"
                            placeholder="{{ $config['fields']['whatsapp']['placeholder'] ?? 'Contoh: 0812-3456-7890 atau +62812-3456-7890' }}"
                            title="Masukkan nomor WhatsApp yang diawali 0 atau +62"
                            value="{{ old('whatsapp') }}"
                            {{ ($config['fields']['whatsapp']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif


                    @if($config['fields']['status_pegawai']['visible'] ?? true)
                        <div class="field-group">
                        <label for="status_pegawai">{{ $config['fields']['status_pegawai']['label'] ?? '3. Status Pegawai' }}</label>
                        <input
                            id="status_pegawai"
                            name="status_pegawai"
                            type="text"
                            placeholder="{{ $config['fields']['status_pegawai']['placeholder'] ?? 'Contoh: Tetap, Kontrak, atau lainnya' }}"
                            value="{{ old('status_pegawai') }}"
                            {{ ($config['fields']['status_pegawai']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                    @if($config['fields']['program_studi']['visible'] ?? true)
<fieldset class="field-group">
                        <legend>{{ $config['fields']['program_studi']['label'] ?? '4. Lokasi Kerja / Homebase Prodi' }}</legend>
                        <div class="options">
                            @foreach (config('program_studi.options', []) as $option)
                                <label class="option-item">
                                    <input
                                        type="radio"
                                        name="program_studi"
                                        value="{{ $option }}"
                                        @checked(old('program_studi') === $option)
                                        @if ($loop->first){{ ($config['fields']['program_studi']['required'] ?? true) ? 'required' : '' }} @endif
                                    >
                                    <span>{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
@endif

                    @if($config['fields']['kategori']['visible'] ?? true)
                        <div class="field-group">
                        <label for="kategori">{{ $config['fields']['kategori']['label'] ?? '5. Kategori' }}</label>
                        <input
                            id="kategori"
                            name="kategori"
                            type="text"
                            placeholder="{{ $config['fields']['kategori']['placeholder'] ?? 'Contoh: Pelatihan dan Sertifikasi' }}"
                            value="{{ old('kategori') }}"
                            {{ ($config['fields']['kategori']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif



                    @if($config['fields']['judul_sertifikasi']['visible'] ?? true)
                        <div class="field-group">
                        <label for="judul_sertifikasi">{{ $config['fields']['judul_sertifikasi']['label'] ?? '6. Judul Sertifikasi' }}</label>
                        <input
                            id="judul_sertifikasi"
                            name="judul_sertifikasi"
                            type="text"
                            placeholder="{{ $config['fields']['judul_sertifikasi']['placeholder'] ?? 'Tuliskan judul sertifikasi yang dipilih' }}"
                            value="{{ old('judul_sertifikasi') }}"
                            {{ ($config['fields']['judul_sertifikasi']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                    @if($config['fields']['tanggal_pelaksanaan']['visible'] ?? true)
                        <div class="field-group">
                        <label for="tanggal_pelaksanaan">{{ $config['fields']['tanggal_pelaksanaan']['label'] ?? '7. Hari, Tanggal Pelaksanaan' }}</label>
                        <input
                            id="tanggal_pelaksanaan"
                            name="tanggal_pelaksanaan"
                            type="date"
                            value="{{ old('tanggal_pelaksanaan') }}"
                            {{ ($config['fields']['tanggal_pelaksanaan']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                @if($config['fields']['waktu_pelaksanaan']['visible'] ?? true)
                        <div class="field-group">
                        <label for="waktu_pelaksanaan">{{ $config['fields']['waktu_pelaksanaan']['label'] ?? '8. Waktu Pelaksanaan (Jam)' }}</label>
                        <input
                            id="waktu_pelaksanaan"
                            name="waktu_pelaksanaan"
                            type="time"
                            value="{{ old('waktu_pelaksanaan') }}"
                            {{ ($config['fields']['waktu_pelaksanaan']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif


                @if($config['fields']['tempat']['visible'] ?? true)
                        <div class="field-group">
                        <label for="tempat">{{ $config['fields']['tempat']['label'] ?? '9. Tempat' }}</label>
                        <input
                            id="tempat"
                            name="tempat"
                            type="text"
                            placeholder="{{ $config['fields']['tempat']['placeholder'] ?? 'Contoh: Online via Zoom atau Gedung A' }}"
                            value="{{ old('tempat') }}"
                            {{ ($config['fields']['tempat']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif


                @if($config['fields']['penyelenggara']['visible'] ?? true)
                        <div class="field-group">
                        <label for="penyelenggara">{{ $config['fields']['penyelenggara']['label'] ?? '10. Penyelenggara' }}</label>
                        <input
                            id="penyelenggara"
                            name="penyelenggara"
                            type="text"
                            placeholder="{{ $config['fields']['penyelenggara']['placeholder'] ?? 'Nama institusi penyelenggara' }}"
                            value="{{ old('penyelenggara') }}"
                            {{ ($config['fields']['penyelenggara']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif



                @if($config['fields']['cp_penyelenggara']['visible'] ?? true)
                        <div class="field-group">
                        <label for="cp_penyelenggara">{{ $config['fields']['cp_penyelenggara']['label'] ?? '11. CP Penyelenggara' }}</label>
                        <input
                            id="cp_penyelenggara"
                            name="cp_penyelenggara"
                            type="tel"
                            inputmode="tel"
                            placeholder="{{ $config['fields']['cp_penyelenggara']['placeholder'] ?? 'Contoh: 0812-3456-7890' }}"
                            value="{{ old('cp_penyelenggara') }}"
                            {{ ($config['fields']['cp_penyelenggara']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif



                    @if($config['fields']['biaya']['visible'] ?? true)
                        <div class="field-group">
                        <label for="biaya">{{ $config['fields']['biaya']['label'] ?? '13. Biaya' }}</label>
                        <input
                            id="biaya"
                            name="biaya"
                            type="text"
                            placeholder="{{ $config['fields']['biaya']['placeholder'] ?? 'Contoh: Rp1.500.000' }}"
                            value="{{ old('biaya') }}"
                            {{ ($config['fields']['biaya']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif


                    @if($config['fields']['web_penyelenggara']['visible'] ?? true)
                        <div class="field-group">
                        <label for="web_penyelenggara">{{ $config['fields']['web_penyelenggara']['label'] ?? '12. WEB Penyelenggara' }}</label>
                        <input
                            id="web_penyelenggara"
                            name="web_penyelenggara"
                            type="text"
                            placeholder="{{ $config['fields']['web_penyelenggara']['placeholder'] ?? 'Contoh: https://penyelenggara.com' }}"
                            value="{{ old('web_penyelenggara') }}"
                            {{ ($config['fields']['web_penyelenggara']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif


                   @if($config['fields']['justifikasi_pemilihan_judul']['visible'] ?? true)
                        <div class="field-group">
                        <label for="justifikasi_pemilihan_judul">{{ $config['fields']['justifikasi_pemilihan_judul']['label'] ?? '14. Justifikasi Pemilihan Judul' }}</label>
                        <textarea
                            id="justifikasi_pemilihan_judul"
                            name="justifikasi_pemilihan_judul"
                            rows="4"
                            placeholder="{{ $config['fields']['justifikasi_pemilihan_judul']['placeholder'] ?? 'Jelaskan alasan memilih judul sertifikasi tersebut' }}"
                            {{ ($config['fields']['justifikasi_pemilihan_judul']['required'] ?? true) ? 'required' : '' }}
                        >{{ old('justifikasi_pemilihan_judul') }}</textarea>
                    </div>
@endif

                    
                    @if($config['fields']['email']['visible'] ?? true)
                        <div class="field-group">
                        <label for="email">{{ $config['fields']['email']['label'] ?? '15. Email Aktif' }}</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="{{ $config['fields']['email']['placeholder'] ?? 'nama@kampus.ac.id' }}"
                            value="{{ old('email') }}"
                            {{ ($config['fields']['email']['required'] ?? true) ? 'required' : '' }}
                        >
                    </div>
@endif

                  
                    @if($config['fields']['poster_sertifikasi']['visible'] ?? true)
                        <div class="field-group">
                        <label for="poster_sertifikasi">{{ $config['fields']['poster_sertifikasi']['label'] ?? '17. Unggah Poster Sertifikasi (gambar)' }}</label>
                        <input
                            id="poster_sertifikasi"
                            name="poster_sertifikasi"
                            type="file"
                            accept="image/*"
                            {{ ($config['fields']['poster_sertifikasi']['required'] ?? true) ? 'required' : '' }}
                        >
                        <p class="field-helper">Unggah poster sertifikasi sebagai bukti (Maks 2mb).</p>
                    </div>
@endif

                    <div class="submit-row">
                        <button type="submit">Kirim</button>
                    </div>
                </form>
            </main>
        </div>
@endsection
