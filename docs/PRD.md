# PRD — Website Lab Information Retrieval

Sep 29, 2026 · @Bintang

## Ringkasan produk

Website Lab Information Retrieval (Lab IR), Institut Teknologi PLN, adalah landing page publik yang memperkenalkan lab, menyediakan materi belajar interaktif, dan menampilkan pencapaian lab (Work dan Creator) yang dikelola admin lewat dashboard. Acuan desain: halaman **High-Fi** di [file Figma Project-Lab-IR](https://www.figma.com/design/U4eKh6McuzpvacxiHykHlg/Project-Lab-IR?node-id=0-1); halaman "DASHBOARD" di file itu milik project lain dan tidak termasuk.

**Tujuan**

- Memberi mahasiswa dan calon asisten gambaran lengkap tentang Lab IR: visi misi, program, mata kuliah, tools, dan kontak.
- Menyediakan modul belajar Teknik Pengumpulan Data (Web Scraping, Web Crawling, API) lewat video, quiz, dan kode yang bisa dijalankan.
- Menampilkan struktur kepengurusan lab tahun ajaran 2025/2026.
- Menampilkan pencapaian lab (Work dan Creator) yang bisa diperbarui admin tanpa menyentuh kode.

**Di luar ruang lingkup versi ini**

- Registrasi dan login untuk pengunjung umum. Tombol Login di navbar mengarah ke project teman (sistem terpisah), bukan ke login admin website ini.
- CRUD untuk konten Home, Belajar, dan Struktur (konten ini statis di kode).
- Pembuatan video motion graphic (dikerjakan terpisah; website menyediakan slot videonya).
- Halaman admin untuk membaca pesan dari form Contact Us.

## Pengguna dan peran

Ada dua peran: pengunjung umum yang bebas mengakses semua halaman publik, dan admin yang mengelola data Work dan Creator.

| Peran | Login | Akses | Kebutuhan utama |
| --- | --- | --- | --- |
| Pengunjung umum (mahasiswa, calon asisten, dosen, publik) | Tidak | Home, Belajar, Struktur, Pencapaian | Mengenal lab, belajar materi, melihat pencapaian, mengirim pesan ke lab |
| Admin (asisten lab) | Ya, lewat URL `/admin/login` | Dashboard Creator dan Dashboard Work | Menambah, mengubah, dan menghapus data Creator dan Work |

Akun admin hanya dibuat lewat seeder (`php artisan db:seed`). Tidak ada tombol atau tautan ke halaman login admin di website publik; admin membuka `/admin/login` langsung dari browser.

## Tech stack

Seluruh aplikasi dibangun sebagai satu project Laravel monolit dengan Blade untuk tampilan, tanpa frontend framework terpisah.

| Lapisan | Pilihan | Catatan |
| --- | --- | --- |
| Framework | Laravel 12 (PHP 8.2+) | Monolit, server-side rendering |
| Template | Blade + Blade components | Navbar, Lokasi & Contact Us, dan Footer jadi komponen yang dipakai ulang |
| Styling | Tailwind CSS 4 via Vite | Token warna dan tipografi dari Design System Figma |
| Interaksi ringan | Alpine.js | Menu mobile, program aktif, tab Belajar, quiz, menu titik tiga di dashboard |
| Autentikasi admin | Auth bawaan Laravel (`Auth::attempt`) | Satu halaman login di `/admin/login`, tanpa registrasi dan tanpa reset password |
| Database | MySQL (produksi), SQLite (lokal) | Lewat migration dan seeder |
| Penyimpanan gambar | Laravel Storage, disk `public` | Foto creator dan foto work |
| Code runner | Pyodide (Python di browser) | Kode dijalankan di browser pengunjung, bukan di server |
| Form kontak | Laravel Mail | Pesan dikirim ke email lab |
| Peta lokasi | Embed Google Maps (iframe) | Tanpa API key |

## Sitemap

&#91;embedded content: sitemap · 4 halaman publik, login + 2 dashboard admin\]

Halaman publik bisa dibuka siapa saja; semua rute di bawah `/admin` hanya bisa dibuka setelah login. Menu navbar publik: Home, Belajar, Struktur, Pencapaian, dan tombol Login yang mengarah ke URL project teman (diatur lewat `.env`, misalnya `EXTERNAL_LOGIN_URL`).

| Halaman | Rute | Akses | Frame Figma |
| --- | --- | --- | --- |
| Home | `/` | Publik | Landing Page (Home) |
| Belajar | `/belajar` | Publik | Landing Page (Belajar Page) |
| Struktur | `/struktur` | Publik | Landing Page (Struktur Page) |
| Pencapaian, sort Work | `/pencapaian` atau `/pencapaian?sort=work` | Publik | Landing Page (Pencapaian Page Work) |
| Pencapaian, sort Creator | `/pencapaian?sort=creator` | Publik | Landing Page (Pencapaian Page Creator) |
| Detail Work | `/pencapaian/{slug}` | Publik | Isi Pencapaian Page |
| Login admin | `/admin/login` | Publik, tidak ditautkan | Belum ada di desain |
| Dashboard Creator | `/admin/creators` | Admin | Dashboard Creator (dan variannya) |
| Dashboard Work | `/admin/works` | Admin | Dashboard Product (dan variannya) |

## Halaman publik

Empat halaman publik memakai navbar, section Lokasi & Contact Us, dan footer yang sama; hanya Pencapaian yang kontennya dinamis dari database. Setiap section dibuka dengan badge kecil (misalnya "Arah Lab") di atas judulnya, dan latar halaman memakai pola grid tipis.

**Komponen bersama**

- Navbar: logo Lab IR dengan teks "Information Retrieval / Laboratory · Institut Teknologi PLN", menu Home, Belajar, Struktur, Pencapaian, dan tombol Login bergaris (outline) di kanan. Menu aktif ditandai blok berwarna primary setinggi navbar. Tombol Login membuka URL project teman. Di mobile, menu dilipat jadi hamburger.
- Lokasi & Contact Us (badge "Kontak Kami"): subjudul ajakan, peta dengan kartu alamat "Laboratorium Information Retrieval, Institut Teknologi PLN, Duri Kosambi, Cengkareng, Jakarta Barat", dan form Nama Lengkap, Email, Pesan, tombol Kirim Pesan. Form divalidasi di server, dikirim sebagai email ke alamat lab, lalu menampilkan pesan sukses. Diberi batas kirim (rate limit) untuk mencegah spam.
- Footer (latar gradasi primary): logo dan nama lab; kolom Navigasi (Visi & Misi, Our Program, Mata Kuliah, Software & Tools, Struktur Kepengurusan); kolom Belajar (Web Scraping, Web Crawling, Integrasi API); kolom Kontak (labsimpel@itpln.ac.id); kolom Social Media (Instagram, LinkedIn, Youtube); baris hak cipta "© 2026 Laboratorium Information Retrieval — Institut Teknologi PLN". Tautan Navigasi mengarah ke anchor di Home, tautan Belajar membuka tab yang sesuai di `/belajar`.

**Home (`/`)**

1. Hero: badge "Information Retrieval Laboratory", judul "Computer Laboratory At Institut Teknologi PLN", deskripsi singkat, tombol "Contact Us" (scroll ke kontak) dan "See Our Programs" (scroll ke program), dengan gambar latar. Acuan final adalah frame Landing Page (Home); frame Hero Section Option #1 dan #2 adalah alternatif.
2. Visi & Misi (badge "Arah Lab"): kartu Visi berisi satu paragraf, kartu Misi berisi 5 poin bernomor 01 sampai 05 dengan garis pemisah.
3. Program Kami (badge "Program Laboratorium"): daftar 5 program (01 Praktikum, 02 Maintenance, 03 Workshop, 04 Open Recruitment, 05 Quick Tutor) dengan ikon panah; deskripsi tiap program ada di tabel di bawah daftar ini. Program yang dipilih tampil di panel detail berisi deskripsi, foto, dan indikator titik untuk beberapa foto. Praktikum menjadi program aktif default.
4. Mata Kuliah Praktikum Di Lab Information Retrieval (badge "Mata Kuliah"): 8 kartu berisi ikon, nama, dan deskripsi singkat, yaitu Data Warehouse, Pengantar Kecerdasan Buatan, Pengantar Big Data, Rekayasa Perangkat Lunak, Teknologi Blockchain, Business Intelligence, Simulasi Pemodelan, dan Pemrograman Mobile.
5. Software & Tools yang Digunakan (badge "Tech Stack Praktikum"): kartu tools (XAMPP, Google Colab, VS Code, Android Studio, Tableau, Draw.io), masing-masing dengan tag mata kuliah yang memakainya.
6. Lokasi & Contact Us, lalu Footer.

Deskripsi program untuk panel detail di section Program Kami:

| No | Program | Deskripsi |
| --- | --- | --- |
| 01 | Praktikum | Program inti pembelajaran terstruktur mingguan bagi praktikan — mencakup modul praktikum, pengerjaan Pretest & Posttest, hingga evaluasi akhir per mata kuliah. |
| 02 | Maintenance | Pemeliharaan rutin infrastruktur laboratorium — perangkat komputer, jaringan, dan sistem IR Lab Portal — agar seluruh kegiatan praktikum berjalan lancar tanpa kendala. Dilakukan setiap awal semester. |
| 03 | Workshop | Sesi pelatihan tambahan di luar jadwal praktikum reguler, dirancang untuk memperdalam skill teknis tertentu yang sedang ramai di industri. |
| 04 | Open Recruitment | Proses rekrutmen terbuka calon asisten laboratorium baru setiap periode — mulai dari seleksi berkas, wawancara, hingga onboarding sebagai bagian dari tim IR Lab. |
| 05 | Quick Tutor | Program praktikum kilat yang diadakan sebelum UTS maupun UAS praktikum, guna mengingat dan melatih kembali materi praktikum yang sudah diajarkan. |

**Belajar (`/belajar`)**

1. Header (badge "Belajar Data Section"): judul "Belajar Teknik Pengumpulan Data" dan subjudul.
2. Tab topik: Web Scraping, Web Crawling, API. Setiap tab punya video, quiz, dan contoh kode sendiri; tab aktif tersimpan di URL (misalnya `/belajar#web-scraping`) supaya bisa dibuka dari footer.
3. Video: pemutar dengan thumbnail dan tombol play, judul materi (contoh: "Dasar-Dasar Web Scraping dengan Python"), dan deskripsi singkat. Sementara berisi placeholder sampai video motion selesai.
4. Latihan Singkat: panel di samping video dengan progress "Soal 1 dari 3" dan progress bar, satu pertanyaan per tampilan, tiga pilihan jawaban. Setelah menjawab, pilihan ditandai benar atau salah, lalu lanjut ke soal berikutnya; di akhir tampil skor dan tombol Ulangi. Tidak ada data yang disimpan.
5. Contoh kode: jendela editor bergaya terminal (tiga titik, nama file seperti `scraping_contoh.py`), tombol Run, dan panel Output. Kode dijalankan dengan Pyodide di browser. Karena Pyodide tidak bisa mengambil halaman web sungguhan (terbatas CORS), contoh kode mem-parsing HTML contoh yang ditulis di dalam kode itu sendiri dengan BeautifulSoup, bukan memakai `requests` ke URL luar.
6. Lokasi & Contact Us, lalu Footer.

**Struktur (`/struktur`)**

1. Header (badge "Tim Laboratorium"): judul "Struktur Kepengurusan Lab" dan subjudul Tahun Ajaran 2025-2026.
2. "Meet Our Team": kartu besar Kepala Lab (Dine Tiara Kusuma, S.T., M.Kom) dengan label periode 2025/2026.
3. Grid 3 kolom berisi 9 kartu pengurus (foto, label periode 25/26, jabatan, nama):

| Baris | Kolom 1 | Kolom 2 | Kolom 3 |
| --- | --- | --- | --- |
| 1 | Bendahara: Hilda Maghfira Genansi | Koor Lab: Ahmad Zulfadli | Sekretaris: Jahraini Saputri |
| 2 | Software 1: Michael Christia Putra | Hardware 1: Rafi Daniswara Putra W. | Media: Suci Dwi Aprilia |
| 3 | Software 2: Muh Bintang Putra Erfin | Hardware 2: Rama Dinantiar | Inventaris: Zahra Windi Aulia |

4. Lokasi & Contact Us, lalu Footer.

**Pencapaian (`/pencapaian`)**

1. Header (badge "Pencapaian Kami"): judul "Achievement Section" dan subjudul.
2. "Sort By" dengan dua tombol: Work (default) dan Creator. Pilihan tersimpan di URL (`?sort=work` atau `?sort=creator`).
3. Sort Work: grid 3 kolom kartu work berisi foto, tahun (ditulis dua baris, misalnya 20 / 26), judul, dan deskripsi singkat. Diurutkan dari tahun terbaru. Klik kartu membuka halaman detail.
4. Sort Creator: grid 4 kolom kartu creator berisi foto, tahun angkatan, nama, dan status ("Asisten Aktif IR 2023" atau "Asisten IR 2022"). Diurutkan dari angkatan terbaru.
5. Detail Work (`/pencapaian/{slug}`, frame "Isi Pencapaian Page"): tombol Back, banner foto work, tahun, badge kategori (misalnya Publikasi, Perlombaan), judul, foto kecil creator yang terlibat, dan deskripsi lengkap.
6. Keadaan kosong: pesan singkat bila belum ada data.
7. Lokasi & Contact Us, lalu Footer.

## Area admin

Admin membuka `/admin/login` secara langsung, lalu mengelola Creator dan Work lewat dua dashboard dengan pola yang sama: daftar kartu, pencarian, tombol Add New, dan menu titik tiga untuk Update dan Delete.

**Login (`/admin/login`)**

- Belum ada di desain; dibuat sederhana memakai design system: logo, field Email dan Password, tombol Masuk, pesan error bila salah.
- Akun admin berasal dari seeder; tidak ada registrasi dan tidak ada tautan dari halaman publik.
- Semua rute `/admin/*` dilindungi middleware `auth`; yang belum login diarahkan ke `/admin/login`.
- Setelah login, admin diarahkan ke Dashboard Creator.

**Navbar admin**

- Logo Lab IR, menu Creator dan Work (menu aktif ditandai blok primary), dan dropdown "Admin" di kanan yang berisi Logout.

**Dashboard Creator (`/admin/creators`)**

- Header: judul "Tambah Creator", deskripsi singkat, kolom Search, dan tombol "Add New +".
- Deretan kartu creator yang bisa digeser horizontal: foto, nama, dan status ("Asisten Aktif IR 23" atau "Asisten IR 22").
- Menu titik tiga di pojok kartu berisi Update dan Delete. Delete membuka dialog konfirmasi sebelum menghapus.
- Teks "Total Creator: N" di bawah daftar.
- Form Tambah dan Update Creator (dengan tombol Back): Nama Lengkap Creator, Angkatan Creator, pilihan "Asisten Aktif?" (Iya/Tidak), dan Foto Creator (upload jpg/png/webp, maks. 2 MB). Di samping upload ada contoh Template Background Foto dan tombol Download template, supaya semua foto creator seragam. Tombol simpan: "Add New Creator" (form Update memakai label "Update Creator").
- Menghapus creator melepas relasinya ke work; work-nya tidak ikut terhapus.

**Dashboard Work (`/admin/works`)**

- Header: judul "Tambah Product", deskripsi singkat, kolom Search, dan tombol "Add New +".
- Deretan kartu work: foto, tahun, judul, dan deskripsi singkat, dengan menu titik tiga Update dan Delete, lalu teks "Total Product: N".
- Form Tambah dan Update Work (dengan tombol Back): Judul Product, Deskripsi Singkat Product, Kategori (input teks, misalnya Publikasi atau Perlombaan), Tahun Terbit / Pelaksanaan, Pilih Creator (dropdown dari data creator), checkbox "Lebih dari Satu?" yang memunculkan dropdown creator tambahan, dan Foto Product (drag and drop atau klik untuk unggah, maks. 2 MB) dengan Template Background Foto serta tombol Download.
- Tombol simpan di Figma berlabel "Add New Creator"; di implementasi diganti "Add New Product" karena ini form work.
- Setiap work wajib punya minimal satu creator.

**Umpan balik ke admin**

- Pesan sukses (flash message) setelah tambah, ubah, atau hapus; kartu baru langsung muncul di daftar (sesuai frame "After Tambah" dan "After Update").
- Pesan error validasi di bawah setiap field.

## Model data

Ada tiga tabel inti: `creators` dan `works` berelasi many-to-many lewat tabel pivot `creator_work`, ditambah tabel `users` bawaan Laravel untuk admin. Kolomnya mengikuti field di form dashboard pada desain.

**creators**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigint, PK |  |
| name | string | Wajib; field "Nama Lengkap Creator" |
| batch\_year | smallint | Wajib; field "Angkatan Creator", misalnya 2023 |
| is\_active | boolean | Field "Asisten Aktif?"; menentukan label "Asisten Aktif IR 23" atau "Asisten IR 23" |
| photo | string | Wajib; path file di storage |
| timestamps |  | created\_at, updated\_at |

**works**

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | bigint, PK |  |
| title | string | Wajib; field "Judul Product" |
| slug | string, unique | Dibuat otomatis dari judul, dipakai di `/pencapaian/{slug}` |
| description | text | Wajib; field "Deskripsi Singkat Product"; di kartu dipotong 2 baris, di halaman detail tampil penuh |
| category | string | Wajib; misalnya Publikasi, Perlombaan |
| year | smallint | Wajib; field "Tahun Terbit / Pelaksanaan" |
| photo | string | Wajib; path file di storage |
| timestamps |  | created\_at, updated\_at |

**creator\_work** (pivot)

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| creator\_id | FK ke creators | cascade on delete |
| work\_id | FK ke works | cascade on delete |

Primary key gabungan (creator\_id, work\_id). Relasi Eloquent: `Creator::works()` dan `Work::creators()` memakai `belongsToMany`.

**users**: tabel bawaan Laravel (name, email, password); akun admin dibuat oleh `AdminSeeder` dengan email dan password dari `.env`.

Konten Home, Belajar, dan Struktur disimpan statis di file config (misalnya `config/lab.php`) supaya teks mudah diganti tanpa membongkar Blade. Seeder juga mengisi data contoh dari desain: 4 creator dan 4 work.

## Design system

Sumbernya halaman "Design System" di [file Figma Project-Lab-IR](https://www.figma.com/design/U4eKh6McuzpvacxiHykHlg/Project-Lab-IR?node-id=42-5). Isinya lima palet warna dengan 10 tingkat masing-masing, dan dua font: Space Grotesk untuk judul dan UI, JetBrains Mono untuk body dan caption. Semuanya disimpan sebagai paint style dan text style, belum sebagai Figma variables.

**Warna**

| Tingkat di Figma | Token kode | Primary | Secondary | Accent | Tersier | Neutral ("White") |
| --- | --- | --- | --- | --- | --- | --- |
| Light | light | #E8F3F6 | #E7EBEE | #EDF8FB | #FEF9EA | #FFFFFF |
| Light :hover | light-hover | #DDEDF1 | #DBE1E5 | #E5F4F9 | #FDF6E0 | #FFFFFF |
| Light :active | light-active | #B8D9E2 | #B6C2C9 | #C8E9F2 | #FCEDBF | #FFFFFF |
| Normal | normal | #1A86A0 | #123A52 | #4FB8D4 | #F4C430 | #FFFFFF |
| Normal :hover | normal-hover | #177990 | #10344A | #47A6BF | #DCB02B | #E6E6E6 |
| Normal :active | normal-active | #156B80 | #0E2E42 | #3F93AA | #C39D26 | #CCCCCC |
| Dark | dark | #146578 | #0E2C3E | #3B8A9F | #B79324 | #BFBFBF |
| Dark :hover | dark-hover | #105060 | #0B2331 | #2F6E7F | #92761D | #999999 |
| Dark :active | dark-active | #0C3C48 | #081A25 | #24535F | #6E5816 | #737373 |
| Darker | darker | #092F38 | #06141D | #1C404A | #554511 | #595959 |

Palet "White" di Figma sebenarnya skala abu-abu, jadi di kode diberi nama `neutral` supaya tidak bentrok dengan kelas `white` bawaan Tailwind. Pola state-nya: tombol memakai `normal`, lalu `normal-hover` saat hover dan `normal-active` saat ditekan; latar lembut memakai `light`.

**Tipografi**

| Style | Font | Ukuran di desain | Weight tersedia | Dipakai untuk |
| --- | --- | --- | --- | --- |
| Headline | Space Grotesk | 61 px | Bold, Medium, Regular | Judul hero |
| Judul | Space Grotesk | 49 px | Bold, Medium, Regular | Judul section |
| Judul Card | Space Grotesk | 39 px | Bold, Medium, Regular | Judul kartu |
| Button | Space Grotesk | 25 px | Bold, Medium, Regular | Label tombol |
| Nav Link | Space Grotesk | 20 px | Bold, Medium, Regular | Menu navbar |
| Body | JetBrains Mono | 31 px | Bold, Medium, Regular | Paragraf |
| Caption Kecil | JetBrains Mono | 16 px | Bold, Medium, Regular | Keterangan, label kecil |

Semua style memakai line height 120% dan letter spacing 0. Ukuran ini untuk desktop; di mobile ukurannya perlu diperkecil secara proporsional (misalnya Headline sekitar 36 px dan Body sekitar 16 px), kecuali ada desain mobile tersendiri. Kedua font tersedia gratis di Google Fonts.

**Implementasi di Tailwind**

Token di atas ditulis di `resources/css/app.css`:

```css
@import "tailwindcss";

@theme {
  --font-heading: "Space Grotesk", ui-sans-serif, system-ui, sans-serif;
  --font-body: "JetBrains Mono", ui-monospace, monospace;

  --color-primary-light: #E8F3F6;
  --color-primary-light-hover: #DDEDF1;
  --color-primary-light-active: #B8D9E2;
  --color-primary-normal: #1A86A0;
  --color-primary-normal-hover: #177990;
  --color-primary-normal-active: #156B80;
  --color-primary-dark: #146578;
  --color-primary-dark-hover: #105060;
  --color-primary-dark-active: #0C3C48;
  --color-primary-darker: #092F38;

  --color-secondary-light: #E7EBEE;
  --color-secondary-light-hover: #DBE1E5;
  --color-secondary-light-active: #B6C2C9;
  --color-secondary-normal: #123A52;
  --color-secondary-normal-hover: #10344A;
  --color-secondary-normal-active: #0E2E42;
  --color-secondary-dark: #0E2C3E;
  --color-secondary-dark-hover: #0B2331;
  --color-secondary-dark-active: #081A25;
  --color-secondary-darker: #06141D;

  --color-accent-light: #EDF8FB;
  --color-accent-light-hover: #E5F4F9;
  --color-accent-light-active: #C8E9F2;
  --color-accent-normal: #4FB8D4;
  --color-accent-normal-hover: #47A6BF;
  --color-accent-normal-active: #3F93AA;
  --color-accent-dark: #3B8A9F;
  --color-accent-dark-hover: #2F6E7F;
  --color-accent-dark-active: #24535F;
  --color-accent-darker: #1C404A;

  --color-tersier-light: #FEF9EA;
  --color-tersier-light-hover: #FDF6E0;
  --color-tersier-light-active: #FCEDBF;
  --color-tersier-normal: #F4C430;
  --color-tersier-normal-hover: #DCB02B;
  --color-tersier-normal-active: #C39D26;
  --color-tersier-dark: #B79324;
  --color-tersier-dark-hover: #92761D;
  --color-tersier-dark-active: #6E5816;
  --color-tersier-darker: #554511;

  --color-neutral-light: #FFFFFF;
  --color-neutral-normal: #FFFFFF;
  --color-neutral-normal-hover: #E6E6E6;
  --color-neutral-normal-active: #CCCCCC;
  --color-neutral-dark: #BFBFBF;
  --color-neutral-dark-hover: #999999;
  --color-neutral-dark-active: #737373;
  --color-neutral-darker: #595959;
}
```

Contoh pemakaian: `bg-primary-normal hover:bg-primary-normal-hover font-heading` untuk tombol utama, `text-secondary-normal` untuk judul.

**Belum ada di halaman Design System**

Spacing, radius, shadow, breakpoint, dan komponen (tombol, input, card, navbar, tab) belum didefinisikan. Sampai ada, nilainya diambil dari frame desain tiap halaman, dengan skala bawaan Tailwind sebagai cadangan.

## Kebutuhan non-fungsional

| Aspek | Kebutuhan |
| --- | --- |
| Responsif | Tampil baik di lebar 360 px (mobile), 768 px (tablet), dan 1280 px ke atas (desktop) |
| Performa | Gambar dikompres dan memakai `loading="lazy"`; Pyodide hanya dimuat di halaman Belajar, saat tombol Run pertama kali ditekan |
| Keamanan | Proteksi CSRF bawaan Laravel, validasi server untuk semua form, upload hanya tipe gambar dengan batas 2 MB, password di-hash, rute admin dibatasi middleware `auth` |
| Aksesibilitas | Teks alt pada gambar, kontras warna cukup, semua fungsi bisa dipakai dengan keyboard, label pada setiap field form |
| SEO dasar | Judul dan meta description berbeda di setiap halaman |
| Browser | Chrome, Firefox, Edge, dan Safari versi terbaru |

## Rencana pengerjaan

Urutan kerja mendahulukan fondasi dan data, supaya halaman Pencapaian sudah punya isi saat dibangun.

1. Setup: project Laravel, Tailwind 4, font Space Grotesk dan JetBrains Mono, token warna dari Design System.
2. Layout dan komponen bersama: navbar publik, Lokasi & Contact Us (termasuk kirim email), Footer, badge section.
3. Database: migration, model, relasi, `AdminSeeder`, dan seeder data contoh Creator dan Work.
4. Admin: login `/admin/login`, navbar admin, Dashboard Creator, Dashboard Work (CRUD + upload foto + download template).
5. Pencapaian: sort Work dan Creator, halaman detail Work.
6. Home.
7. Struktur.
8. Belajar: tab topik, slot video, quiz, code playground dengan Pyodide.
9. Pengecekan responsif, aksesibilitas, dan perapian.

**Kriteria selesai**

- [ ] Keempat halaman publik dan halaman detail Work tampil sesuai frame High-Fi di desktop, dan tetap rapi di mobile
- [ ] Tombol Login di navbar membuka URL project teman
- [ ] Admin bisa login lewat `/admin/login`, lalu menambah, mengubah, dan menghapus Creator dan Work
- [ ] Perubahan data admin langsung terlihat di halaman Pencapaian
- [ ] Quiz memberi umpan balik dan skor untuk 3 soal
- [ ] Kode Python di halaman Belajar bisa dijalankan dan menampilkan output
- [ ] Form Contact Us mengirim email dan menampilkan pesan sukses
- [ ] Rute `/admin` tidak bisa dibuka tanpa login

**Pertanyaan terbuka**

- Deskripsi Work: form hanya punya "Deskripsi Singkat", tetapi halaman detail menampilkan paragraf panjang. Cukup satu field, atau dipisah jadi ringkasan dan deskripsi lengkap?
- Kartu Creator di halaman Pencapaian: apa yang terjadi saat diklik (misalnya menampilkan daftar work milik creator itu), atau kartu tidak bisa diklik?
- URL project teman untuk tombol Login.
- Email tujuan form Contact Us (footer menulis labsimpel@itpln.ac.id) dan akun SMTP untuk mengirimnya.
- Konten yang belum ada di desain: foto program 02 sampai 05, soal quiz dan contoh kode untuk tab Web Crawling dan API, tautan media sosial, dan foto pengurus.
- Desain mobile: semua frame High-Fi berukuran desktop 1440 px; apakah tampilan mobile boleh disesuaikan sendiri?
- Tempat hosting (shared hosting, VPS, atau server kampus).
