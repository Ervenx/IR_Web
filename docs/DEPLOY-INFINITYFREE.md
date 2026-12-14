# Deploy ke InfinityFree (hosting gratis)

> **Tidak berlaku lagi (Desember 2026).** Website ini sudah naik ke Laravel 13 dan butuh PHP 8.4, sedangkan
> InfinityFree menyediakan PHP 8.3. Deploy yang dipakai adalah Docker di server lab, lihat README bagian
> "Deploy dengan Docker (Coolify)". Panduan di bawah hanya disimpan sebagai arsip.

Panduan memasang website Lab IR di [InfinityFree](https://www.infinityfree.com): gratis, PHP 8.3, tanpa SSH.
Karena tidak ada SSH, semua langkah `composer` dan `npm` dikerjakan di komputer sendiri, lalu hasilnya
diunggah lewat FTP.

## Batasan InfinityFree yang memengaruhi project ini

| Batasan | Cara project ini menanganinya |
| --- | --- |
| Document root selalu `htdocs` | Seluruh project diunggah ke `htdocs`; `.htaccess` di `htdocs` meneruskan semua permintaan ke `public/`, sehingga `.env`, database, dan kode tidak bisa dibuka dari browser |
| Tidak ada SSH (`php artisan` tidak bisa dijalankan) | `vendor/` dan `public/build` disiapkan di komputer sendiri; database dibawa sebagai file SQLite yang sudah berisi tabel dan data |
| Symlink tidak didukung (`storage:link`) | `.htaccess` memetakan `/storage/...` ke `storage/app/public/...` |
| File maksimal 10 MB | Semua video < 10 MB (Data Ingestion dikompres ke 720p) |
| PHP 8.3 | `composer.json` memakai `config.platform.php = 8.3.0`, jadi `composer.lock` hanya berisi paket yang cocok dengan PHP 8.3 |
| Tidak ada cron/queue | Tidak dipakai project ini (`QUEUE_CONNECTION=sync`) |

## 1. Siapkan paket unggah (di komputer sendiri)

Dari folder project, buat salinan bersih lalu isi `vendor/` dan aset:

```bash
mkdir ../ir_web-deploy-infinityfree/htdocs
git archive HEAD | tar -x -C ../ir_web-deploy-infinityfree/htdocs
cd ../ir_web-deploy-infinityfree/htdocs
composer install --no-dev --prefer-dist        # jangan pakai --optimize-autoloader (file > 1 MB ditolak)
cd -
npm run build && cp -r public/build ../ir_web-deploy-infinityfree/htdocs/public/build && rm -rf public/build
cp database/database.sqlite ../ir_web-deploy-infinityfree/htdocs/database/
cp -r storage/app/public/. ../ir_web-deploy-infinityfree/htdocs/storage/app/public/
```

Hapus yang tidak dipakai di server (hemat jumlah file): `tests`, `docs`, `node_modules`, `package*.json`,
`vite.config.js`, `phpunit.xml`, `resources/css`, `resources/js`, `resources/images`.

Lalu buat dua file di `htdocs`:

**`.htaccess`**

```apache
Options -Indexes
RewriteEngine On
RewriteRule ^storage/(.*)$ /storage/app/public/$1 [END]
RewriteRule (.*) /public/$1 [L]
```

**`.env`** (dasar dari `.env.production.example`, dengan penyesuaian InfinityFree):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...            # php -r "echo 'base64:'.base64_encode(random_bytes(32));"
APP_URL=http://NAMA.infinityfreeapp.com   # ganti ke https:// setelah SSL aktif
DB_CONNECTION=sqlite
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=false   # true setelah SSL aktif
CACHE_STORE=file
QUEUE_CONNECTION=sync
LOG_CHANNEL=single
LOG_LEVEL=warning
MAIL_MAILER=log               # email Contact Us belum diatur
```

Password admin di `database.sqlite` sebaiknya diganti sebelum diunggah. Jangan memakai password
pengembangan lokal.

## 2. Buat akun hosting

1. Daftar di https://www.infinityfree.com (cukup email).
2. **Create Account** → pilih subdomain gratis, misalnya `labir-itpln.infinityfreeapp.com` → tunggu sampai
   statusnya *Active* (bisa beberapa menit).
3. Di halaman akun, buka **Settings / PHP version** dan pilih **PHP 8.3** (atau lebih baru).
4. Catat **FTP Details**: host (`ftpupload.net`), username (`if0_...`), dan password akun hosting.

## 3. Isi APP_URL

Buka `htdocs/.env` di paket, ganti `APP_URL` dengan alamat dari langkah 2, diawali `http://` dulu.
Alamatnya harus sama persis, karena dipakai untuk URL foto, canonical, dan sitemap.

## 4. Unggah lewat FileZilla

1. Pasang FileZilla Client (https://filezilla-project.org), lalu sambungkan dengan data FTP tadi (port 21).
2. **Transfer → Transfer type → Binary**. Wajib: mode ASCII merusak file SQLite dan video.
3. **Server → Force showing hidden files**, supaya `.env` dan `.htaccess` ikut terlihat dan terunggah.
4. Di sisi server buka folder `htdocs`, hapus file bawaan (mis. `index2.html`).
5. Di sisi lokal buka folder `htdocs` milik paket, pilih **semua isinya** (termasuk `.env` dan `.htaccess`),
   lalu seret ke `htdocs` server.
6. Tunggu sampai selesai (±6.400 file, bisa 30–60 menit). Kalau ada **Failed transfers**, klik kanan →
   *Reset and requeue all*, lalu proses lagi sampai kosong.

## 5. Coba website

Buka `http://NAMA.infinityfreeapp.com`. Kunjungan pertama bisa menampilkan halaman pemeriksaan singkat dari
InfinityFree; itu normal. Cek:

- Home, Belajar (putar video, tekan Run), Struktur, Pencapaian, detail Work.
- `/admin/login` → masuk dengan akun admin → coba tambah lalu hapus satu Creator (menguji upload foto).
- `/.env` dan `/database/database.sqlite` harus **404** (bukti file rahasia terlindung).

## 6. Aktifkan HTTPS

1. Di panel InfinityFree buka **Free SSL Certificates** → buat sertifikat untuk domain tadi, ikuti
   langkah verifikasinya, lalu pasang (*Install*) sertifikatnya.
2. Setelah `https://NAMA.infinityfreeapp.com` bisa dibuka, edit `.env` di server (lewat FileZilla atau File
   Manager): `APP_URL=https://...` dan `SESSION_SECURE_COOKIE=true`.

## Memperbarui website nanti

Unggah ulang hanya file yang berubah, misalnya `resources/views/...`, `config/...`, atau `public/build`
(setelah `npm run build`). Jangan menimpa `database/database.sqlite` dan `storage/app/public`, karena isinya
berubah lewat dashboard admin di server. Kalau tampilan tidak berubah, kosongkan isi
`storage/framework/views/` di server (biarkan foldernya).

## Kalau ada masalah

| Gejala | Penyebab umum |
| --- | --- |
| Error 500 | Lihat `storage/logs/laravel.log` lewat File Manager. Sering karena `.env` tidak ikut terunggah, atau versi PHP belum 8.3 |
| Halaman tanpa gaya (CSS hilang) | `public/build` belum terunggah, atau `APP_URL` memakai `https://` padahal SSL belum aktif |
| Foto tidak muncul | `APP_URL` tidak sama dengan alamat website, atau `storage/app/public` belum terunggah |
| Login admin kembali ke halaman login (419) | `SESSION_SECURE_COOKIE=true` padahal website dibuka lewat `http://` |
| File besar hilang setelah diunggah | Ukurannya di atas 10 MB |
