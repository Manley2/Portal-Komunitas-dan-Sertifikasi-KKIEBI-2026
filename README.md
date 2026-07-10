# Portal Pendaftaran Lomba dan Sertifikasi RIIB

Aplikasi Laravel untuk mengelola:
- pendaftaran lomba mahasiswa,
- pendaftaran sertifikasi dosen/pembina,
- monitoring data oleh admin dan dosen pembimbing.

Repositori ini menggunakan pendekatan multi-role (`admin`, `lecturer`, `participant`) dan sudah disesuaikan untuk alur operasional lokal (localhost), termasuk komunikasi panitia lewat WhatsApp/telepon.

## Ringkasan Perubahan dan Fitur yang Sudah Ditambahkan

Bagian ini merangkum perubahan utama yang sudah Anda lakukan di project.

### 1. Autentikasi dan Manajemen Akun
- Menambahkan halaman dan proses `register` peserta baru.
- Menambahkan model `Participant` dan guard `participant`.
- Login sekarang mendeteksi akun lintas role (`admin`, `lecturer`, `participant`) berdasarkan username.
- Menambahkan validasi login yang lebih jelas:
- jika username ada tapi password salah, muncul pesan `kata sandi salah`.
- Menambahkan seed akun berbasis konfigurasi `.env` (opsional) untuk admin dan dosen saat aplikasi berjalan.

### 2. Perbaikan Struktur Data dan Migrasi
- Menambahkan migrasi `participants`:
- [2026_04_28_120000_create_participants_table.php](database/migrations/2026_04_28_120000_create_participants_table.php)
- Menambahkan migrasi sinkronisasi schema registrasi lama:
- [2026_04_28_120100_sync_registration_schema.php](database/migrations/2026_04_28_120100_sync_registration_schema.php)
- Menambahkan migrasi normalisasi alur sertifikasi:
- [2026_04_30_090000_normalize_sertifikasi_flow_contact_channel.php](database/migrations/2026_04_30_090000_normalize_sertifikasi_flow_contact_channel.php)
- Menghapus pola pembuatan tabel dinamis di controller dan memindahkannya ke migrasi (lebih aman dan maintainable).

### 3. Portal Publik Lomba dan Sertifikasi
- Landing route root `/` diarahkan ke halaman register.
- Portal lomba dan sertifikasi diperbarui agar selaras secara visual dan konten.
- Penyesuaian alur sertifikasi:
- komunikasi panitia ke peserta menggunakan nomor telepon/WhatsApp dari form.
- alur email notifikasi tidak lagi menjadi ketergantungan utama untuk proses sertifikasi lokal.
- Tombol/bagian helpdesk diarahkan ke kontak resmi WhatsApp panitia/channel sesuai konfigurasi.

### 4. Form Lomba dan Form Sertifikasi yang Bisa Dikelola Admin
- Menambahkan modul pengelolaan form oleh admin:
- [AdminLombaFormController.php](app/Http/Controllers/AdminLombaFormController.php)
- [AdminSertifikasiFormController.php](app/Http/Controllers/AdminSertifikasiFormController.php)
- Menambahkan halaman admin untuk mengatur:
- judul form,
- deskripsi,
- instruksi,
- visibilitas field,
- status required field,
- placeholder/label field.
- Form publik lomba dan sertifikasi sudah membaca konfigurasi dinamis tersebut.

### 5. Dashboard Admin
- Menambahkan menu dan halaman **Calendar Admin**:
- [AdminCalendarController.php](app/Http/Controllers/AdminCalendarController.php)
- [calendar.blade.php](resources/views/modules/admin/calendar.blade.php)
- Calendar menampilkan event berdasarkan `tanggal_pelaksanaan` sertifikasi.
- Bagian "Jadwal Sertifikasi Terdekat" disesuaikan dengan data yang tersedia:
- jika ada jadwal mendatang -> tampilkan upcoming,
- jika tidak ada -> tampilkan jadwal terbaru yang sudah lewat,
- jika kosong -> tampilkan status kosong.
- Sidebar admin diperbarui agar menu baru bisa diakses.

### 6. Dashboard Dosen
- Data yang tampil difilter sesuai `program_studi` dosen.
- Menambahkan filter dan pencarian pada halaman data lomba dosen:
- pencarian berdasarkan nama, NIM, email, dan WhatsApp.
- filter status tim.
- filter peran.
- Menambahkan dukungan opsi peran tetap di filter dosen:
- `Hustler`, `Hacker`, `Hipster`.
- Tombol unduh di dashboard dosen mengikuti filter aktif.
- Menambahkan halaman pengaturan akun dosen (update nama, email, telepon, password).

### 7. API dan Middleware
- Menambahkan konfigurasi rate limit API berbasis `API_RATE_LIMIT_PER_MINUTE`.
- API diberi throttle middleware (`throttle:api`) di bootstrap aplikasi.
- Penyesuaian endpoint API registrasi agar selaras dengan schema/validasi terbaru.

### 8. Konfigurasi Program Studi dan Komunitas
- Daftar program studi diperbarui (opsi `RPL` dihapus dari konfigurasi utama).
- Link komunitas WhatsApp lomba/sertifikasi dipusatkan di:
- [config/komunitas.php](config/komunitas.php)
- Variabel `.env.example` diperbarui agar mudah dikustom untuk akun dan channel WhatsApp.

### 9. Pengujian (Tests)
- Test feature diperbarui agar sesuai perilaku terbaru:
- registrasi,
- login,
- API,
- pendaftaran lomba/sertifikasi.

## Struktur Folder Penting

| Lokasi | Fungsi |
| --- | --- |
| `app/Http/Controllers/` | Logika bisnis pendaftaran, autentikasi, dashboard admin/dosen. |
| `resources/views/modules/` | View per modul: `auth`, `lomba`, `sertifikasi`, `admin`, `dosen`. |
| `routes/web.php` | Route publik dan autentikasi. |
| `routes/admin.php` | Route dashboard admin. |
| `routes/lecturer.php` | Route dashboard dosen. |
| `database/migrations/` | Definisi/perubahan schema database. |
| `config/` | Konfigurasi guard, akun awal, komunitas WhatsApp, program studi. |

## Cara Menjalankan Secara Lokal

1. Install dependency:
```bash
composer install
npm install
```

2. Siapkan environment:
```bash
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

3. Atur koneksi database di `.env`, lalu migrate:
```bash
php artisan migrate
```

4. Jalankan aplikasi:
```bash
php artisan serve
npm run dev
```

5. Akses lokal:
- `http://127.0.0.1:8000`

## Konfigurasi Akun Awal (Opsional)

Untuk auto-seed akun saat boot, aktifkan:
- `SEED_ACCOUNTS_ON_BOOT=true`

Lalu isi variabel akun admin/dosen di `.env`:
- `ADMIN_NAME`, `ADMIN_USERNAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`
- `DOSEN_NAME`, `DOSEN_USERNAME`, `DOSEN_EMAIL`, `DOSEN_PASSWORD`, `DOSEN_PHONE`, `DOSEN_PROGRAM_STUDI`

## Konfigurasi Channel/Kontak WhatsApp

Atur variabel berikut di `.env`:
- `LOMBA_WHATSAPP_GROUP_NAME`
- `LOMBA_WHATSAPP_GROUP_LINK`
- `SERTIFIKASI_WHATSAPP_GROUP_NAME`
- `SERTIFIKASI_WHATSAPP_GROUP_LINK`

## Menjalankan Test

Jalankan semua test:
```bash
php artisan test
```

Contoh test spesifik:
```bash
php artisan test --filter LombaRegistrationTest
```

## Catatan Implementasi

- Project ini didesain untuk bisa berjalan di localhost tanpa ketergantungan wajib ke layanan email eksternal.
- Alur komunikasi operasional peserta saat ini difokuskan ke telepon/WhatsApp sesuai kebutuhan panitia.
- Jika nanti ingin mengaktifkan notifikasi email kembali, fitur dapat ditambahkan sebagai kanal tambahan (bukan pengganti kontak WhatsApp).

