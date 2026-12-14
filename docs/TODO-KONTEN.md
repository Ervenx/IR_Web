# TODO Konten — Website Lab IR

Daftar konten yang masih draf, placeholder, atau perlu dikonfirmasi (dan yang sudah beres). Semua ada di file config atau `.env`,
jadi bisa diubah tanpa menyentuh tampilan. Setelah mengubah file config di server produksi, jalankan
`php artisan config:cache` lagi.

Centang (`[x]`) setiap butir yang sudah beres.

## Belajar — `config/belajar.php`

| | Butir | Lokasi | Status sekarang |
| --- | --- | --- | --- |
| [x] | Video Web Scraping | `topics.web-scraping.video.mp4` | `public/videos/web-scraping.mp4` (dengan voice over, 2 menit 7 detik, 6,8 MB) |
| [x] | Video Web Crawling | `topics.web-crawling.video.mp4` | `public/videos/web-crawling.mp4` (dengan voice over, 2 menit 7 detik, 8,9 MB) |
| [x] | Video API | `topics.api.video.mp4` | `public/videos/api.mp4` (dengan voice over, 2 menit 9 detik, 7,6 MB) |
| [x] | Thumbnail keempat topik | `topics.*.video.thumbnail` | Dari Figma (711-337/338/344/350), `public/images/belajar/thumbnail-*.webp` |
| [x] | Video Data Ingestion | `topics.data-ingestion.video.mp4` | `public/videos/data-ingestion.mp4` (H.264 720p, 33 detik, 2,9 MB, faststart; dikompres dari 28 MB supaya muat batas 10 MB InfinityFree) |
| [x] | Judul & deskripsi video Data Ingestion | `topics.data-ingestion.video.title/description` | Disetujui (Desember 2026) |
| [x] | Penjelasan dashboard Sebaran Analisis | `dashboard.description` | Disetujui (Desember 2026) |
| [x] | Judul & deskripsi video Web Crawling | `topics.web-crawling.video.title/description` | Disetujui (Desember 2026) |
| [x] | Judul & deskripsi video API | `topics.api.video.title/description` | Disetujui (Desember 2026) |
| [x] | 3 soal quiz Web Crawling | `topics.web-crawling.quiz` | Disetujui (Desember 2026) |
| [x] | 3 soal quiz API | `topics.api.quiz` | Disetujui (Desember 2026) |
| [x] | Soal 2 dan 3 Web Scraping | `topics.web-scraping.quiz[1..2]` | Disetujui (Desember 2026) |
| [x] | Contoh kode Web Crawling | `topics.web-crawling.code.source` | Disetujui (Desember 2026); berjalan di Pyodide |
| [x] | Contoh kode API | `topics.api.code.source` | Disetujui (Desember 2026); berjalan di Pyodide |

Cara mengisi video dijelaskan di README bagian "Menambah video Belajar". Contoh kode tidak boleh mengakses
internet (`requests`, `urllib`, dan sejenisnya ditolak tes), karena Python berjalan di browser pengunjung.

## Home — `config/home.php`

| | Butir | Lokasi | Status sekarang |
| --- | --- | --- | --- |
| [ ] | Kalimat Misi 02 | `visi_misi.misi[1]` (ada komentar `TODO`) | Kalimat di desain terpotong ("... di bidang"); kalimat lengkap masih disusun lab |

## Struktur — `config/struktur.php`

| | Butir | Lokasi | Status sekarang |
| --- | --- | --- | --- |
| [x] | Tahun ajaran | `periode`, `subtitle`, `tim.tahun_ajaran`, `meta.description` | Semua 2025/2026 (kartu `25/26`) |
| [ ] | Ganti tiap tahun ajaran | `periode`, `tim.tahun_ajaran`, `subtitle`, `kepala`, `pengurus` | Foto di `public/images/struktur/<slug-nama>.webp` |

## Kontak, media sosial, dan tautan — `config/lab.php` dan `.env`

| | Butir | Lokasi | Status sekarang |
| --- | --- | --- | --- |
| [x] | Email tujuan form Contact Us | `.env` `CONTACT_MAIL_TO` | `labir@itpln.ac.id` (juga default di `config/lab.php`) |
| [ ] | **PR pengurus berikutnya (sengaja dibiarkan):** akun pengirim email form Contact Us | `.env` `MAIL_*` | `MAIL_MAILER=log`: pesan dari form hanya tersimpan di log server (`storage/logs/laravel.log`), tidak terkirim. Paling mudah: Gmail + App Password (lihat README bagian Email); Microsoft 365 kampus butuh tim IT. |
| [ ] | URL tombol Login navbar (project teman) | `.env` `EXTERNAL_LOGIN_URL` | `.env.production.example` sudah berisi `https://portal.informationretrieval-itpln.site/login` (dari `.env.production.example` portal); pastikan alamat itu benar setelah portal online |
| [x] | Instagram, LinkedIn | `config/lab.php` `social.*` | Sudah diisi akun resmi |
| [ ] | YouTube | `config/lab.php` `social` + `components/footer.blade.php` | Dihapus dari footer sampai akunnya ada |
| [ ] | Titik peta Google Maps | `config/lab.php` `contact.maps_embed_url` | Pencarian teks "Institut Teknologi PLN, Duri Kosambi…"; ganti dengan URL embed resmi kalau titiknya kurang tepat |

## Data Pencapaian (lewat dashboard admin, bukan config)

| | Butir | Status sekarang |
| --- | --- | --- |
| [x] | Data Creator dan Work di database | Sudah sesuai (dikonfirmasi Desember 2026); dipindahkan ke server dengan `php artisan lab:import-sqlite` |
| [x] | Akun admin produksi | Sudah ditentukan; email dan password diserahkan langsung ke admin, tidak disimpan di repo |
