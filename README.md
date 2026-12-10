# Website Lab Information Retrieval — Institut Teknologi PLN

Landing page Laboratorium Information Retrieval (Lab IR) ITPLN. Isinya:

- **Home**: visi misi, program, mata kuliah, dan tools praktikum.
- **Belajar**: modul Web Scraping, Web Crawling, dan API berisi video, quiz 3 soal, serta editor Python yang
  berjalan di browser (Pyodide).
- **Struktur**: kepengurusan lab.
- **Pencapaian**: daftar Work (karya) dan Creator, dengan halaman detail tiap Work.
- **Dashboard admin** di `/admin` untuk mengelola Creator dan Work.

Dibangun dengan Laravel 12 (Blade), Tailwind CSS 4, dan Alpine.js. Panduan hosting gratis ada di [docs/DEPLOY-INFINITYFREE.md](docs/DEPLOY-INFINITYFREE.md). Spesifikasi lengkap ada di
[docs/PRD.md](docs/PRD.md), dan konten yang belum final dicatat di [docs/TODO-KONTEN.md](docs/TODO-KONTEN.md).

## Kebutuhan

| Perangkat | Versi |
| --- | --- |
| PHP | 8.2 atau lebih baru (dikembangkan dengan 8.4), ekstensi `gd` (dengan WebP), `fileinfo`, `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl` |
| Composer | 2.x |
| Node.js | 20 atau lebih baru (hanya untuk build aset; server produksi tidak butuh Node kalau `public/build` diunggah) |
| Database | SQLite untuk lokal, MySQL 8 / MariaDB 10.6+ untuk produksi |

## Instalasi lokal (Windows)

Cara termudah memasang PHP, Composer, dan Node di Windows adalah [Laravel Herd](https://herd.laravel.com/windows).

```bash
git clone <url-repo> ir_web
cd ir_web
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`, lalu:

```bash
php artisan storage:link        # sekali saja: membuat public/storage untuk foto upload
php artisan migrate --seed      # membuat database/database.sqlite, akun admin, dan data contoh
```

Jalankan dua terminal:

```bash
php artisan serve --no-reload   # http://127.0.0.1:8000
npm run dev                     # Vite + hot reload
```

Catatan khusus Windows:

- **Selalu pakai `--no-reload`.** Tanpa opsi itu `php artisan serve` gagal dengan pesan
  "Failed to listen on 127.0.0.1:8000 (reason: ?)", karena Laravel membuang variabel lingkungan `SystemRoot`.
  Setelah mengubah `.env`, matikan lalu jalankan ulang server secara manual.
- **`PHP_CLI_SERVER_WORKERS=1`** harus ada di `.env` (sudah ada di `.env.example`). Nilai lebih dari 1
  membutuhkan `fork()` yang tidak tersedia di Windows.
- `composer run dev` tidak bisa dipakai karena menjalankan `pail`, yang membutuhkan ekstensi `pcntl`.
- `APP_URL` harus sama dengan alamat server (`http://127.0.0.1:8000`) supaya URL foto upload benar.
- Kalau muncul "An Application Control policy has blocked this file" untuk DLL PHP, matikan
  **Smart App Control** (Windows Security → App & browser control).

Menjalankan tes (memakai SQLite di memori, database lokal tidak tersentuh):

```bash
php artisan test
```

## Akun admin

Admin tidak bisa mendaftar sendiri dan halaman login tidak ditautkan dari mana pun. Akun dibuat oleh
`AdminSeeder` dari `.env`. Email dan password akun admin produksi diserahkan langsung oleh pengelola
lab dan tidak ditulis di repo.

```dotenv
ADMIN_EMAIL=email-admin
ADMIN_PASSWORD=password-yang-kuat
```

```bash
php artisan db:seed --class=AdminSeeder
```

Perintah ini membuat akun baru, atau memperbarui password kalau email sudah ada. Jadi cara yang sama dipakai
untuk mengganti password admin. Setelah itu buka `/admin/login`. Di produksi, hapus lagi `ADMIN_PASSWORD`
dari `.env` setelah akun dibuat.

## Mengganti konten

Konten statis disimpan di file config, bukan di database. Ubah file-nya, simpan, lalu muat ulang halaman.
Di produksi jalankan `php artisan config:cache` setelah mengubah config.

| Halaman / bagian | File | Isi |
| --- | --- | --- |
| Home | `config/home.php` | Hero, visi & misi, program (termasuk path foto), mata kuliah, tools |
| Belajar | `config/belajar.php` | Judul halaman, dan per topik: video, quiz, contoh kode |
| Struktur | `config/struktur.php` | Periode, kepala lab, pengurus, foto tim |
| Umum | `config/lab.php` | Nama lab, alamat & peta, email kontak, media sosial |
| Nilai rahasia / per server | `.env` | `EXTERNAL_LOGIN_URL`, `CONTACT_MAIL_TO`, `MAIL_*`, `ADMIN_*` |

Gambar statis ada di `public/images/` (`home/`, `struktur/`, `belajar/`). Untuk mengganti gambar, timpa file
dengan nama yang sama, atau ubah path-nya di config. Pakai WebP bila bisa.

Data **Pencapaian** (Creator dan Work) dikelola lewat dashboard `/admin`, bukan lewat config. Foto yang diupload
otomatis diperkecil (sisi terpanjang 1200 px) dan disimpan sebagai WebP. Template latar foto bisa diunduh dari
form tambah Creator/Work.

## Menambah video Belajar

Di `config/belajar.php`, setiap topik punya blok `video`:

```php
'video' => [
    'title' => 'Dasar-Dasar Web Scraping dengan Python',
    'description' => 'Mengenal struktur HTML, ...',
    'thumbnail' => 'images/belajar/thumbnail-web-scraping.webp', // 692×510, boleh null
    'mp4' => null,
    'youtube' => null,
],
```

Isi **salah satu**:

- **File MP4 sendiri**: simpan di `public/videos/`, misalnya `public/videos/web-scraping.mp4`, lalu isi
  `'mp4' => 'videos/web-scraping.mp4'`. Thumbnail dipakai sebagai poster. Kompres videonya (H.264, 720p sudah
  cukup), karena file ini diunduh langsung dari server lab.
  - Pakai codec **H.264 + AAC** (bukan HEVC/H.265, yang tidak bisa diputar di Firefox).
  - Pastikan **faststart** (indeks `moov` di awal file), supaya video bisa mulai diputar sebelum terunduh penuh.
    Dengan ffmpeg: `ffmpeg -i asli.mp4 -c copy -movflags +faststart public/videos/nama.mp4`.
  - Server lokal `php artisan serve` tidak mendukung permintaan Range, jadi video bisa diputar tetapi **tidak bisa
    digeser (seek)** saat pengembangan. Di Apache/Nginx produksi seek berjalan normal.
- **YouTube**: isi hanya ID videonya, misalnya `'youtube' => 'dQw4w9WgXcQ'` untuk
  `https://www.youtube.com/watch?v=dQw4w9WgXcQ`. Pemutar (youtube-nocookie) baru dimuat setelah pengunjung
  menekan tombol play.

Kalau keduanya `null`, halaman menampilkan "Video segera hadir".

## Email (form Contact Us)

Pesan dari form Contact Us dikirim ke `CONTACT_MAIL_TO` (`labir@itpln.ac.id`), dengan Reply-To berisi
alamat pengunjung. Secara lokal `MAIL_MAILER=log`, jadi pesan hanya ditulis ke `storage/logs/laravel.log`.

Email itpln.ac.id memakai Microsoft 365, jadi SMTP produksi diisi seperti ini:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.office365.com
MAIL_PORT=587
MAIL_USERNAME=akun-pengirim@itpln.ac.id
MAIL_PASSWORD=password-atau-app-password
MAIL_FROM_ADDRESS="akun-pengirim@itpln.ac.id"
```

- Akun pengirim boleh `labir@itpln.ac.id` sendiri atau akun khusus (mis. `noreply-lab-ir@...`).
- Admin IT kampus harus mengaktifkan **Authenticated SMTP** untuk akun itu (di Microsoft 365 sering nonaktif
  secara default). Kalau akunnya memakai MFA, buat **app password**.
- `MAIL_FROM_ADDRESS` harus sama dengan `MAIL_USERNAME`, kecuali akun punya izin "Send As".

Setelah mengisi `.env` (dan `php artisan config:cache` di produksi), uji dengan:

```bash
php artisan lab:test-mail                    # kirim ke CONTACT_MAIL_TO
php artisan lab:test-mail alamat@contoh.id   # atau ke alamat lain
```

## Build & deploy produksi

1. Siapkan `.env` di server dari [.env.production.example](.env.production.example): `APP_ENV=production`,
   `APP_DEBUG=false`, `APP_URL` sesuai domain, database MySQL, SMTP, dan `SESSION_SECURE_COOKIE=true`
   (hanya kalau situs memakai HTTPS).
2. Jalankan:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build            # atau build di komputer lokal lalu unggah folder public/build
php artisan key:generate           # hanya saat pemasangan pertama (APP_KEY masih kosong)
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force   # pemasangan pertama; tambahkan DemoSeeder hanya kalau butuh data contoh
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Setiap kali memperbarui kode di server: `git pull`, `composer install --no-dev --optimize-autoloader`,
`npm run build` (atau unggah `public/build`), `php artisan migrate --force`, lalu `php artisan optimize`
(menjalankan ulang config/route/view cache sekaligus).

Folder `storage/` dan `bootstrap/cache/` harus bisa ditulis oleh web server.

Pasang website di **subdomain atau virtual host sendiri** yang document root-nya folder `public/`. Jangan di
sub-folder (mis. `server/ir_web/`): hasil build Vite memakai path `/build/...`, sehingga gambar latar di CSS dan
worker Python di halaman Belajar tidak termuat. Kalau satu server dipakai beberapa project Laravel, beri tiap
project `SESSION_COOKIE` sendiri (contoh `.env` memakai `labir_session`).

### Pindah data dari SQLite ke MySQL

Data Creator dan Work yang sudah diisi di laptop (SQLite) bisa dibawa ke MySQL di server tanpa mengetik ulang.
ID tetap sama, jadi URL detail Work dan foto tetap cocok. Akun admin tidak ikut disalin; buat dengan
`AdminSeeder` seperti di atas.

1. Salin file dari laptop ke server:
   - `database/database.sqlite` → mis. `storage/import/database.sqlite` di server
   - isi `storage/app/public/` (folder `creators/` dan `works/`) → `storage/app/public/` di server
2. Pastikan `.env` server sudah memakai MySQL, lalu jalankan:

```bash
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan lab:import-sqlite storage/import/database.sqlite
php artisan storage:link
```

Perintah impor menampilkan jumlah baris yang disalin dan memperingatkan kalau ada foto yang belum disalin. Kalau
database tujuan sudah berisi Creator/Work, perintahnya berhenti; tambahkan `--force` untuk mengganti isinya.
Setelah berhasil, hapus `storage/import/database.sqlite` dari server.

### Catatan shared hosting (cPanel dan sejenisnya)

Document root **harus** mengarah ke folder `public/`, bukan ke root project. Kalau panel hosting mengizinkan,
ubah document root domain ke `.../ir_web/public`. Kalau tidak bisa:

1. Unggah seluruh project ke folder di luar `public_html`, misalnya `~/ir_web`.
2. Salin **isi** `ir_web/public/` ke `public_html/`.
3. Edit `public_html/index.php`: ganti setiap `__DIR__.'/../` menjadi `__DIR__.'/../ir_web/` (ada tiga:
   `storage/framework/maintenance.php`, `vendor/autoload.php`, `bootstrap/app.php`). Lalu tambahkan satu baris
   supaya Laravel tahu folder publiknya sekarang `public_html`:

   ```php
   $app = require_once __DIR__.'/../ir_web/bootstrap/app.php';
   $app->usePublicPath(__DIR__);   // tambahkan baris ini
   $app->handleRequest(Request::capture());
   ```

4. Buat link foto upload di `public_html` lewat Terminal cPanel (bukan `php artisan storage:link`, yang membuat
   link di `ir_web/public`): `ln -s ~/ir_web/storage/app/public ~/public_html/storage`.
5. Build aset (`npm run build`) di komputer lokal, lalu unggah `public/build` ke `public_html/build`, karena
   shared hosting biasanya tidak menyediakan Node.
6. `robots.txt` dan `sitemap.xml` dibuat oleh Laravel, jadi jangan menaruh file `robots.txt` statis di
   `public_html`.

Jangan pernah membuat root project bisa diakses dari web: file `.env` berisi password database dan SMTP.

## Keamanan

- Semua form memakai CSRF dan validasi server; upload hanya jpg/png/webp maks. 2 MB.
- Login admin dibatasi 5 percobaan per menit, form kontak 3 kiriman per menit per IP.
- Middleware `SecurityHeaders` mengirim `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`,
  `Permissions-Policy`, CSP minimal, dan HSTS (hanya lewat HTTPS). CSP sengaja tidak membatasi sumber script,
  karena Pyodide (jsDelivr + WebAssembly), Google Maps, YouTube, dan Google Fonts perlu dimuat dari luar.
- `robots.txt` melarang `/admin`, dan semua halaman admin memakai `noindex`.

## Kredit

Website ini dikembangkan oleh **Muh Bintang Putra Erfin**, Software 2 Laboratorium Information Retrieval,
Institut Teknologi PLN, periode 2025/2026.

- NIM: 202331125
- Email: [mhmmadbintang26@gmail.com](mailto:mhmmadbintang26@gmail.com)
- GitHub: [@Ervenx](https://github.com/Ervenx)
