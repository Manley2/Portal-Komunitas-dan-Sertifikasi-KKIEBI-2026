@extends('modules.admin.layouts.dashboard', [
    'activeTab' => 'form_sertifikasi',
])

@section('title', 'Kelola Form Sertifikasi - Admin')

@section('content')
    <section class="card" id="panel-form-sertifikasi">
        <div class="card-header">
            <div class="card-title">
                <h2>Kelola Teks Form Sertifikasi</h2>
                <span>Atur teks yang ditampilkan pada halaman pendaftaran sertifikasi publik tanpa perlu mengubah kode.</span>
            </div>
        </div>

        @if (session('status'))
            <div class="status-message" role="alert">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-message" role="alert">
                <strong>Terjadi kesalahan:</strong>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.form_sertifikasi.update') }}" method="POST" class="data-form">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-field">
                    <label for="title">Judul Formulir</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $config['title'] ?? '') }}" required>
                    <p class="form-help">Contoh: Pendaftaran Sertifikasi</p>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description', $config['description'] ?? '') }}</textarea>
                    <p class="form-help">Keterangan tujuan form yang diletakkan di bawah judul form.</p>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label for="instruction_header">Header Instruksi</label>
                    <input type="text" id="instruction_header" name="instruction_header" value="{{ old('instruction_header', $config['instruction_header'] ?? '') }}" required>
                    <p class="form-help">Teks tebal (bold) sebelum daftar poin perhatian. Contoh: Harap diperhatikan sebelum mengisi formulir:</p>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label for="instruction_list">Poin Instruksi / Perhatian</label>
                    <textarea id="instruction_list" name="instruction_list" rows="5" required>{{ old('instruction_list', $config['instruction_list'] ?? '') }}</textarea>
                    <p class="form-help">Poin-poin ini akan ditampilkan sebagai daftar <em>(bullet)</em>. Pisahkan setiap poin dengan <strong>baris baru (Enter)</strong>.</p>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-field">
                    <label for="footer_note">Catatan Kaki Form (Footer Note)</label>
                    <textarea id="footer_note" name="footer_note" rows="3" required>{{ old('footer_note', $config['footer_note'] ?? '') }}</textarea>
                    <p class="form-help">Teks yang ditampilkan setelah daftar poin atau di bawah instruksi form.</p>
                </div>
            </div>

            <hr style="margin: 32px 0; border: none; border-top: 1px solid rgba(47, 76, 178, 0.12);">
            
            <div class="card-title" style="margin-bottom: 24px;">
                <h2>Kelola Kolom Form Sertifikasi</h2>
                <span style="display:block; margin-top:6px; color:#4b5a86;">Atur label dan placeholder masing-masing kolom input. Jika kolom disembunyikan (hilangkan centang <i>Visible</i>), maka kolom akan hilang dari form dan otomatis tidak wajib diisi (tidak error).</span>
            </div>

            <div class="table-container" style="border: 1px solid rgba(46, 75, 171, 0.16);">
                <table style="width: 100%; min-width: 800px; border-collapse: collapse;">
                    <thead style="background: rgba(30, 75, 169, 0.04);">
                        <tr>
                            <th style="padding: 12px 16px;">Variabel DB</th>
                            <th style="padding: 12px 16px;">Label Form</th>
                            <th style="padding: 12px 16px;">Placeholder</th>
                            <th style="padding: 12px 16px; text-align: center; width: 100px;">Wajib Diisi<br><small>(Required)</small></th>
                            <th style="padding: 12px 16px; text-align: center; width: 100px;">Tampilkan<br><small>(Visible)</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($config['fields'] ?? [] as $key => $field)
                        <tr style="border-bottom: 1px solid rgba(46, 75, 171, 0.12);">
                            <td style="padding: 12px 16px; font-family: monospace; color: #1f4db1;">{{ $key }}</td>
                            <td style="padding: 8px 16px;">
                                <input type="text" name="fields[{{ $key }}][label]" value="{{ old('fields.'.$key.'.label', $field['label'] ?? '') }}" style="padding: 8px 12px; font-size: 0.9rem;" required>
                            </td>
                            <td style="padding: 8px 16px;">
                                <input type="text" name="fields[{{ $key }}][placeholder]" value="{{ old('fields.'.$key.'.placeholder', $field['placeholder'] ?? '') }}" style="padding: 8px 12px; font-size: 0.9rem;">
                            </td>
                            <td style="padding: 12px 16px; text-align: center;">
                                <input type="hidden" name="fields[{{ $key }}][required]" value="0">
                                <input type="checkbox" name="fields[{{ $key }}][required]" value="1" {{ old('fields.'.$key.'.required', $field['required'] ?? true) ? 'checked' : '' }} style="width:18px; height:18px; cursor:pointer;">
                            </td>
                            <td style="padding: 12px 16px; text-align: center;">
                                <input type="hidden" name="fields[{{ $key }}][visible]" value="0">
                                <input type="checkbox" name="fields[{{ $key }}][visible]" value="1" {{ old('fields.'.$key.'.visible', $field['visible'] ?? true) ? 'checked' : '' }} style="width:18px; height:18px; cursor:pointer;">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="footer-actions" style="margin-top: 16px;">
                <div class="footer-actions-left">
                    <button type="submit">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </form>
    </section>
@endsection
