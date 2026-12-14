# CLAUDE.md — Website Lab Information Retrieval (IT PLN)

Acuan utama: [docs/PRD.md](docs/PRD.md). Baca bagian yang relevan sebelum mengerjakan tahap apa pun. Kalau PRD tidak jelas atau bertentangan dengan desain, **tanyakan ke user, jangan menebak**. Kerjakan hanya tahap yang diminta (lihat "Rencana pengerjaan" di PRD).

## Status

- Tahap 1 (Setup) selesai.
- Tahap 2 (Layout & komponen bersama) selesai.
- Tahap 3 (Database) selesai. Deskripsi lengkap hanya ada di desain untuk Data Warehouse (129-162) dan LKTI Plan Protection (129-315); Blockchain dan SRC memakai teks kartu. Foto contoh disusun dari aset Figma (latar template + orang/mockup, tanpa teks tahun).

- Tahap 4 (Admin) selesai: login, dashboard Creator & Work (CRUD, upload foto, template).
- Tahap 5 (Pencapaian) selesai: `/pencapaian` (sort work/creator, filter `?creator={slug}`), detail `/pencapaian/{slug}`.
- Tahap 9 (Perapian) selesai: SEO/OG, favicon, robots/sitemap, halaman error, header keamanan, kontras AA, keyboard, upload WebP, README, `docs/TODO-KONTEN.md`. Semua tahap PRD selesai.
- Upgrade (Desember 2026): versi disamakan dengan portal Lab IR (github.com/RamaDinantiar/Information-Retrieval) supaya container di server lab seragam: PHP 8.4, Laravel 13.46 (Symfony 8.2, PHPUnit 12.5, Tinker 3), Node 22, Vite 8.3.8, laravel-vite-plugin 3.2.0, Tailwind 4.3.3. Config bawaan, `phpunit.xml`, `User`, migration cache/jobs, `.gitignore`, `.editorconfig`, `public/.htaccess` mengikuti skeleton Laravel 13; `axios`/`bootstrap.js` dihapus. Jangan pakai pin `config.platform.php` di composer.json (Symfony 8 butuh PHP >= 8.4.1).
- Docker: `Dockerfile` + `docker/` (nginx, php.ini, php-fpm, supervisord: php-fpm + nginx saja, `entrypoint.sh`), `.dockerignore`. Stage `base` sama persis dengan portal (`php:8.4-fpm-bookworm`, ekstensi `pdo_mysql redis gd zip intl bcmath pcntl opcache exif`). Coolify: Build Pack Dockerfile, port 80, volume `/var/www/html/storage/app`, health `/up`, env dari `.env.production.example` (`LOG_CHANNEL=stderr`, `TRUSTED_PROXIES`, `RUN_MIGRATIONS`). `public/storage` = link relatif dibuat di image. Docker tidak tersedia di laptop user, jadi image belum pernah di-build lokal.
- Proxy: `App\Support\TrustedProxies` (dipanggil di `AppServiceProvider`, config `app.trusted_proxies` / env `TRUSTED_PROXIES`, sama dengan portal). Tes `TrustedProxiesTest`.
- Deploy (Desember 2026): server lab bersama project teman (tombol Login), subdomain sendiri, PHP 8.4, **MySQL 8**. Data SQLite lokal dipindah dengan `php artisan lab:import-sqlite <file.sqlite>` (`app/Console/Commands/ImportSqlite.php`: salin creators, works, creator_work dengan ID sama; users tidak ikut; tanpa `--force` menolak tujuan yang sudah berisi). Akun admin produksi (email + password) diserahkan langsung ke admin, tidak ditulis di repo. Diuji di MariaDB 11.4 (Desember 2026): 7 migration, AdminSeeder, `lab:import-sqlite` (data identik dengan SQLite), seluruh tes, dan website + login admin dengan sesi di MySQL. Menjalankan tes di MySQL: set env `DB_CONNECTION=mysql` (+ host/port/database/user/password) sebelum `php artisan test`; `<env>` di phpunit.xml tidak menimpa variabel yang sudah ada. Paket InfinityFree (`docs/DEPLOY-INFINITYFREE.md`) tidak jadi dipakai.

## Halaman Home (tahap 6 selesai)

- Konten di `config/home.php` (hero, visi, misi, program, mata kuliah, tools); view `pages/home.blade.php` + partial `pages/home/{hero,visi-misi,program,mata-kuliah,tools}` dan `pages/home/partials/program-photo`. `@section('plain_background', '')` karena tiap section punya latar sendiri.
- Aset di `public/images/home/` (`hero-bg.webp`, `partners/`, `programs/`, `tools/` WebP; `courses/*.svg` ikon dari Figma). `config/*.php` ikut dipindai Tailwind (`@source`), jadi kelas warna di config aman.
- Program: tab desktop (`role=tab`, `aria-selected`, panah atas/bawah) + accordion mobile, state Alpine `active`/`photo`. Titik di bilah jendela foto = indikator foto kalau program punya >1 foto.
- Smooth scroll di `app.css` hanya saat `prefers-reduced-motion: no-preference`. Navbar tidak sticky, section memakai `scroll-mt-4`.

## Halaman Struktur (tahap 7 selesai)

- Konten di `config/struktur.php` (header, `periode` label kartu, panel `tim`, `kepala`, 9 `pengurus` urut baris desain). View `pages/struktur.blade.php`, kartu `x-struktur.card` (variant `kepala`/`pengurus`).
- Kartu memakai container query: posisi dalam % kartu, teks dalam `cqw`, jadi proporsi desain terjaga di semua lebar. Hover/fokus (kartu `tabindex=0`): bingkai foto naik keluar dari map. Jangan beri `overflow-hidden` pada kartu (memotong pop-up dan membuat Chromium mengabaikan clip-path pada backdrop blur). Foto di `public/images/struktur/<slug-nama>.webp` = sosok orang di kanvas persegi transparan seukuran bingkai; latar bingkai `bingkai-bg.webp`, garis panel `panel-tab.svg`.
- Grid pengurus 1 kolom < 640px, 2 kolom sm, 3 kolom lg.
- `new_members` (judul "Our New Member" + 8 `members`, kartu yang sama dengan pengurus, `position`/`tagline` "Member"; dulu "Staff", diganti atas revisi dosen) tampil di bawah pengurus: flex-wrap rata tengah, 1/2/3/4 kolom (sm/lg/xl). Foto dari grup ALE…DAVID di bawah frame Struktur, disusun dengan skrip yang sama seperti foto pengurus.
- Teks label jabatan putih di atas `accent-normal` sesuai Figma atas permintaan user (pengecualian AA, kontras 2,3:1).

## Halaman Belajar (tahap 8 selesai)

- Konten di `config/belajar.php`: header + `topics` (`web-scraping`, `web-crawling`, `api`, `data-ingestion`), masing-masing `label`, `icon`, `video` (`title`, `description`, `thumbnail`, `mp4`, `youtube`), `quiz` (tepat 3 soal × 3 pilihan, `answer` indeks, `explanation`), `code` (`filename`, `source`). `quiz`/`code` boleh `null` (Data Ingestion = video saja; video di tengah, tanpa Latihan Singkat & editor). Konten Web Crawling, API, Data Ingestion sudah disetujui user (Desember 2026).
- Video MP4 di `public/videos/` (`web-scraping`, `web-crawling`, `api` dengan voice over; `data-ingestion`). Ganti video cukup menimpa file dengan nama yang sama. Harus H.264 + AAC dan faststart (`moov` sebelum `mdat`; ada tesnya). `php artisan serve` tidak melayani Range, jadi seek video tidak jalan di lokal (normal di Apache/Nginx).
- `dashboard` (gambar "Sebaran Analisis Metode Pengolahan Data Sistem Energi (2020–2026)", Figma 712-357, + paragraf penjelasan) ditampilkan komponen `x-belajar.dashboard` di bawah editor (atau video) di setiap topik. Thumbnail topik dari Figma 711-337/338/344/350.
- Video: `mp4` (path di `public/`) → `<video>`; `youtube` (ID) → iframe youtube-nocookie dimuat setelah klik; keduanya null → placeholder "Video segera hadir". Komponen `x-belajar.video`, ikon tab `x-belajar.topic-icon`.
- Alpine `belajarPage` (`resources/js/belajar/page.js`): tab sinkron dengan hash (`replaceState`, panah/Home/End), quiz per topik, editor = `textarea` transparan di atas `pre` hasil `highlight.js` (kelas `.tok-*` di `app.css`). Tab di editor menyisipkan 4 spasi; Esc lalu Tab untuk keluar.
- Runner: `python-runner.js` (satu module worker bersama, batas 10 detik sejak event `started`; lewat batas → worker diganti + warmup) dan `python.worker.js` (Pyodide 314.0.7 dari jsDelivr + beautifulsoup4, `globals` baru tiap Run). Worker diimpor via `?worker&url` (`worker.format: 'es'` di `vite.config.js`); kalau URL worker beda origin (server Vite saat dev, CDN) dibungkus blob `import`, karena `new Worker` lintas origin ditolak browser.
- Per topik juga ada `quiz_intro` (ringkasan materi quiz, di bawah judul Latihan Singkat) dan `code.tagline` + `code.intro` (badge "Coba Langsung", judul, dan petunjuk di atas editor), atas revisi dosen.
- Kode contoh tidak boleh mengakses internet (tes melarang `requests`, `urllib`, `pyfetch`, `http.client`, `socket`); data ditulis sebagai string di kode.

## Halaman Pencapaian

- `PencapaianController@index/show`, view `pages/pencapaian/{index,show}`, komponen `x-pencapaian.{work-card,creator-card,sort-tabs,empty}`, pagination `partials/pagination` (`->links('partials.pagination')`, `withQueryString()`). 9 work / 12 creator per halaman (konstanta di controller).
- `sort` selain `creator` = work. `?creator={slug}` selalu tab Work + panel profil; slug salah → 404. Judul tab saat filter: `@section('full_title', 'Karya {nama} — Lab IR')` (layout mendukung `full_title`).
- Creator punya kolom `slug` (trait `Models\Concerns\HasUniqueSlug`, dipakai juga oleh Work). Route key Creator tetap `id` (admin); slug hanya untuk filter publik.
- Tombol Sort aktif & halaman aktif pagination: gradasi `-55.32deg accent → primary` dari Figma. Kartu hover/fokus: border `primary-normal` (kartu pertama di frame 122-370).
- Detail: banner = latar `templates/template-work.jpg` + foto work di tengah dengan tepi dipudarkan (`mask-image`), tahun kanan atas, badge kategori + kotak judul kiri bawah, foto creator (link ke filter) kanan bawah; deskripsi per paragraf `nl2br(e(...))`. Back kembali ke `url()->previous()` kalau berasal dari `/pencapaian`. Tetap memakai layout publik (navbar, Contact Us, footer).

## Area admin

- Rute di `routes/web.php` grup `admin.`: `admin.login` (guest), `admin.logout`, `admin.creators.*`, `admin.works.*` (resource tanpa show; Work di-bind `->scoped(['work' => 'id'])`, jadi URL admin pakai id walau route key publik = slug). Redirect tamu/pengguna diatur di `bootstrap/app.php`.
- Login: `Admin\LoginController` + `Admin\LoginRequest` (throttle 5/menit per email+IP, regenerate session). Selalu masuk ke `/admin/creators`.
- CRUD: `Admin\CreatorController`, `Admin\WorkController`, Form Request `Admin\CreatorRequest`/`WorkRequest`. Foto via trait `Admin\Concerns\ManagesPhotos` (disk public, nama hash; file lama dihapus saat diganti/dihapus). `WorkRequest::prepareForValidation` membuang dropdown creator kosong lalu merapatkan indeks; view form melakukan hal yang sama pada old input.
- Urutan dashboard: Creator = id asc (kartu baru di akhir, sesuai frame "After Tambah"); Work = `newestFirst()`. Flash `status` + `highlight` (id kartu yang baru dibuat/diubah diberi border accent dan di-scroll ke tengah).
- View: `layouts/admin.blade.php` (`@section('guest', '')` untuk halaman tanpa navbar), `admin/{auth,creators,works}`, komponen `x-admin.{navbar,page-header,card-menu,delete-dialog,photo-input,template-box}`, `x-icon` (ikon Feather, sama dengan Figma).
- Alpine: `resources/js/admin.js` (`creatorPicker`, `photoInput`), didaftarkan di `app.js`. Halaman index memakai `x-data="{ deleting: null }"`; kartu memakai `menuOpen`.
- Kelas form admin di `app.css` (`@layer components`): `admin-label`, `admin-input`, `admin-error`, `admin-btn-submit`, `admin-btn-outline`, `admin-btn-dark`.
- Template Background Foto: `public/templates/template-creator.jpg` (1:1) dan `template-work.jpg` (387:350), dari latar gradasi Figma dengan crop kartu.
- Pesan validasi & auth Bahasa Indonesia di `lang/id/` (`APP_LOCALE=id`). Warna merah Delete `#9C0C0C` dari desain (bukan token).

## Model & data

- `Creator` / `Work` (`app/Models`), relasi `belongsToMany` lewat `creator_work`. Trait `Concerns\HasPhoto` memberi `photo_url` (fallback `public/images/placeholder-photo.svg`).
- `Creator`: `status_label` ("Asisten Aktif IR 2023", publik), `short_status_label` ("Asisten Aktif IR 23", dashboard), scope `newestFirst()` (batch_year desc, lalu id asc = urutan ditambahkan, sesuai desain).
- Foto creator/work di desain = latar garis gradasi ("Template Background Foto") + objek; tahun "20/26" ditempel oleh halaman, bukan bagian foto. Deskripsi work bisa berisi paragraf (dipisah baris kosong), jadi tampilkan dengan `whitespace-pre-line` atau `nl2br(e(...))`.
- `Work`: slug otomatis dari title saat create/ubah judul (unik, akhiran -2, -3), `getRouteKeyName()` = `slug` (rute admin yang butuh id pakai `{work:id}`), `year_lines` (['20','26']), scope `newestFirst()` (year desc, created_at desc, id desc).
- Upload: path disimpan relatif di disk `public` (`creators/...`, `works/...`). `APP_URL` harus sama dengan alamat server (lokal `http://127.0.0.1:8000`) supaya URL foto benar.
- Seeder: `AdminSeeder` (updateOrCreate dari `config('lab.admin.*')`, gagal jelas kalau kosong) → `DemoSeeder` (5 creator, 4 work, idempoten; foto disalin dari `database/seeders/images/{creators,works}/<slug>.webp`). Mengganti foto contoh cukup menimpa file dengan nama yang sama.
- Tes memakai SQLite `:memory:` (`phpunit.xml`), jadi `database.sqlite` dev tidak terhapus. Sesi `serialization => json` (Laravel 13): jangan panggil `assertSessionHasErrors` lalu request lagi di tes yang sama (error bag hilang di request berikutnya, hanya terjadi di tes); periksa pesan di halaman. Factory: `Creator::factory()->active()/inactive()`, `Work::factory()->withCreators(n)`.

## Layout publik

- `resources/views/layouts/app.blade.php`, dipakai dengan `@extends('layouts.app')` lalu `@section('title')`, `@section('description')`, `@section('content')`. `@section('plain_background', '')` mematikan latar grid.
- Urutan: `<x-navbar>` → `<main>` (latar `bg-lab-grid`, `pb-20` di desktop) → `<x-contact-section>` (`#kontak`) → `<x-footer>`.
- Komponen: `navbar` (menu aktif via `request()->routeIs()`, hamburger < `xl`), `section-badge`, `contact-section`, `footer`.
- Breakpoint desktop penuh = `xl` (1280). Di bawahnya layout mobile/tablet. Container: `mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0`.
- Spacing antar section di desktop: 160px (contoh: `main` pb 80 + contact pt 80).
- Gambar statis di `resources/images`, dipanggil `Vite::asset('resources/images/...')` (di-glob di `app.js` dengan `eager: true, query: '?url'`: di Vite 8 glob biasa dibuang sehingga gambar tidak masuk manifest; `ViteManifestTest` memeriksa ini setelah `npm run build`).
- Warna error form: `red-700`/`red-50` bawaan Tailwind (design system belum punya warna error).
- Gradasi footer: Figma `#3E94AF → #1D5069`, awalnya digelapkan ke `primary-normal-hover` supaya teks putih lolos AA.
- `<head>` bersama: `partials/head-common` (meta dasar, favicon, font). Layout publik juga menulis canonical + Open Graph; section opsional `canonical`, `og_image`, `og_type`, `robots` (kalau `robots` diisi, canonical tidak ditulis).
- Halaman error: `errors/404` memakai layout publik (`Route::fallback` di akhir `routes/web.php` supaya sesi/CSRF aktif), `errors/{419,429,500,503}` memakai `errors/minimal-lab` (CSS inline, tanpa Vite/DB).
- `robots.txt` & `sitemap.xml` dari `SeoController` (jangan buat `public/robots.txt`). Favicon/manifest/OG default di `public/` (dibuat dari logo Figma 77-38).
- Header keamanan: middleware global `SecurityHeaders` (CSP minimal, jangan tambah `script-src`: mematahkan Pyodide/Maps/YouTube/Fonts).

## Form kontak

- `POST /kontak` (`kontak.store`) → `ContactController@store`, validasi `ContactRequest`, kirim `App\Mail\ContactMessage` (markdown `mail/contact-message`) ke `config('lab.contact.mail_to')` dengan Reply-To pengirim.
- Rate limiter `contact` (3/menit per IP) di `AppServiceProvider`; saat kena batas kembali ke `#kontak` dengan error `contact`, bukan halaman 429.
- Semua redirect kembali ke `url()->previous().'#kontak'`. Lokal: `MAIL_MAILER=log` (cek `storage/logs/laravel.log`).
- Tes: `tests/Feature/ContactFormTest.php`, `PublicLayoutTest.php`. `Tests\TestCase` memanggil `withoutVite()`.

## Stack

- Laravel 13 (PHP 8.4 via Laravel Herd; versi sama dengan portal Lab IR), Vite 8 (Rolldown), Node 22, monolit, Blade + Blade components, tanpa frontend framework.
- Tailwind CSS 4 via `@tailwindcss/vite` (tanpa `tailwind.config.js`; token ada di blok `@theme` di `resources/css/app.css`).
- Alpine.js (di-start di `resources/js/app.js`). Gunakan `x-cloak` untuk elemen yang disembunyikan sebelum Alpine siap.
- Database: SQLite lokal (`database/database.sqlite`), MySQL di produksi.
- Auth admin: `Auth::attempt` bawaan, hanya `/admin/login`, tanpa registrasi/reset password.
- Gambar: disk `public` (`php artisan storage:link`). Code runner: Pyodide di browser (dimuat saat Run pertama di Belajar). Kontak: Laravel Mail. Peta: iframe Google Maps.

## Istilah

- **Work = "Product" di desain Figma.** Di kode selalu pakai `Work`/`works` (model, tabel, rute), tetapi teks UI dashboard mengikuti desain ("Tambah Product", "Total Product: N", "Judul Product"). Tombol simpan form work: "Add New Product" (Figma salah tulis "Add New Creator").
- **Creator** = asisten/anggota yang membuat work.
- Palet Figma "White" = token `neutral` di kode.
- "Tersier" dipertahankan sebagai nama palet (`tersier`), bukan `tertiary`.

## Design system (resources/css/app.css)

- Warna: `{primary|secondary|accent|tersier|neutral}-{light|light-hover|light-active|normal|normal-hover|normal-active|dark|dark-hover|dark-active|darker}`, contoh `bg-primary-normal hover:bg-primary-normal-hover active:bg-primary-normal-active`, `text-secondary-normal` untuk judul, `bg-primary-light` untuk latar lembut. Nilai sudah dicocokkan dengan Figma node 42-5.
- Font: `font-heading` (Space Grotesk: judul, UI, tombol, nav), `font-body` (JetBrains Mono: paragraf, caption; default `html`). Weight 400/500/700 dimuat dari Google Fonts.
- Ukuran teks (desktop, line-height 1.2): `text-headline` 61, `text-judul` 49, `text-judul-card` 39, `text-button` 25, `text-nav` 20, `text-body` 31, `text-caption` 16. Di mobile pakai ukuran Tailwind biasa lalu `md:text-*` (misalnya headline ~36px, body ~16px).
- Spacing, radius, shadow, breakpoint belum didefinisikan di Figma: ambil dari frame halaman, fallback skala Tailwind.
- Jangan membentuk nama kelas Tailwind secara dinamis (`bg-{{ $x }}`) kecuali nama utuhnya juga ditulis di file yang di-scan.

## Figma

File: https://www.figma.com/design/U4eKh6McuzpvacxiHykHlg/Project-Lab-IR. Hanya halaman **High-Fi** dan **Design System**; abaikan "DASHBOARD" (project lain) dan "Low-Fi".

| Frame | Node |
| --- | --- |
| Design System | 42-5 |
| Home | 77-34 |
| Belajar | 77-236 |
| Struktur | 77-341 |
| Pencapaian sort Work | 122-370 |
| Pencapaian sort Creator | 202-60 |
| Detail Work | 129-162 |
| Dashboard Creator | 247-178 (form tambah 249-808, menu Update/Delete 250-1459) |
| Dashboard Work | 429-906 (form tambah multi-creator 429-1029) |

## Rute

| Halaman | Rute (nama) | Akses |
| --- | --- | --- |
| Home | `/` (`home`; anchor `#visi-misi`, `#program`, `#mata-kuliah`, `#tools`) | Publik |
| Belajar | `/belajar` (`belajar`; tab via hash: `#web-scraping`, `#web-crawling`, `#api`) | Publik |
| Struktur | `/struktur` (`struktur`) | Publik |
| Pencapaian | `/pencapaian?sort=work` (default) / `?sort=creator` (`pencapaian.index`) | Publik |
| Detail Work | `/pencapaian/{slug}` (`pencapaian.show`) | Publik |
| Kirim kontak | `POST /kontak` (`kontak.store`) | Publik, throttle 3/menit |
| Login admin | `/admin/login` (tidak ditautkan dari mana pun) | Publik |
| Dashboard Creator | `/admin/creators` (tujuan setelah login) | `auth` |
| Dashboard Work | `/admin/works` | `auth` |

Semua `/admin/*` selain login dilindungi middleware `auth`, redirect ke `/admin/login`. Tombol Login navbar publik membuka `EXTERNAL_LOGIN_URL` (project teman), bukan login admin.

## Tabel

- `creators`: id, name, slug (unique, dari nama), batch_year (smallint), is_active (bool), photo (path), timestamps. Label: "Asisten Aktif IR 23" / "Asisten IR 23".
- `works`: id, title, slug (unique, otomatis dari judul), description (text), category (string), year (smallint), photo (path), timestamps.
- `creator_work` (pivot): creator_id, work_id, FK cascade on delete, PK gabungan. Relasi `Creator::works()` dan `Work::creators()` (`belongsToMany`). Setiap work wajib ≥1 creator; hapus creator tidak menghapus work.
- `users`: bawaan Laravel; admin dibuat `AdminSeeder` dari `ADMIN_EMAIL`/`ADMIN_PASSWORD`.
- Konten statis Home/Belajar/Struktur di `config/lab.php`. Seeder contoh: 5 creator, 4 work (PRD menulis 4 creator; daftar dari user berisi 5).

## Struktur folder (rencana)

- `resources/views/layouts/` — layout publik & admin.
- `resources/views/components/` — navbar, contact (Lokasi & Contact Us), footer, section badge, dll.
- `resources/views/pages/` — home, belajar, struktur, pencapaian (index, show).
- `resources/views/admin/` — login, creators, works.
- `app/Http/Controllers/Admin/` — controller admin; controller publik di `app/Http/Controllers/`.
- `config/lab.php` — konten statis dan nilai dari `.env` (sudah ada: `name`, `external_login_url`, `admin.*`, `contact.*`, `social.*`).

## Variabel .env khusus

`EXTERNAL_LOGIN_URL` (lokal placeholder; produksi `https://portal.informationretrieval-itpln.site/login`, dari `.env.production.example` portal), `ADMIN_EMAIL` dan `ADMIN_PASSWORD` (akun admin produksi; keduanya jangan ditulis di repo/folder, user menyerahkan langsung ke admin), `CONTACT_MAIL_TO` (= `labir@itpln.ac.id`). Email form Contact Us sengaja dibiarkan `MAIL_MAILER=log` (PR pengurus berikutnya); uji SMTP nanti dengan `php artisan lab:test-mail`. Baca lewat `config()` (daftarkan di `config/lab.php`), jangan `env()` langsung di kode/Blade.

## Menjalankan project

PHP, Composer, dan Node disediakan Laravel Herd (`%USERPROFILE%\.config\herd\bin`, Node via nvm di `C:\Program Files\nodejs`).

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate   # hanya saat clone baru
php artisan storage:link                            # sekali saja
php artisan migrate --seed                          # SQLite: database/database.sqlite (admin + data contoh)
php artisan serve --no-reload                       # http://127.0.0.1:8000
npm run dev                                         # terminal kedua (Vite + HMR)
```

Catatan Windows:
- `php artisan serve` tanpa `--no-reload` gagal ("Failed to listen ... reason: ?") karena Laravel membuang env `SystemRoot` (cek passthrough peka huruf besar-kecil). Selalu pakai `--no-reload`; setelah mengubah `.env`, restart server manual.
- `PHP_CLI_SERVER_WORKERS=1` di `.env` (worker >1 butuh `fork()`).
- `composer run dev` tidak dipakai: menjalankan `pail` yang butuh `pcntl` (tidak ada di Windows).

Build produksi: `npm run build`. Tes: `php artisan test`.

## Konvensi

- Bahasa UI: Indonesia (kecuali label yang di desain berbahasa Inggris, mis. "Add New +", "Sort By", "Contact Us").
- Aksesibilitas: alt pada gambar, label di setiap field, bisa dipakai dengan keyboard, fokus terlihat. Cincin fokus default ada di `app.css` (`.focus-on-dark` untuk latar gelap). `tests/Feature/AccessibilityTest.php` memeriksa satu h1, urutan heading, landmark, skip link, alt, dan label.
- Kontras WCAG AA: teks putih di atas `primary-normal`/`accent-normal` tidak lolos. Pakai `primary-normal-hover` (hover `primary-normal-active`) dan `accent-dark-hover` untuk latar tombol; teks `accent` di atas putih pakai `accent-dark`; teks kecil `primary` pakai `primary-normal-hover`; label di atas `accent-normal` pakai teks `secondary-normal` (kecuali label jabatan kartu Struktur: putih atas permintaan user).
- Upload foto admin: `AppSupportImageOptimizer` (GD) memperkecil ke 1200 px dan menyimpan WebP; fallback ke file asli.
- Jangan tambah `@source` ke `storage/framework/views` di `app.css` (hasil build jadi bergantung pada cache view).
- Gambar `loading="lazy"`; upload hanya jpg/png/webp maks. 2 MB; validasi server untuk semua form.
- Setiap halaman punya `<title>` dan meta description sendiri.
