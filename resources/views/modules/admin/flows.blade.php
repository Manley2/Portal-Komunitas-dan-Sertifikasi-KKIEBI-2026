@extends('modules.admin.layouts.dashboard', [
    'activeTab' => 'alur',
    'navigationMode' => 'links',
])

@section('title', 'Kelola Alur Pendaftaran - Dashboard Admin')

@section('content')
    @php
        $flowCollections = collect($flows ?? []);
        $typeLabels = [
            'lomba' => 'Portal Lomba',
            'sertifikasi' => 'Portal Sertifikasi',
        ];
        $statusMessage = session('status');
        $currentEditor = (string) old('flow_id');
        $settings = $settings ?? [];
    @endphp

    <section class="card">
        <header class="card-header">
            <div class="card-title">
                <span>Pengaturan Header</span>
                <h2>Kelola Judul & Deskripsi Portal</h2>
            </div>
        </header>

        <form method="POST" action="{{ route('admin.alur.settings') }}" class="flow-create-form">
            @csrf
            <div class="flow-management-grid">
                <!-- Portal Lomba Settings -->
                <article class="flow-column">
                    <h3>Header Portal Lomba</h3>
                    <fieldset>
                        <div class="form-field">
                            <label for="lomba_title">Judul Portal Lomba</label>
                            <input
                                type="text"
                                id="lomba_title"
                                name="lomba_title"
                                value="{{ old('lomba_title', $settings['lomba_title'] ?? '') }}"
                                required
                            />
                            <div class="form-field" style="margin-top: 12px;">
                                <label for="lomba_title_align">Format Judul</label>
                                <select id="lomba_title_align" name="lomba_title_align">
                                    <option value="left" @selected(old('lomba_title_align', $settings['lomba_title_align'] ?? 'center') === 'left')>Rata Kiri</option>
                                    <option value="center" @selected(old('lomba_title_align', $settings['lomba_title_align'] ?? 'center') === 'center')>Rata Tengah</option>
                                    <option value="right" @selected(old('lomba_title_align', $settings['lomba_title_align'] ?? 'center') === 'right')>Rata Kanan</option>
                                    <option value="justify" @selected(old('lomba_title_align', $settings['lomba_title_align'] ?? 'center') === 'justify')>Rata Kiri Kanan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="lomba_description">Deskripsi Portal Lomba</label>
                            <textarea id="lomba_description" name="lomba_description" rows="4" required>{{ old('lomba_description', $settings['lomba_description'] ?? '') }}</textarea>
                            <div class="form-field" style="margin-top: 12px;">
                                <label for="lomba_description_align">Format Deskripsi</label>
                                <select id="lomba_description_align" name="lomba_description_align">
                                    <option value="left" @selected(old('lomba_description_align', $settings['lomba_description_align'] ?? 'center') === 'left')>Rata Kiri</option>
                                    <option value="center" @selected(old('lomba_description_align', $settings['lomba_description_align'] ?? 'center') === 'center')>Rata Tengah</option>
                                    <option value="right" @selected(old('lomba_description_align', $settings['lomba_description_align'] ?? 'center') === 'right')>Rata Kanan</option>
                                    <option value="justify" @selected(old('lomba_description_align', $settings['lomba_description_align'] ?? 'center') === 'justify')>Rata Kiri Kanan</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                </article>

                <!-- Portal Sertifikasi Settings -->
                <article class="flow-column">
                    <h3>Header Portal Sertifikasi</h3>
                    <fieldset>
                        <div class="form-field">
                            <label for="sertifikasi_title">Judul Portal Sertifikasi</label>
                            <input
                                type="text"
                                id="sertifikasi_title"
                                name="sertifikasi_title"
                                value="{{ old('sertifikasi_title', $settings['sertifikasi_title'] ?? '') }}"
                                required
                            />
                            <div class="form-field" style="margin-top: 12px;">
                                <label for="sertifikasi_title_align">Format Judul</label>
                                <select id="sertifikasi_title_align" name="sertifikasi_title_align">
                                    <option value="left" @selected(old('sertifikasi_title_align', $settings['sertifikasi_title_align'] ?? 'center') === 'left')>Rata Kiri</option>
                                    <option value="center" @selected(old('sertifikasi_title_align', $settings['sertifikasi_title_align'] ?? 'center') === 'center')>Rata Tengah</option>
                                    <option value="right" @selected(old('sertifikasi_title_align', $settings['sertifikasi_title_align'] ?? 'center') === 'right')>Rata Kanan</option>
                                    <option value="justify" @selected(old('sertifikasi_title_align', $settings['sertifikasi_title_align'] ?? 'center') === 'justify')>Rata Kiri Kanan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-field">
                            <label for="sertifikasi_description">Deskripsi Portal Sertifikasi</label>
                            <textarea id="sertifikasi_description" name="sertifikasi_description" rows="4" required>{{ old('sertifikasi_description', $settings['sertifikasi_description'] ?? '') }}</textarea>
                            <div class="form-field" style="margin-top: 12px;">
                                <label for="sertifikasi_description_align">Format Deskripsi</label>
                                <select id="sertifikasi_description_align" name="sertifikasi_description_align">
                                    <option value="left" @selected(old('sertifikasi_description_align', $settings['sertifikasi_description_align'] ?? 'center') === 'left')>Rata Kiri</option>
                                    <option value="center" @selected(old('sertifikasi_description_align', $settings['sertifikasi_description_align'] ?? 'center') === 'center')>Rata Tengah</option>
                                    <option value="right" @selected(old('sertifikasi_description_align', $settings['sertifikasi_description_align'] ?? 'center') === 'right')>Rata Kanan</option>
                                    <option value="justify" @selected(old('sertifikasi_description_align', $settings['sertifikasi_description_align'] ?? 'center') === 'justify')>Rata Kiri Kanan</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>
                </article>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit">Simpan Pengaturan Header</button>
            </div>
        </form>
    </section>

    <section class="card">
        <header class="card-header">
            <div class="card-title">
                <span>Konten Publik</span>
                <h2>Tambah Kotak Alur</h2>
            </div>
        </header>

        @if ($statusMessage)
            <div class="status-message" role="status">{{ $statusMessage }}</div>
        @endif

        @if ($errors->any())
            <div class="error-message" role="alert">
                <strong>Periksa kembali data yang Anda masukkan:</strong>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.alur.store') }}" class="flow-create-form">
            @csrf
            <fieldset>
                <div class="form-row two-columns">
                    <div class="form-field">
                        <label for="type">Jenis Portal</label>
                        <select id="type" name="type" required>
                            <option value="" disabled @selected(blank(old('type')))>
                                Pilih jenis portal
                            </option>
                            @foreach ($typeLabels as $type => $label)
                                <option value="{{ $type }}" @selected(old('type') === $type)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="sequence">Urutan Tampil</label>
                        <input
                            type="number"
                            id="sequence"
                            name="sequence"
                            min="1"
                            max="99"
                            value="{{ old('sequence', 1) }}"
                            required
                        />
                        <p class="form-help">Gunakan angka kecil untuk posisi paling awal.</p>
                    </div>
                </div>

                <div class="form-field">
                    <label for="title">Judul Alur</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        required
                    />
                </div>

                <div class="form-field">
                    <label for="description">Penjelasan Alur</label>
                    <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                    <p class="form-help">Gunakan maksimal 2-3 kalimat agar ringkas.</p>
                </div>

                <div class="form-field">
                    <label for="link">Link Pendukung (Opsional)</label>
                    <input
                        type="url"
                        id="link"
                        name="link"
                        value="{{ old('link') }}"
                        placeholder="https://contoh.link"
                        inputmode="url"
                    />
                </div>
            </fieldset>

            <button type="submit">Simpan Kotak Alur</button>
        </form>
    </section>

    <section class="card">
        <header class="card-header">
            <div class="card-title">
                <span>Alur Aktif</span>
                <h2>Kelola Konten</h2>
            </div>
        </header>

        <div class="flow-management-grid">
            @foreach ($typeLabels as $type => $label)
                @php
                    /** @var \Illuminate\Support\Collection<int, \App\Models\RegistrationFlow> $entries */
                    $entries = $flowCollections[$type] ?? collect();
                @endphp
                <article class="flow-column">
                    <h3>{{ $label }}</h3>

                    @forelse ($entries as $entry)
                        @php
                            $formId = 'flow-update-' . $entry->id;
                            $deleteFormId = 'flow-delete-' . $entry->id;
                            $isEditingThis = $currentEditor === (string) $entry->id;
                        @endphp
                        <div class="flow-entry">
                            <form
                                method="POST"
                                action="{{ route('admin.alur.update', $entry) }}"
                                id="{{ $formId }}"
                                class="flow-edit-form"
                            >
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="flow_id" value="{{ $entry->id }}" />
                                <div class="form-row two-columns">
                                    <div class="form-field">
                                        <label for="type-{{ $entry->id }}">Jenis Portal</label>
                                        <select id="type-{{ $entry->id }}" name="type" required>
                                            @foreach ($typeLabels as $value => $optionLabel)
                                                <option
                                                    value="{{ $value }}"
                                                    @selected(($isEditingThis ? old('type') : $entry->type) === $value)
                                                >
                                                    {{ $optionLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-field">
                                        <label for="sequence-{{ $entry->id }}">Urutan Tampil</label>
                                        <input
                                            type="number"
                                            id="sequence-{{ $entry->id }}"
                                            name="sequence"
                                            min="1"
                                            max="99"
                                            value="{{ $isEditingThis ? old('sequence') : $entry->sequence }}"
                                            required
                                        />
                                    </div>
                                </div>

                                <div class="form-field">
                                    <label for="title-{{ $entry->id }}">Judul Alur</label>
                                    <input
                                        type="text"
                                        id="title-{{ $entry->id }}"
                                        name="title"
                                        value="{{ $isEditingThis ? old('title') : $entry->title }}"
                                        required
                                    />
                                </div>

                                <div class="form-field">
                                    <label for="description-{{ $entry->id }}">Penjelasan Alur</label>
                                    <textarea id="description-{{ $entry->id }}" name="description" rows="4" required>{{ $isEditingThis ? old('description') : $entry->description }}</textarea>
                                </div>

                                <div class="form-field">
                                    <label for="link-{{ $entry->id }}">Link Pendukung</label>
                                    <input
                                        type="url"
                                        id="link-{{ $entry->id }}"
                                        name="link"
                                        value="{{ $isEditingThis ? old('link') : $entry->link }}"
                                        placeholder="Opsional"
                                        inputmode="url"
                                    />
                                </div>
                            </form>

                            <form
                                method="POST"
                                action="{{ route('admin.alur.destroy', $entry) }}"
                                id="{{ $deleteFormId }}"
                            >
                                @csrf
                                @method('DELETE')
                            </form>

                            <div class="flow-item-actions">
                                <button type="submit" form="{{ $formId }}">Simpan Perubahan</button>
                                <button
                                    type="submit"
                                    form="{{ $deleteFormId }}"
                                    class="button-danger"
                                    onclick="return confirm('Hapus kotak alur ini? Tindakan tidak dapat dibatalkan.');"
                                >
                                    Hapus Kotak
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="empty-flow-state">Belum ada alur yang ditampilkan.</p>
                    @endforelse
                </article>
            @endforeach
        </div>
    </section>
@endsection
