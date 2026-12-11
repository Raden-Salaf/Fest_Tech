# FEST.TECH — Festival Teknologi UNUSIA

Platform informasi dan pengelolaan kompetisi **Festival Teknologi Universitas Nahdlatul Ulama Indonesia (UNUSIA)**.

FEST.TECH dibangun menggunakan Laravel dengan pendekatan **Monolithic MVC Architecture**. Satu aplikasi Laravel menangani halaman publik, autentikasi, area peserta, dashboard administrator, database, penyimpanan berkas, dan proses antrean email.

> **Status dokumentasi:** Disusun berdasarkan implementasi dan keputusan proyek hingga 11 Desember 2026. Beberapa detail operasional deployment produksi masih berupa rencana dan akan diperbarui setelah server produksi benar-benar dikonfigurasi.

---

## Daftar Isi

1. [Gambaran Proyek](#gambaran-proyek)
2. [Fitur Aplikasi](#fitur-aplikasi)
3. [Teknologi](#teknologi)
4. [Arsitektur Aplikasi](#arsitektur-aplikasi)
5. [Alur Bisnis Utama](#alur-bisnis-utama)
6. [Persyaratan Sistem](#persyaratan-sistem)
7. [Instalasi Lokal di Ubuntu](#instalasi-lokal-di-ubuntu)
8. [Konfigurasi Environment](#konfigurasi-environment)
9. [Menjalankan Aplikasi](#menjalankan-aplikasi)
10. [Queue dan Email](#queue-dan-email)
11. [Struktur Modul](#struktur-modul)
12. [Akun dan Hak Akses](#akun-dan-hak-akses)
13. [Perintah Artisan Penting](#perintah-artisan-penting)
14. [Pengujian dan Pemeriksaan](#pengujian-dan-pemeriksaan)
15. [Keamanan dan Pengelolaan File](#keamanan-dan-pengelolaan-file)
16. [Deployment](#deployment)
17. [Operasional, Backup, dan Pemulihan](#operasional-backup-dan-pemulihan)
18. [Troubleshooting](#troubleshooting)
19. [Alur Kerja Git](#alur-kerja-git)
20. [Dokumentasi Resmi](#dokumentasi-resmi)
21. [Kontributor dan Identitas](#kontributor-dan-identitas)

---

## Gambaran Proyek

FEST.TECH merupakan platform terpusat untuk mendukung penyelenggaraan festival teknologi dan kompetisi bagi siswa SMA/SMK/sederajat.

Platform ini menyediakan fasilitas untuk:

1. Menyampaikan informasi festival kepada pengunjung.
2. Menampilkan kompetisi, berita, sponsor, panitia, penanggung jawab (PJ), dan juri.
3. Memfasilitasi peserta membuat akun dan mendaftar kompetisi.
4. Mengelola verifikasi pendaftaran peserta.
5. Memungkinkan peserta mengirim dan memperbarui karya sesuai aturan kompetisi.
6. Membantu administrator mengelola konten, peserta, kompetisi, dan data operasional.
7. Mengirimkan notifikasi email secara asynchronous.

Tema festival mengangkat perkembangan teknologi, Industry 4.0, dan kecerdasan buatan.

### Identitas Proyek

| Informasi | Keterangan |
|---|---|
| Nama | FEST.TECH — Festival Teknologi UNUSIA |
| Institusi | Universitas Nahdlatul Ulama Indonesia |
| Tagline | **YOUR IDEAS. YOUR FUTURE.** |
| Supporting line | **JOIN THE NEXT GENERATION.** |
| Kontak | unusiafestivalteknologi@gmail.com |
| Pengembang | Abiyasa Fadli Akbar |

---

## Fitur Aplikasi

### 1. Halaman Publik

Halaman publik dapat diakses tanpa login.

Fitur yang tersedia:

- Homepage dengan hero video.
- Halaman informasi festival.
- Daftar berita dan halaman detail berita.
- Daftar kompetisi dan detail setiap kompetisi.
- Informasi sponsor.
- Informasi panitia.
- Informasi penanggung jawab (PJ) dan juri pada detail kompetisi.
- Informasi kontak dan identitas penyelenggara.

### 2. Autentikasi dan Area Peserta

- Registrasi dan login peserta.
- Dashboard peserta.
- Daftar kompetisi yang tersedia.
- Formulir pendaftaran kompetisi.
- Informasi status verifikasi pendaftaran.
- Riwayat pengajuan ulang ketika pendaftaran ditolak.
- Halaman pengumpulan karya.
- Riwayat versi pengumpulan karya.
- Fitur Twibbon bagi peserta yang memenuhi persyaratan.

### 3. Pendaftaran Kompetisi

Sistem pendaftaran mendukung:

- Formulir pendaftaran berdasarkan konfigurasi kompetisi.
- Pendaftaran individu maupun tim.
- Ketua tim dihitung sebagai salah satu anggota tim.
- Batas minimal dan maksimal anggota tim.
- Bukti pembayaran sesuai metode yang disediakan.
- Status pendaftaran `pending`, `approved`, dan `rejected`.
- Pengajuan ulang sesuai alur yang tersedia.
- Perhitungan kuota berdasarkan pendaftaran yang telah disetujui.
- Pengamanan proses pemeriksaan kuota menggunakan transaksi database untuk mengurangi risiko dua pendaftaran mengambil slot terakhir secara bersamaan.

### 4. Pengumpulan Karya

Pengumpulan karya menggunakan pendekatan **form builder per kompetisi**, sehingga administrator tidak dibatasi oleh satu jenis formulir atau satu kolom tautan untuk seluruh kompetisi.

Administrator dapat mengatur:

- Status aktif/nonaktif pengumpulan karya.
- Waktu mulai pengumpulan dan deadline.
- Apakah revisi diperbolehkan.
- Field yang ditampilkan kepada peserta.
- Urutan field.
- Field wajib atau opsional.
- Status aktif/nonaktif setiap field.
- Jenis field: `text`, `url`, `textarea`, `select`, `checkbox`, dan `file`.
- Opsi pilihan untuk field `select` dan `checkbox`.
- Ketentuan tipe serta ukuran file yang dapat diunggah.

Peserta dengan pendaftaran berstatus `approved` dapat mengirim karya sesuai jadwal dan konfigurasi kompetisi.

Sistem mendukung pembaruan sebagian isian dengan mempertahankan jawaban sebelumnya. Setiap pengiriman baru dicatat sebagai versi sehingga riwayat pengiriman dan berkas versi sebelumnya tetap tersedia.

### 5. Dashboard Administrator

Area administrator dilindungi autentikasi dan middleware role admin.

Fitur pengelolaan meliputi:

- Dashboard ringkasan.
- Kompetisi dan konfigurasi kompetisi.
- Pendaftaran dan verifikasi peserta.
- Data peserta dan ekspor Excel.
- Pengaturan pengumpulan karya.
- Field builder pengumpulan karya.
- Pengumpulan karya peserta dan riwayat versinya.
- Berita.
- Sponsor.
- Panitia.
- PJ dan juri.
- Twibbon kompetisi.
- Pengaturan identitas dan informasi situs.

Prefix route administrator adalah `/admin`.

### 6. Twibbon

- Administrator mengunggah dan mengganti aset Twibbon per kompetisi.
- Twibbon ditujukan kepada peserta yang memenuhi syarat.
- Peserta dapat memasukkan foto.
- Peserta dapat mengatur posisi, ukuran, dan zoom foto.
- Hasil Twibbon dapat diunduh.
- Administrator dapat menyiapkan caption atau broadcast yang dapat disalin.
- Aset disimpan pada storage aplikasi.

### 7. Email dan Queue

Sistem menyediakan notifikasi email untuk:

- Pendaftaran peserta yang telah disetujui.
- Pengiriman karya oleh peserta.

Pengiriman email dijalankan melalui Laravel Queue agar request web tidak harus menunggu proses SMTP selesai.

Konfigurasi yang telah diuji pada lingkungan pengembangan:

- Laravel Mail.
- Gmail SMTP.
- Database Queue.
- Supervisor sebagai process monitor untuk queue worker.

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP dan Laravel 13 |
| Bahasa | PHP, JavaScript |
| Frontend | Blade, HTML, CSS, JavaScript |
| Styling | Tailwind CSS 4 |
| Build asset | Vite 7 |
| Database | MySQL 8 |
| ORM | Laravel Eloquent |
| Autentikasi dan otorisasi | Laravel Auth dan middleware role |
| Spreadsheet export | Maatwebsite Excel |
| Email | Laravel Mail dan SMTP |
| Background job | Laravel Queue (database driver) |
| Process monitor | Supervisor |
| Web server lokal | Apache atau Laravel development server |
| Sistem operasi pengembangan | Ubuntu |

### Versi Software Lingkungan Pengembangan

Versi software lokal yang tercatat pada 11 Desember 2026:

| Software | Versi |
|---|---|
| Ubuntu | 26.04.1 |
| PHP | 8.6.0 |
| Composer | 2.9.5 |
| MySQL | 8.4.13 |
| Apache | 2.4.66 |
| Node.js | 22.22.1 |
| Vite | 7.0.7 |

Versi pada server deployment dapat berbeda. Gunakan `composer.json`, `composer.lock`, `package.json`, dan `package-lock.json` sebagai acuan dependensi proyek.

---

## Arsitektur Aplikasi

FEST.TECH menggunakan **Laravel Monolithic MVC Architecture**, bukan microservices.

Pemisahan fitur dilakukan pada level route, controller, model, service, request validation, dan view.

### Diagram Arsitektur dan Alur Sistem

![FEST.TECH Architecture and Business Flow](docs/architecture-flowchart.png)

File diagram tersedia dalam beberapa format:

- [PNG — Diagram visual](docs/architecture-flowchart.png)
- [SVG — Diagram vektor](docs/architecture-flowchart.svg)
- [Mermaid — Source diagram](docs/architecture-flowchart.mmd)
- [Graphviz DOT — Source diagram](docs/architecture-flowchart.dot)

### Komponen Inti

| Komponen | Tanggung Jawab |
|---|---|
| Routes | Memetakan URL ke controller dan menerapkan middleware |
| Controllers | Menerima request, menjalankan validasi, dan mengembalikan response |
| Services | Menangani proses bisnis yang dipisahkan dari controller |
| Models/Eloquent | Merepresentasikan data dan relasi database |
| Blade | Merender halaman publik, peserta, dan administrator |
| MySQL | Menyimpan data aplikasi |
| Storage | Menyimpan bukti pendaftaran, file karya, Twibbon, dan aset lainnya |
| Laravel Queue | Menangani pekerjaan asynchronous |
| Queue Worker | Memproses pekerjaan yang masuk ke antrean |
| SMTP | Mengirim email ke penerima |

### Gambaran Interaksi

1. Pengunjung, peserta, dan administrator mengakses aplikasi melalui route.
2. Middleware memeriksa autentikasi dan hak akses.
3. Controller menerima request dan menjalankan proses yang diperlukan.
4. Service dan model mengelola logika bisnis serta data.
5. Laravel berinteraksi dengan database dan storage.
6. Proses email dimasukkan ke queue.
7. Queue worker memproses pengiriman email melalui SMTP.

---

## Alur Bisnis Utama

### 1. Alur Pendaftaran

1. Pengunjung membuka halaman kompetisi.
2. Peserta login atau membuat akun.
3. Peserta memilih kompetisi yang masih menerima pendaftaran.
4. Sistem memeriksa status kompetisi, jadwal, kuota, dan persyaratan tim.
5. Peserta mengisi formulir dan mengunggah dokumen atau bukti yang diminta.
6. Sistem menyimpan pendaftaran dengan status awal.
7. Administrator memeriksa pendaftaran.
8. Jika disetujui, status menjadi `approved` dan email notifikasi dimasukkan ke queue.
9. Jika ditolak, peserta melihat status dan alasan penolakan serta dapat mengajukan ulang melalui alur yang tersedia.

### 2. Alur Pengumpulan Karya

1. Administrator mengaktifkan pengumpulan karya pada kompetisi.
2. Administrator menentukan jadwal buka dan deadline.
3. Administrator menyusun field formulir dan aturan upload.
4. Peserta dengan pendaftaran `approved` membuka halaman pengumpulan.
5. Sistem memeriksa kelayakan peserta dan jadwal.
6. Peserta mengisi formulir dan mengirim karya.
7. Sistem menyimpan jawaban, file, dan versi pengiriman.
8. Email pemberitahuan pengumpulan karya diproses melalui queue.
9. Jika revisi diizinkan, peserta dapat memperbarui pengiriman dan versi sebelumnya tetap menjadi riwayat.

### 3. Alur Email

1. Proses bisnis memicu pembuatan job email.
2. Job disimpan pada tabel queue MySQL.
3. Queue worker mengambil job.
4. Laravel Mail mengirim email melalui SMTP.
5. Job selesai atau dicatat sebagai gagal untuk diperiksa dan dicoba kembali jika aman.

---

## Persyaratan Sistem

Untuk pengembangan lokal Ubuntu, siapkan:

- Git.
- PHP sesuai constraint proyek pada `composer.json`.
- Ekstensi PHP yang dibutuhkan Laravel dan dependensi Composer.
- Composer.
- MySQL 8.x.
- Node.js dan npm.
- Web server (opsional untuk development server; Apache atau Nginx untuk konfigurasi web server).
- Akses SMTP jika ingin menguji email keluar.

> Jangan menebak versi PHP hanya dari dokumentasi umum. Periksa bagian `require.php` pada `composer.json`. Versi runtime harus kompatibel dengan constraint proyek.

---

## Instalasi Lokal di Ubuntu

### 1. Clone Repository

```bash
git clone https://github.com/Raden-Salaf/Fest_Tech.git
cd Fest_Tech
```

Jika repository bersifat private, pastikan akun GitHub memiliki akses.

### 2. Periksa Versi Runtime

```bash
php -v
composer --version
mysql --version
node -v
npm -v
```

Periksa ekstensi PHP:

```bash
php -m
```

Pastikan PHP dan ekstensi yang diperlukan memenuhi kebutuhan pada `composer.json`.

### 3. Instal Dependensi PHP

```bash
composer install
```

Gunakan `composer install`, bukan `composer update`, agar versi paket mengikuti `composer.lock`.

### 4. Instal Dependensi Frontend

```bash
npm install
```

### 5. Siapkan File Environment

Salin template environment:

```bash
cp .env.example .env
```

Edit file `.env` dan isi konfigurasi sesuai lingkungan lokal.

Jangan pernah memasukkan file `.env` asli ke repository.

### 6. Buat Database MySQL

Masuk ke MySQL menggunakan akun yang memiliki hak untuk membuat database:

```bash
sudo mysql
```

Contoh SQL:

```sql
CREATE DATABASE fest_tek
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER 'bejo_dev'@'localhost'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

GRANT ALL PRIVILEGES ON fest_tek.*
TO 'bejo_dev'@'localhost';

FLUSH PRIVILEGES;
EXIT;
```

Sesuaikan nama database, username, dan password dengan lingkungan masing-masing.

Jangan gunakan password contoh pada server publik.

### 7. Konfigurasikan Koneksi Database

Contoh konfigurasi `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fest_tek
DB_USERNAME=bejo_dev
DB_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT
```

### 8. Generate Application Key

```bash
php artisan key:generate
```

Application key digunakan Laravel untuk kebutuhan enkripsi aplikasi. Jangan mengganti key pada aplikasi yang sudah berjalan tanpa memahami dampaknya terhadap data terenkripsi.

### 9. Jalankan Migration

```bash
php artisan migrate
```

Perintah tersebut membuat tabel database sesuai migration yang tersedia.

### 10. Siapkan Akun Administrator

Akun administrator awal dibuat melalui `AdminUserSeeder`.

Isi konfigurasi berikut pada `.env`:

```dotenv
ADMIN_NAME="Administrator FEST.TECH"
ADMIN_EMAIL=alamat-admin@example.com
ADMIN_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT
```

Jalankan seeder administrator secara eksplisit:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Seeder menggunakan `updateOrCreate` berdasarkan email. Jika akun dengan email yang sama sudah ada, data nama, password, dan role admin akan diperbarui mengikuti konfigurasi environment.

**Perhatian:** Menjalankan seeder tersebut kembali dapat mengganti password akun administrator yang sudah ada.

`DatabaseSeeder` dan `AdminUserSeeder` merupakan seeder yang berbeda. Pada implementasi saat dokumentasi ini dibuat, `DatabaseSeeder` membuat data Test User dan tidak otomatis menjalankan `AdminUserSeeder`.

Jangan menjalankan seeder pada database penting sebelum memeriksa isi seeder yang akan dijalankan.

### 11. Siapkan Storage Link

```bash
php artisan storage:link
```

Perintah ini membuat symbolic link untuk file yang memang ditujukan bagi akses publik.

File privat tetap harus dilayani melalui mekanisme otorisasi aplikasi.

### 12. Build Asset Frontend

Untuk development:

```bash
npm run dev
```

Untuk build:

```bash
npm run build
```

### 13. Jalankan Aplikasi

Jalankan Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Buka alamat development server yang ditampilkan oleh Artisan.

Development server bukan pengganti konfigurasi web server untuk deployment produksi.

---

## Konfigurasi Environment

File `.env.example` menjadi template konfigurasi environment. Nilai rahasia harus diisi sendiri pada `.env` atau environment variables milik platform deployment.

### Konfigurasi Aplikasi

```dotenv
APP_NAME="FEST.TECH"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
```

### Konfigurasi Database

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fest_tek
DB_USERNAME=
DB_PASSWORD=
```

### Session, Cache, dan Queue

```dotenv
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Konfigurasi Email

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=unusiafestivalteknologi@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
MAIL_ADMIN_ADDRESS=unusiafestivalteknologi@gmail.com
```

### Variabel Administrator

```dotenv
ADMIN_NAME="Administrator FEST.TECH"
ADMIN_EMAIL=
ADMIN_PASSWORD=
```

### Catatan Environment

- Sesuaikan konfigurasi database dengan database yang digunakan.
- Pastikan migration yang dibutuhkan untuk session, cache, dan queue tersedia.
- Untuk Gmail SMTP, gunakan kredensial SMTP yang sesuai. Jika menggunakan Google App Password, simpan secara rahasia.
- `MAIL_FROM_ADDRESS` merupakan alamat pengirim email.
- `MAIL_FROM_NAME` merupakan nama yang ditampilkan sebagai pengirim.
- `MAIL_ADMIN_ADDRESS` merupakan alamat penerima notifikasi administrator.
- `ADMIN_EMAIL` merupakan identitas login akun administrator.
- `ADMIN_PASSWORD` merupakan password akun administrator.
- Alamat pengirim email dan email login administrator memiliki fungsi yang berbeda meskipun dapat menggunakan alamat yang sama.
- Jangan pernah membagikan isi `.env`, `APP_KEY`, password database, token, atau kredensial SMTP.
- `APP_DEBUG=true` hanya untuk lingkungan lokal.
- Pada server publik gunakan `APP_ENV=production` dan `APP_DEBUG=false`.
- `APP_URL` harus menggunakan domain environment yang sedang digunakan.

Setelah mengubah konfigurasi, bersihkan cache konfigurasi apabila aplikasi masih membaca konfigurasi lama:

```bash
php artisan optimize:clear
```

---

## Menjalankan Aplikasi

Untuk development lokal, jalankan proses berikut pada terminal terpisah.

**Terminal 1 — Laravel**

```bash
php artisan serve
```

**Terminal 2 — Vite**

```bash
npm run dev
```

**Terminal 3 — Queue Worker**

```bash
php artisan queue:work database
```

Untuk simulasi build seperti deployment:

```bash
npm run build
```

Queue worker diperlukan agar pekerjaan email yang masuk ke antrean dapat diproses.

---

## Queue dan Email

Laravel Queue digunakan untuk menjalankan pekerjaan asynchronous, termasuk pengiriman notifikasi email.

### Menjalankan Worker Secara Manual

```bash
php artisan queue:work database
```

Menjalankan worker sampai antrean kosong lalu berhenti:

```bash
php artisan queue:work database --stop-when-empty
```

### Memeriksa Antrean

```bash
php artisan queue:monitor database
php artisan queue:failed
```

### Retry Job Gagal

```bash
php artisan queue:retry all
```

Pastikan penyebab kegagalan sudah diperbaiki sebelum menjalankan retry. Periksa juga apakah pekerjaan aman untuk diulang.

### Supervisor pada Ubuntu

Pada lingkungan Ubuntu yang menggunakan Supervisor, queue worker dijalankan sebagai proses yang dipantau dan otomatis dimulai kembali ketika berhenti.

Contoh konfigurasi konseptual:

```ini
[program:fest-tekt-worker]
command=/usr/bin/php /path/to/Fest_Tech/artisan queue:work database --sleep=3 --tries=3 --backoff=10 --timeout=60
directory=/path/to/Fest_Tech
autostart=true
autorestart=true
startsecs=5
startretries=3
stopwaitsecs=3600
user=APP_LINUX_USER
redirect_stderr=true
stdout_logfile=/path/to/Fest_Tech/storage/logs/supervisor-worker.log
stdout_logfile_maxbytes=10MB
stdout_logfile_backups=5
```

Ganti:

- `/path/to/Fest_Tech` dengan direktori aplikasi sebenarnya.
- `APP_LINUX_USER` dengan user Linux yang sesuai.
- Lokasi log dengan direktori log aplikasi.

Setelah perubahan konfigurasi Supervisor:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status
```

Pastikan worker memiliki akses yang tepat ke direktori proyek, storage, dan log.

> Pada platform deployment seperti Railway, worker dapat dijalankan sebagai service atau proses terpisah sesuai konfigurasi platform. Supervisor tidak harus digunakan jika platform sudah menyediakan process management yang sesuai.

---

## Struktur Modul

Struktur direktori inti tetap mengikuti konvensi Laravel. Pembagian modul bisnis utama:

| Modul | Tanggung Jawab |
|---|---|
| Public | Homepage, festival, berita, sponsor, panitia, kompetisi |
| Auth | Registrasi, login, logout |
| Participant | Dashboard, pendaftaran, status, pengumpulan karya, Twibbon |
| Admin | Dashboard dan pengelolaan data |
| Competition | Data kompetisi, jadwal, kuota, tipe kompetisi |
| Registration | Form pendaftaran, verifikasi, pengajuan ulang, bukti pembayaran |
| Submission | Pengaturan pengumpulan, field builder, jawaban, file, versioning |
| Twibbon | Aset Twibbon dan pembuatan hasil oleh peserta |
| Content | Berita, sponsor, panitia, informasi situs |
| Mail/Queue | Notifikasi email asynchronous |

### Area Route

- Route publik: halaman yang dapat dibuka tanpa login.
- Route peserta: dilindungi autentikasi dan role `participant`.
- Route administrator: menggunakan prefix `/admin`, name prefix `admin.`, autentikasi, dan role `admin`.

Untuk melihat route aktual:

```bash
php artisan route:list
```

Khusus route administrator:

```bash
php artisan route:list --path=admin
```

Daftar route dari perintah tersebut merupakan sumber paling akurat apabila route berubah setelah dokumentasi ini dibuat.

---

## Akun dan Hak Akses

| Role | Hak Akses |
|---|---|
| Pengunjung | Melihat halaman dan informasi publik |
| Participant | Mengelola akun sendiri, mendaftar kompetisi, melihat status, mengirim karya, menggunakan Twibbon sesuai kelayakan |
| Admin | Mengelola kompetisi, peserta, pendaftaran, karya, konten, dan pengaturan situs |

Pembuatan akun administrator dilakukan melalui mekanisme aplikasi atau proses administrasi database yang aman.

Jangan menambahkan kredensial administrator default ke README atau repository.

---

## Perintah Artisan Penting

### Informasi dan Pemeriksaan

```bash
# Melihat route
php artisan route:list

# Melihat status migration
php artisan migrate:status

# Melihat informasi aplikasi
php artisan about
```

### Database

```bash
# Menjalankan migration
php artisan migrate

# Menjalankan seeder administrator secara eksplisit
php artisan db:seed --class=AdminUserSeeder
```

### Storage dan Cache

```bash
# Membuat symbolic link storage
php artisan storage:link

# Membersihkan cache aplikasi
php artisan optimize:clear

# Membuat cache untuk deployment setelah konfigurasi siap
php artisan optimize
```

### Queue

```bash
# Menjalankan queue worker
php artisan queue:work database

# Melihat job gagal
php artisan queue:failed

# Retry seluruh job gagal
php artisan queue:retry all
```

### Testing

```bash
php artisan test
```

> Hindari `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel sebelum menjalankan migration kembali.

---

## Pengujian dan Pemeriksaan

Sebelum perubahan digabungkan atau deployment dilakukan, lakukan pemeriksaan berikut:

1. Jalankan `composer install` pada environment bersih.
2. Pastikan konfigurasi environment benar.
3. Jalankan migration pada database uji.
4. Jalankan `php artisan test`.
5. Jalankan `npm run build`.
6. Periksa route menggunakan `php artisan route:list`.
7. Uji alur login peserta dan administrator.
8. Uji pendaftaran individu dan tim.
9. Uji perhitungan kuota dan proses verifikasi.
10. Uji upload bukti pendaftaran.
11. Uji pengajuan ulang pendaftaran.
12. Uji pengumpulan karya dan validasi field dinamis.
13. Uji revisi serta riwayat versi.
14. Uji notifikasi email dan pemrosesan queue.
15. Uji pembatasan akses file privat.

Jangan menyatakan seluruh test lulus hanya karena proses build berhasil. Catat hasil test aktual dari environment yang digunakan.

---

## Keamanan dan Pengelolaan File

Hal-hal yang harus diperhatikan:

- `.env` tidak boleh masuk repository.
- Jangan commit password, token, private key, atau App Password SMTP.
- Gunakan `APP_DEBUG=false` pada server publik.
- Gunakan HTTPS pada domain publik.
- Terapkan validasi server-side untuk seluruh input.
- Gunakan middleware untuk membatasi area peserta dan administrator.
- File bukti pendaftaran dan file karya privat harus dilayani melalui mekanisme otorisasi.
- Jangan menggunakan URL publik yang mudah ditebak untuk file privat.
- Validasi MIME/type, ekstensi, dan ukuran file di server.
- Jangan mengandalkan validasi JavaScript browser sebagai satu-satunya perlindungan.
- Berikan permission minimum yang diperlukan untuk `storage` dan `bootstrap/cache`.
- Jangan menghapus file versi karya lama jika kebijakan versioning mengharuskan riwayat tetap tersedia.
- Batasi hak akses database sesuai kebutuhan aplikasi.
- Gunakan kredensial database khusus aplikasi.
- Lakukan backup database dan file upload secara berkala.

---

## Deployment

Deployment FEST.TECH dibedakan menjadi dua lingkungan dengan tujuan berbeda.

### A. Railway — Sandbox/Demo Presentasi

Railway direncanakan sebagai lingkungan demo untuk presentasi dan pengujian aplikasi.

Tujuannya adalah menyediakan aplikasi yang dapat diperlihatkan tanpa menggunakan data dan kredensial produksi.

Prinsip pemisahan:

- Repository demo terpisah: `fest-tekt-railway-demo`.
- Database demo terpisah dari database lokal maupun produksi.
- File upload menggunakan persistent storage atau volume yang sesuai.
- Web application dan queue worker dijalankan sebagai proses/service yang diperlukan.
- Environment variables milik demo diatur secara terpisah.
- Gunakan akun administrator dummy khusus demo.
- Jangan menyalin data peserta nyata atau kredensial produksi ke lingkungan demo.
- Jangan menggunakan database produksi untuk kebutuhan presentasi.
- Pastikan file upload demo tidak bergantung pada storage sementara yang hilang ketika instance dibuat ulang.

### B. Biznet Gio — Target Produksi

Biznet Gio dipilih sebagai target VPS produksi yang akan dievaluasi dan dikonfigurasi ketika aplikasi siap dirilis.

Detail paket, kapasitas server, domain, dan konfigurasi final akan dicatat setelah keputusan pembelian dan setup benar-benar dilakukan.

Komponen produksi yang perlu disiapkan:

- VPS Linux.
- PHP dan ekstensi yang kompatibel dengan Laravel.
- Composer.
- MySQL dengan database dan user khusus aplikasi.
- Apache atau Nginx dengan document root mengarah ke direktori `public`.
- Node.js untuk proses build asset saat release jika diperlukan.
- Domain dan DNS.
- SSL/TLS.
- Persistent storage untuk upload.
- Queue worker yang dikelola Supervisor atau process manager setara.
- Backup database dan file upload.
- Monitoring resource, log, queue, dan ketersediaan website.

### Pemisahan Kredensial

| Konfigurasi | Railway Demo | Production |
|---|---|---|
| Database | Database demo | Database produksi |
| Akun administrator | Akun dummy khusus demo | Akun administrator resmi |
| `APP_ENV` | `production` | `production` |
| `APP_DEBUG` | `false` | `false` |
| `APP_KEY` | Key khusus demo | Key khusus produksi |
| `MAIL_FROM_ADDRESS` | Email resmi FEST.TECH | Email resmi FEST.TECH |
| Upload | Storage demo | Storage produksi |

Walaupun Railway digunakan untuk demo, aplikasi tetap harus menggunakan konfigurasi aman karena dapat diakses melalui internet.

Alamat email pengirim yang direncanakan:

`unusiafestivalteknologi@gmail.com`

Kredensial administrator dan SMTP harus berbeda dan tidak boleh disimpan dalam repository.

### Checklist Sebelum Go-Live

- [ ] Domain mengarah ke server yang benar.
- [ ] SSL aktif dan redirect HTTPS berjalan.
- [ ] `APP_ENV=production`.
- [ ] `APP_DEBUG=false`.
- [ ] `APP_KEY` tersedia dan stabil.
- [ ] Kredensial database produksi terpisah.
- [ ] Migration dijalankan dengan prosedur release yang aman.
- [ ] Folder `storage` dan `bootstrap/cache` memiliki permission tepat.
- [ ] `storage:link` tersedia jika memang dibutuhkan untuk file publik.
- [ ] File privat tetap dilindungi authorization.
- [ ] Queue worker aktif dan terpantau.
- [ ] SMTP diuji dari server.
- [ ] Backup database dan upload tersedia.
- [ ] Proses restore backup telah diuji.
- [ ] Halaman error dan log tidak membocorkan informasi sensitif.
- [ ] Uji alur utama dengan akun uji sebelum dibuka ke publik.

**Jangan menjalankan `migrate:fresh` pada database produksi.**

---

## Operasional, Backup, dan Pemulihan

### 1. Backup Database

Backup harus mencakup database MySQL yang menyimpan:

- Akun.
- Kompetisi.
- Pendaftaran.
- Konfigurasi form.
- Jawaban peserta.
- Versi karya.
- Konten dan informasi situs.
- Data operasional lainnya.

Contoh membuat dump database:

```bash
mysqldump --single-transaction -u DB_USER -p DB_NAME > database-backup.sql
```

Ganti `DB_USER` dan `DB_NAME` dengan konfigurasi database yang benar.

### 2. Backup File Storage

File storage harus dicadangkan secara terpisah, termasuk:

- Bukti pendaftaran.
- File karya peserta.
- Aset Twibbon.
- Thumbnail dan gambar.
- File upload lain yang digunakan aplikasi.

Simpan backup pada lokasi yang tidak berada di disk atau volume yang sama dengan satu-satunya salinan data produksi.

### 3. Restore Database

Pastikan target database benar dan backup yang dipilih valid sebelum melakukan restore.

```bash
mysql -u DB_USER -p DB_NAME < database-backup.sql
```

Pulihkan juga file storage dari backup yang berasal dari periode konsisten.

Uji restore secara berkala di lingkungan terpisah.

### 4. Monitoring Rutin

Periksa secara berkala:

- Kapasitas disk dan inode.
- Penggunaan RAM dan CPU.
- Ketersediaan website dan database.
- Ukuran log Laravel.
- Queue yang menumpuk.
- Job yang gagal.
- Status Supervisor atau worker.
- Masa berlaku SSL.
- Keberhasilan backup.
- Hasil pengujian restore.
- Pertumbuhan direktori upload.

Jangan menghapus upload atau backup secara manual hanya untuk mengosongkan disk sebelum memastikan kebijakan retensi dan kepemilikan datanya.

---

## Troubleshooting

### 1. Aplikasi Tidak Dapat Terhubung ke MySQL

Periksa status MySQL:

```bash
sudo systemctl status mysql
```

Periksa status migration:

```bash
php artisan migrate:status
```

Bersihkan cache aplikasi:

```bash
php artisan optimize:clear
```

Periksa:

- `DB_HOST`.
- `DB_PORT`.
- `DB_DATABASE`.
- `DB_USERNAME`.
- `DB_PASSWORD`.
- Status service MySQL.
- Hak akses user database.

### 2. Perubahan `.env` Tidak Terbaca

Jalankan:

```bash
php artisan optimize:clear
```

Pastikan file `.env` yang diedit adalah file pada root aplikasi yang sedang dijalankan.

### 3. Gambar atau File Tidak Tampil

Jalankan:

```bash
php artisan storage:link
```

Periksa:

- Disk storage.
- Lokasi file.
- URL file.
- Permission.
- Apakah file memang ditujukan untuk akses publik.

File privat tidak boleh dipindahkan menjadi publik hanya untuk mengatasi masalah akses.

### 4. Email Tidak Terkirim

Periksa failed jobs:

```bash
php artisan queue:failed
```

Periksa antrean:

```bash
php artisan queue:monitor database
```

Periksa Supervisor:

```bash
sudo supervisorctl status
```

Periksa konfigurasi SMTP, kredensial, koneksi jaringan, log Laravel, status worker, dan failed jobs.

Setelah penyebab kegagalan diperbaiki, retry job yang memang aman untuk diulang.

### 5. Permission Error

Periksa ownership dan permission:

- `storage`.
- `bootstrap/cache`.

Terapkan permission minimum yang dibutuhkan oleh user web dan queue worker.

Hindari penggunaan:

```bash
chmod -R 777
```

### 6. Asset Frontend Tidak Terbarui

Jalankan:

```bash
npm install
npm run build
php artisan optimize:clear
```

Pastikan hasil build berada di lokasi yang dibaca oleh aplikasi.

---

## Alur Kerja Git

Repository utama:

| Informasi | Nilai |
|---|---|
| Repository | `Raden-Salaf/Fest_Tech` |
| Branch utama | `main` |

### Sebelum Mulai Bekerja

Periksa status repository:

```bash
git status --short --branch
```

Ambil perubahan terbaru:

```bash
git pull origin main
```

Pastikan perubahan lokal yang belum diamankan tidak tertimpa.

### Sebelum Commit

Periksa perubahan:

```bash
git status --short
git diff
```

Periksa juga file baru yang belum dilacak:

```bash
git ls-files --others --exclude-standard
```

Pastikan tidak ada:

- `.env`.
- Password atau token.
- Dump database.
- Upload peserta.
- File log.
- File sementara.
- File pribadi lainnya.

### Staging dan Commit

Tambahkan file yang memang sudah diperiksa secara eksplisit:

```bash
git add README.md .env.example
```

Untuk perubahan lain, tambahkan file yang memang diperlukan setelah diperiksa.

Lihat apa yang akan masuk ke commit:

```bash
git diff --cached
```

Buat commit:

```bash
git commit -m "Update project documentation"
```

Push ke repository utama:

```bash
git push origin main
```

### Panduan Git

- Jangan commit `.env`, file rahasia, dump database, atau upload peserta.
- Periksa `git diff` sebelum commit.
- Periksa file baru yang belum dilacak.
- Jangan menggunakan `git add .` tanpa memeriksa seluruh perubahan.
- Jangan menimpa perubahan lokal yang belum diamankan.
- Pisahkan repository demo Railway dari repository utama.
- Gunakan commit message yang menjelaskan tujuan perubahan.
- Pastikan migration dan perubahan konfigurasi ikut terdokumentasi.

---

## Dokumentasi Resmi

Gunakan dokumentasi resmi berikut sebagai referensi pengembangan dan pemeliharaan aplikasi.

### Laravel

- [Laravel 13 Documentation](https://laravel.com/docs/13.x)
- [Laravel Installation](https://laravel.com/docs/13.x/installation)
- [Laravel Configuration](https://laravel.com/docs/13.x/configuration)
- [Laravel Database](https://laravel.com/docs/13.x/database)
- [Laravel Migrations](https://laravel.com/docs/13.x/migrations)
- [Laravel Seeding](https://laravel.com/docs/13.x/seeding)
- [Laravel Eloquent](https://laravel.com/docs/13.x/eloquent)
- [Laravel Mail](https://laravel.com/docs/13.x/mail)
- [Laravel Queues](https://laravel.com/docs/13.x/queues)
- [Laravel Filesystem](https://laravel.com/docs/13.x/filesystem)
- [Laravel Deployment](https://laravel.com/docs/13.x/deployment)

### Teknologi Pendukung

- [PHP Documentation](https://www.php.net/docs.php)
- [Composer Documentation](https://getcomposer.org/doc/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Node.js Documentation](https://nodejs.org/docs/)
- [Vite Documentation](https://vite.dev/guide/)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Maatwebsite Laravel Excel Documentation](https://docs.laravel-excel.com/)
- [Supervisor Documentation](http://supervisord.org/)

---

## Kontributor dan Identitas

**FEST.TECH — Festival Teknologi UNUSIA**

Universitas Nahdlatul Ulama Indonesia

Kontak: **unusiafestivalteknologi@gmail.com**

Website ini dikembangkan untuk mendukung penyelenggaraan festival teknologi dan kompetisi bagi generasi muda.

**Made by Abiyasa Fadli Akbar**

---

_Last updated: 11 December 2026._
