# Manajemen Event

Aplikasi web manajemen dan pendaftaran event berbasis **Laravel 12** untuk keperluan proyek **UAS Pemrograman Web Berbasis Framework (PWBF)**. Aplikasi ini mendukung pengelolaan event gratis maupun berbayar dengan integrasi payment gateway **Midtrans Snap**, pembatasan kuota otomatis, serta kontrol akses berbasis peran (**Admin** dan **User/Peserta**).

---

## Fitur Utama

### 1. Halaman Publik (Tamu)
- **Katalog Event**: Menampilkan daftar event berstatus `published` yang akan datang lengkap dengan gambar sampul, kategori, jadwal, lokasi, harga (`Gratis` atau nominal Rupiah), serta sisa kuota.
- **Pencarian & Filter**: Pencarian berdasarkan judul event dan filter berdasarkan kategori, dilengkapi paginasi.
- **Detail Event**: Informasi lengkap event (poster/sampul, deskripsi, tanggal & waktu, lokasi, harga tiket, jumlah pendaftar, dan sisa kuota).

### 2. Fitur Peserta (`user`)
- **Autentikasi**: Registrasi akun baru, login, dan logout dengan proteksi middleware berbasis peran.
- **Dashboard Peserta**: Ringkasan statistik (total event diikuti, event akan datang, event sudah selesai), daftar event terdekat yang diikuti, dan rekomendasi event yang belum diikuti.
- **Pendaftaran Event**:
  - Mendukung **event gratis** (langsung aktif/terdaftar) dan **event berbayar** (otomatis diarahkan ke halaman pembayaran).
  - Validasi otomatis untuk mencegah pendaftaran ganda, pendaftaran setelah kuota penuh, atau pendaftaran pada event yang sudah lewat/ditutup.
- **Pembayaran Midtrans Snap**:
  - Pembuatan Snap Token dan halaman checkout untuk tiket berbayar.
  - Sinkronisasi status transaksi secara manual (**Cek Status**) maupun otomatis melalui **Webhook Notifikasi Midtrans** (`POST /midtrans/notifikasi`).
  - Otomatis mengaktifkan tiket (`lunas`) saat pembayaran berhasil dan menghapus registrasi jika transaksi kedaluwarsa/dibatalkan/ditolak agar kuota kembali tersedia.
- **Riwayat & Pembatalan**: Melihat seluruh riwayat pendaftaran beserta status pembayaran, melanjutkan pembayaran yang masih `pending`, atau membatalkan pendaftaran (untuk event gratis atau tiket yang belum lunas sebelum tanggal event).
- **Profil & Keamanan**: Pembaruan data profil (nama lengkap, email, nomor HP, bio) dan ubah password dengan verifikasi password saat ini.

### 3. Fitur Administrator (`admin`)
- **Dashboard Admin**:
  - Kartu ringkasan: Total Event, Event Published, Jumlah User, Total Pendaftaran, Total Pendapatan (lunas), dan Tiket Berbayar Terjual.
  - Tabel **Event Terdekat** dengan pantauan pendaftar terhadap kuota, serta daftar **Pendaftaran Terbaru**.
- **Kelola Kategori (CRUD)**: Tambah, ubah, dan hapus kategori event (dilengkapi proteksi agar kategori yang masih digunakan event tidak dapat dihapus).
- **Kelola Event (CRUD)**:
  - Tambah, ubah, dan hapus event beserta judul, kategori, deskripsi, lokasi, tanggal & waktu, kuota, harga, dan status (`draft`, `published`, `closed`).
  - Upload, ganti, dan hapus gambar sampul event (`jpg`, `jpeg`, `png`, `webp`, maks. 5 MB) dengan ilustrasi default otomatis bila tidak diunggah.
- **Daftar Peserta per Event**: Melihat daftar peserta yang terdaftar pada setiap event beserta status pembayarannya.

---

## Screenshot Aplikasi

### Katalog Event (Publik)
![Katalog Event](docs/screenshots/01-katalog-event.png)

### Detail Event
![Detail Event](docs/screenshots/02-detail-event.png)

### Dashboard Peserta
![Dashboard Peserta](docs/screenshots/03-dashboard-user.png)

### Riwayat Pendaftaran & Pembayaran
![Riwayat Pendaftaran](docs/screenshots/04-riwayat-registrasi.png)

### Konfirmasi Pembayaran Tiket
![Pembayaran Tiket](docs/screenshots/05-pembayaran-tiket.png)

### Modal Pembayaran Midtrans Snap — Pilihan Metode Pembayaran
![Midtrans Pilihan Metode Pembayaran](docs/screenshots/06-midtrans-metode-pembayaran.jpg)

### Modal Pembayaran Midtrans Snap — GoPay QRIS
![Midtrans GoPay QRIS](docs/screenshots/07-midtrans-qris.jpg)

### Modal Pembayaran Midtrans Snap — Card Payment
![Midtrans Card Payment](docs/screenshots/08-midtrans-card-payment.jpg)

### Dashboard Admin
![Dashboard Admin](docs/screenshots/09-dashboard-admin.png)

### Kelola Event (Admin)
![Kelola Event Admin](docs/screenshots/10-kelola-event-admin.png)

---

## Desain Database (ERD)

Struktur tabel utama terdiri dari `user`, `kategori`, `event`, dan `registrasi`.

![ERD Manajemen Event](docs/erd/erd-management-event.png)

Berkas sumber ERD tersedia di folder [`docs/erd/`](docs/erd/):
- [`erd-management-event.drawio`](docs/erd/erd-management-event.drawio)
- [`erd-management-event.sql`](docs/erd/erd-management-event.sql)

---

## Teknologi yang Digunakan

- **Backend**: PHP `^8.2`, Laravel `^12.0`
- **Frontend**: Blade Templates, Bootstrap `5.3.3`
- **Payment Gateway**: Midtrans Snap (`midtrans/midtrans-php ^2.6`)
- **Database**: SQLite / MySQL
- **Testing**: PHPUnit `^11.5`

---

## Instalasi & Menjalankan Proyek

### 1. Clone Repository
```bash
git clone https://github.com/arieldauddotcom/ManagementEvent-UAS_PWBF.git
cd ManagementEvent-UAS_PWBF
```

### 2. Install Dependensi
```bash
composer install
```

### 3. Konfigurasi Environment
Salin file `.env.example` menjadi `.env`, lalu sesuaikan pengaturan database dan Midtrans:
```bash
cp .env.example .env
php artisan key:generate
```

Tambahkan kredensial Midtrans (Sandbox/Production) di file `.env` jika ingin menguji fitur pembayaran:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### 4. Migrasi Database, Seeder, & Storage Link
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Jalankan Server Lokal
```bash
php artisan serve
```
Buka aplikasi di browser melalui `http://127.0.0.1:8000`.

---

## Akun Default (Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun berikut tersedia untuk pengujian:

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@test.aja` | `admin1234` |
| **User** | `user@test.aja` | `user1234` |

---

## Pengujian (Automated Tests)

Proyek ini dilengkapi feature test yang mencakup autentikasi, hak akses role, katalog event, manajemen event admin, pendaftaran, pembayaran Midtrans, dashboard, dan profil (`tests/Feature/`).

Jalankan seluruh pengujian dengan perintah:
```bash
php artisan test
```
