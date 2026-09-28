# CLAUDE.md — Website Lab Information Retrieval (IT PLN)

Acuan utama: [docs/PRD.md](docs/PRD.md). Baca bagian yang relevan sebelum mengerjakan tahap apa pun. Kalau PRD tidak jelas atau bertentangan dengan desain, **tanyakan ke user, jangan menebak**. Kerjakan hanya tahap yang diminta (lihat "Rencana pengerjaan" di PRD).

## Status

- Tahap 1 (Setup) selesai. Rute `/` sementara menampilkan `resources/views/setup.blade.php` (cek token); diganti Home di tahap 6, lalu `setup.blade.php` dihapus.

## Stack

- Laravel 12 (PHP 8.4 via Laravel Herd), monolit, Blade + Blade components, tanpa frontend framework.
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

| Halaman | Rute | Akses |
| --- | --- | --- |
| Home | `/` | Publik |
| Belajar | `/belajar` (tab via hash: `#web-scraping`, `#web-crawling`, `#api`) | Publik |
| Struktur | `/struktur` | Publik |
| Pencapaian | `/pencapaian?sort=work` (default) / `?sort=creator` | Publik |
| Detail Work | `/pencapaian/{slug}` | Publik |
| Login admin | `/admin/login` (tidak ditautkan dari mana pun) | Publik |
| Dashboard Creator | `/admin/creators` (tujuan setelah login) | `auth` |
| Dashboard Work | `/admin/works` | `auth` |

Semua `/admin/*` selain login dilindungi middleware `auth`, redirect ke `/admin/login`. Tombol Login navbar publik membuka `EXTERNAL_LOGIN_URL` (project teman), bukan login admin.

## Tabel

- `creators`: id, name, batch_year (smallint), is_active (bool), photo (path), timestamps. Label: "Asisten Aktif IR 23" / "Asisten IR 23".
- `works`: id, title, slug (unique, otomatis dari judul), description (text), category (string), year (smallint), photo (path), timestamps.
- `creator_work` (pivot): creator_id, work_id, FK cascade on delete, PK gabungan. Relasi `Creator::works()` dan `Work::creators()` (`belongsToMany`). Setiap work wajib ≥1 creator; hapus creator tidak menghapus work.
- `users`: bawaan Laravel; admin dibuat `AdminSeeder` dari `ADMIN_EMAIL`/`ADMIN_PASSWORD`.
- Konten statis Home/Belajar/Struktur di `config/lab.php`. Seeder contoh: 4 creator, 4 work.

## Struktur folder (rencana)

- `resources/views/layouts/` — layout publik & admin.
- `resources/views/components/` — navbar, contact (Lokasi & Contact Us), footer, section badge, dll.
- `resources/views/pages/` — home, belajar, struktur, pencapaian (index, show).
- `resources/views/admin/` — login, creators, works.
- `app/Http/Controllers/Admin/` — controller admin; controller publik di `app/Http/Controllers/`.
- `config/lab.php` — konten statis dan nilai dari `.env`.

## Variabel .env khusus

`EXTERNAL_LOGIN_URL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `CONTACT_MAIL_TO` (saat ini placeholder). Baca lewat `config()` (daftarkan di `config/lab.php`), jangan `env()` langsung di kode/Blade.

## Menjalankan project

PHP, Composer, dan Node disediakan Laravel Herd (`%USERPROFILE%\.config\herd\bin`, Node via nvm di `C:\Program Files\nodejs`).

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate   # hanya saat clone baru
php artisan migrate                                 # SQLite: database/database.sqlite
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
- Aksesibilitas: alt pada gambar, label di setiap field, bisa dipakai dengan keyboard, fokus terlihat.
- Gambar `loading="lazy"`; upload hanya jpg/png/webp maks. 2 MB; validasi server untuk semua form.
- Setiap halaman punya `<title>` dan meta description sendiri.
