@php
    use Illuminate\Support\Facades\Storage;

    $tableExists = $tableExists ?? true;
    $registrations = $registrations ?? collect();
    $panelId = $panelId ?? 'panel-sertifikasi';
@endphp

<section class="card data-panel" id="{{ $panelId }}">
    <div class="card-header">
        <div class="card-title">
            <h2>Pendaftaran Sertifikasi</h2>
            <span>Daftar peserta</span>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.sertifikasi.destroy') }}" class="data-form" id="{{ $panelId }}-form">
        @csrf
        @method('DELETE')

        <input type="hidden" name="clear_all" value="0" class="clear-all-input">

        <div class="table-container">
            <table data-empty-text="Belum ada data pendaftaran sertifikasi.">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>Lokasi Kerja / Homebase Prodi</th>
                        <th>No Wa</th>
                        <th>Status Pegawai</th>
                        <th>Kategori</th>
                        <th>Judul Sertifikasi</th>
                        <th>Waktu Pelaksanaan</th>
                        <th>Tempat</th>
                        <th>Penyelenggara</th>
                        <th>CP Penyelenggara</th>
                        <th>Web Penyelenggara</th>
                        <th>Biaya</th>
                        <th>Justifikasi</th>
                        <th>Tanggal Pelaksanaan</th>
                        <th>Poster Sertifikasi</th>
                        <th class="select-column" aria-label="Pilih">
                            <button type="button" class="clear-all-button">Clear All</button>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @if (! $tableExists)
                        <tr>
                            <td colspan="19">
                                Tabel pendaftaran sertifikasi belum tersedia. Jalankan migrasi database terlebih dahulu.
                            </td>
                        </tr>
                    @else
                        @forelse ($registrations as $registration)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $registration->nama }}</td>
                                <td>{{ $registration->nip }}</td>
                                <td>{{ $registration->email }}</td>
                                <td>{{ $registration->program_studi }}</td>
                                <td>
                                    <x-contact-link :value="$registration->whatsapp" />
                                </td>
                                <td>{{ $registration->status_pegawai }}</td>
                                <td>{{ $registration->kategori }}</td>
                                <td>{{ $registration->judul_sertifikasi }}</td>
                                <td>{{ $registration->waktu_pelaksanaan }}</td>
                                <td>{{ $registration->tempat }}</td>
                                <td>{{ $registration->penyelenggara }}</td>
                                <td>{{ $registration->cp_penyelenggara }}</td>
                                <td>{{ $registration->web_penyelenggara }}</td>
                                <td>{{ $registration->biaya }}</td>
                                <td>{{ $registration->justifikasi_pemilihan_judul }}</td>
                                <td>{{ $registration->tanggal_pelaksanaan }}</td>
                                <td>
                                    @php
                                        $posterPath = $registration->poster_path;
                                        $posterExists = $posterPath
                                            ? Storage::disk('public')->exists($posterPath)
                                            : false;
                                        $posterUrl = $posterExists
                                            ? route('admin.sertifikasi.poster', $registration)
                                            : null;
                                    @endphp
                                    @if ($posterUrl)
                                        <a href="{{ $posterUrl }}">Poster</a>
                                    @elseif ($posterPath)
                                        <span>File tidak ditemukan</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="select-cell">
                                    <input type="checkbox" name="ids[]" value="{{ $registration->id }}" class="row-checkbox" />
                                </td>
                            </tr>
                        @empty
                            <tr class="empty-state">
                                <td colspan="19">Belum ada data pendaftaran sertifikasi.</td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>
    </form>

    <div class="footer-actions">
        <div class="footer-actions-left"></div>
        <div class="footer-actions-right">
            <a href="{{ route('admin.sertifikasi.download') }}" class="action-button download">Unduh</a>
            <button type="button" class="action-button delete" form="{{ $panelId }}-form">Hapus</button>
        </div>
    </div>
</section>
