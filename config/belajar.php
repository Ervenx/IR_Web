<?php

/*
 * Konten halaman Belajar (Figma node 77-236). Tiap topik: video, quiz (3 soal x 3 pilihan), dan kode contoh.
 * quiz dan code boleh null untuk topik yang hanya berisi video (mis. Data Ingestion).
 *
 * video.mp4     : path MP4 relatif ke public/ (mis. 'videos/web-scraping.mp4'), atau null
 * video.youtube : ID video YouTube (mis. 'dQw4w9WgXcQ'), atau null. Kalau keduanya null -> "Video segera hadir".
 * quiz.answer   : indeks pilihan yang benar (0-2).
 * quiz_intro    : ringkasan materi yang diujikan; code.tagline + code.intro: judul & petunjuk di atas editor.
 *
 * Kode contoh dijalankan Pyodide di browser, jadi TIDAK boleh mengakses internet
 * (tanpa requests/urllib/pyfetch): data halaman/respons ditulis langsung di kode.
 */

return [

    'meta' => [
        'title' => 'Belajar',
        'description' => 'Belajar teknik pengumpulan data: Web Scraping, Web Crawling, API, dan Data Ingestion lewat video, latihan singkat, dan kode Python yang bisa dijalankan langsung di browser.',
    ],

    'badge' => 'Belajar Data Section',
    'title' => 'Belajar Teknik Pengumpulan Data',
    'subtitle' => 'Pelajari Web Scraping, Web Crawling, integrasi API, dan Data Ingestion langsung lewat video, contoh kode yang bisa dijalankan, dan latihan singkat.',

    'topics' => [

        'web-scraping' => [
            'label' => 'Web Scraping',
            'icon' => 'web',
            'video' => [
                'title' => 'Dasar-Dasar Web Scraping dengan Python',
                'description' => 'Mengenal struktur HTML, memilih elemen dengan selector, dan mengekstrak data menggunakan BeautifulSoup.',
                'thumbnail' => 'images/belajar/thumbnail-web-scraping.webp',
                'mp4' => 'videos/web-scraping.mp4',
                'youtube' => null,
            ],
            // Ringkasan materi yang diujikan, tampil di bawah judul "Latihan Singkat".
            'quiz_intro' => 'Tiga soal tentang dasar Web Scraping: library untuk mem-parsing HTML, cara memilih elemen dengan selector BeautifulSoup, dan etika scraping lewat robots.txt.',
            'quiz' => [
                [
                    // Soal dari Figma. Pilihan "Request" diperbaiki menjadi nama library "Requests".
                    'question' => 'Library Python mana yang paling umum dipakai untuk mem-parsing HTML saat scraping?',
                    'options' => ['Requests', 'BeautifulSoup', 'NumPy'],
                    'answer' => 1,
                    'explanation' => 'BeautifulSoup mengubah HTML menjadi pohon objek yang mudah ditelusuri. Requests hanya mengambil halaman, sedangkan NumPy dipakai untuk komputasi numerik.',
                ],
                // DRAFT: perlu dicek (soal 2 dan 3 belum ada di desain)
                [
                    'question' => 'Method BeautifulSoup mana yang mengambil satu elemen pertama yang cocok dengan selector CSS?',
                    'options' => ['select()', 'select_one()', 'find_all()'],
                    'answer' => 1,
                    'explanation' => 'select_one() mengembalikan elemen pertama yang cocok (atau None). select() dan find_all() mengembalikan daftar semua elemen yang cocok.',
                ],
                [
                    'question' => 'Sebelum men-scraping sebuah situs, file apa yang sebaiknya dicek untuk mengetahui halaman mana yang boleh diakses bot?',
                    'options' => ['robots.txt', 'index.html', 'style.css'],
                    'answer' => 0,
                    'explanation' => 'robots.txt berisi aturan akses untuk bot. Menghormati aturan ini (dan tidak membebani server) adalah bagian dari etika scraping.',
                ],
            ],
            'code' => [
                'filename' => 'scraping_contoh.py',
                // Judul & petunjuk di atas editor (apa yang harus dilakukan pengunjung).
                'tagline' => 'Praktik: Mengambil Judul Buku dari HTML',
                'intro' => 'Kode ini mem-parsing potongan HTML daftar buku dengan BeautifulSoup lalu mencetak judulnya. Tekan Run untuk melihat hasilnya, lalu coba ganti selector .judul menjadi .harga untuk mengambil harga buku.',
                'source' => <<<'PY'
# Contoh sederhana — target: halaman latihan internal IR Lab
# Python di browser tidak bisa membuka halaman dari internet,
# jadi HTML halaman latihan kita tulis langsung sebagai teks.
from bs4 import BeautifulSoup

html = """
<ul class="daftar-buku">
  <li class="buku-item">
    <h3 class="judul">Pengantar Information Retrieval</h3>
    <span class="harga">Rp85.000</span>
  </li>
  <li class="buku-item">
    <h3 class="judul">Algoritma Pencarian &amp; Peringkasan Teks</h3>
    <span class="harga">Rp92.500</span>
  </li>
</ul>
"""

# 1. Ubah teks HTML menjadi objek yang bisa ditelusuri
soup = BeautifulSoup(html, "html.parser")

# 2. Ambil setiap buku dengan selector CSS, lalu cetak judulnya
for item in soup.select(".buku-item"):
    judul = item.select_one(".judul").text
    print(judul)
PY,
            ],
        ],

        'web-crawling' => [
            'label' => 'Web Crawling',
            'icon' => 'desktop-code',
            'video' => [
                // DRAFT: perlu dicek (judul & deskripsi video belum ada di desain)
                'title' => 'Dasar-Dasar Web Crawling dengan Python',
                'description' => 'Memahami cara crawler menjelajahi halaman lewat link, menyusun antrean URL, dan menghindari kunjungan ganda.',
                'thumbnail' => 'images/belajar/thumbnail-web-crawling.webp',
                'mp4' => 'videos/web-crawling.mp4',
                'youtube' => null,
            ],
            // DRAFT: perlu dicek (soal belum ada di desain)
            // Ringkasan materi yang diujikan, tampil di bawah judul "Latihan Singkat".
            'quiz_intro' => 'Tiga soal tentang dasar Web Crawling: bedanya dengan web scraping, antrean URL pada crawler BFS, dan alasan crawler mencatat halaman yang sudah dikunjungi.',
            'quiz' => [
                [
                    'question' => 'Apa perbedaan utama web crawling dengan web scraping?',
                    'options' => [
                        'Crawling menemukan halaman dengan mengikuti link; scraping mengambil data dari halaman',
                        'Crawling hanya bisa dipakai untuk mengunduh gambar',
                        'Scraping selalu lebih lambat daripada crawling',
                    ],
                    'answer' => 0,
                    'explanation' => 'Crawler bertugas menjelajah: membuka halaman, mengumpulkan link, lalu mengunjungi link berikutnya. Scraper fokus mengekstrak data dari isi halaman. Keduanya sering dipakai bersama.',
                ],
                [
                    'question' => 'Struktur data apa yang dipakai crawler BFS untuk menyimpan URL yang akan dikunjungi berikutnya?',
                    'options' => ['Stack (tumpukan)', 'Queue (antrean)', 'Dictionary'],
                    'answer' => 1,
                    'explanation' => 'BFS memakai antrean FIFO: URL yang lebih dulu ditemukan dikunjungi lebih dulu, sehingga halaman dijelajahi per tingkat kedalaman.',
                ],
                [
                    'question' => 'Kenapa crawler perlu mencatat halaman yang sudah dikunjungi?',
                    'options' => [
                        'Supaya tidak membuka halaman yang sama berulang kali atau terjebak dalam loop',
                        'Supaya halaman dimuat lebih cepat oleh browser',
                        'Supaya isi HTML otomatis tervalidasi',
                    ],
                    'answer' => 0,
                    'explanation' => 'Banyak halaman saling bertaut (misalnya selalu ada link ke Beranda). Tanpa catatan kunjungan, crawler akan berputar tanpa akhir.',
                ],
            ],
            'code' => [
                'filename' => 'crawling_contoh.py',
                // Judul & petunjuk di atas editor (apa yang harus dilakukan pengunjung).
                'tagline' => 'Praktik: Menjelajah Situs dengan Crawler BFS',
                'intro' => 'Crawler ini mengunjungi halaman mulai dari "/", mengikuti setiap link, dan melewati halaman yang sudah pernah dibuka. Tekan Run, lalu coba tambahkan halaman baru ke dictionary situs dan lihat apakah crawler menemukannya.',
                // DRAFT: perlu dicek (kode belum ada di desain)
                'source' => <<<'PY'
# Contoh crawler BFS sederhana tanpa internet:
# "situs" latihan disimpan sebagai dictionary {alamat: isi HTML}.
from collections import deque
from bs4 import BeautifulSoup

situs = {
    "/": '<a href="/praktikum">Praktikum</a> <a href="/tentang">Tentang</a>',
    "/praktikum": '<a href="/praktikum/modul-1">Modul 1</a> <a href="/">Beranda</a>',
    "/praktikum/modul-1": '<a href="/praktikum">Kembali</a> <a href="/unduhan">Unduhan</a>',
    "/tentang": '<a href="/">Beranda</a> <a href="/kontak">Kontak</a>',
    "/kontak": "<p>labsimpel@itpln.ac.id</p>",
}


def ambil_halaman(url):
    """Pengganti pengambilan halaman dari internet: baca dari dictionary."""
    return situs.get(url)


antrean = deque(["/"])  # URL yang menunggu dikunjungi (FIFO = BFS)
dikunjungi = set()      # URL yang sudah pernah dikunjungi

while antrean:
    url = antrean.popleft()
    if url in dikunjungi:
        continue  # lewati halaman yang sudah pernah dibuka

    dikunjungi.add(url)
    html = ambil_halaman(url)
    if html is None:
        print(f"[404] {url} tidak ditemukan")
        continue

    print(f"Mengunjungi {url}")

    # Kumpulkan semua link, masukkan yang belum dikunjungi ke antrean
    for link in BeautifulSoup(html, "html.parser").find_all("a"):
        tujuan = link["href"]
        if tujuan not in dikunjungi:
            antrean.append(tujuan)

print(f"\nTotal URL dikunjungi: {len(dikunjungi)}")
PY,
            ],
        ],

        'api' => [
            'label' => 'API',
            'icon' => 'braces',
            'video' => [
                // DRAFT: perlu dicek (judul & deskripsi video belum ada di desain)
                'title' => 'Mengambil Data dari API dengan Python',
                'description' => 'Mengenal alur request–response, status code, format JSON, dan pagination saat mengambil data dari API.',
                'thumbnail' => 'images/belajar/thumbnail-api.webp',
                'mp4' => 'videos/api.mp4',
                'youtube' => null,
            ],
            // DRAFT: perlu dicek (soal belum ada di desain)
            // Ringkasan materi yang diujikan, tampil di bawah judul "Latihan Singkat".
            'quiz_intro' => 'Tiga soal tentang dasar API: format data JSON, arti status code HTTP, dan cara mengubah JSON menjadi dictionary di Python.',
            'quiz' => [
                [
                    'question' => 'Format data yang paling umum dipakai dalam respons REST API adalah...',
                    'options' => ['JSON', 'CSV', 'DOCX'],
                    'answer' => 0,
                    'explanation' => 'JSON ringan, mudah dibaca manusia, dan langsung bisa diubah menjadi dictionary/list di Python.',
                ],
                [
                    'question' => 'Status code HTTP 404 berarti...',
                    'options' => ['Permintaan berhasil', 'Resource tidak ditemukan', 'Server sedang sibuk'],
                    'answer' => 1,
                    'explanation' => '404 berarti resource yang diminta tidak ada. Permintaan berhasil ditandai 200, sedangkan server sibuk atau tidak tersedia biasanya 503.',
                ],
                [
                    'question' => 'Fungsi Python untuk mengubah string JSON menjadi dictionary adalah...',
                    'options' => ['json.loads()', 'json.dumps()', 'json.parse()'],
                    'answer' => 0,
                    'explanation' => 'json.loads() (load string) membaca teks JSON menjadi objek Python. json.dumps() melakukan kebalikannya; json.parse() tidak ada di Python.',
                ],
            ],
            'code' => [
                'filename' => 'api_contoh.py',
                // Judul & petunjuk di atas editor (apa yang harus dilakukan pengunjung).
                'tagline' => 'Praktik: Mengolah Respons JSON dari API',
                'intro' => 'Kode ini membaca respons API berformat JSON, mengecek status code, lalu menampilkan data mahasiswa beserta rata-rata nilainya. Tekan Run, lalu coba ubah "status" menjadi 404 atau tambahkan data mahasiswa baru.',
                // DRAFT: perlu dicek (kode belum ada di desain)
                'source' => <<<'PY'
# Contoh mengolah respons API tanpa internet:
# respons disimpan sebagai teks JSON, seolah-olah dikirim oleh server.
import json

respons_api = """
{
  "status": 200,
  "data": [
    {"nim": "2023101", "nama": "Andi", "nilai": 88},
    {"nim": "2023102", "nama": "Bunga", "nilai": 92},
    {"nim": "2023103", "nama": "Citra", "nilai": 75}
  ],
  "pagination": {"halaman": 1, "per_halaman": 3, "total_data": 7, "total_halaman": 3}
}
"""

# 1. Ubah teks JSON menjadi dictionary Python
respons = json.loads(respons_api)

# 2. Selalu cek status code sebelum memakai data
if respons["status"] != 200:
    print("Permintaan gagal dengan status", respons["status"])
else:
    # 3. Olah data: tampilkan tiap mahasiswa dan hitung rata-rata nilai
    mahasiswa = respons["data"]
    for m in mahasiswa:
        print(f"{m['nim']}  {m['nama']:<6} {m['nilai']}")

    rata_rata = sum(m["nilai"] for m in mahasiswa) / len(mahasiswa)
    print(f"Rata-rata nilai: {rata_rata:.1f}")

    # 4. Pagination: apakah masih ada halaman berikutnya?
    info = respons["pagination"]
    if info["halaman"] < info["total_halaman"]:
        print(f"Masih ada halaman {info['halaman'] + 1} dari {info['total_halaman']}")
PY,
            ],
        ],

        // Topik video saja: quiz dan code null -> panel Latihan Singkat dan editor tidak ditampilkan.
        'data-ingestion' => [
            'label' => 'Data Ingestion',
            'icon' => 'database-import',
            'video' => [
                // DRAFT: perlu dicek (judul & deskripsi video belum ada di desain)
                'title' => 'Dasar-Dasar Data Ingestion',
                'description' => 'Mengenal proses memindahkan data dari berbagai sumber (API, file, sensor IoT, dan basis data) ke penyimpanan terpusat, baik secara batch maupun streaming.',
                'thumbnail' => 'images/belajar/thumbnail-data-ingestion.webp',
                'mp4' => 'videos/data-ingestion.mp4',
                'youtube' => null,
            ],
            'quiz' => null,
            'code' => null,
        ],

    ],

    // Ditampilkan di bawah editor kode (atau di bawah video untuk topik tanpa kode) di setiap topik.
    'dashboard' => [
        'title' => 'Sebaran Analisis Metode Pengolahan Data Sistem Energi (2020–2026)',
        'image' => 'images/belajar/sebaran-analisis-energi.webp',
        'width' => 1307,
        'height' => 722,
        'alt' => 'Dashboard analisis metode pengolahan data sistem energi 2020–2026: grafik total publikasi per kategori pengumpulan data, per jenis energi, dan per tahun, serta tabel daftar paper.',
        // DRAFT: perlu dicek (penjelasan ditulis dari isi dashboard)
        'description' => [
            'Dashboard ini merangkum 330 publikasi ilmiah periode 2020–2026 tentang cara data sistem energi dikumpulkan dan diolah. Sebagian besar berasal dari ScienceDirect (190 paper), disusul IEEE Xplore (74) dan IEEE Access (65).',
            'Data Ingestion menjadi kategori pengumpulan data yang paling banyak dipakai (38 publikasi), disusul Sensor IoT Acquisition (29) dan Web Scraping (26); API dan Web Crawling juga muncul di banyak penelitian. Grafik per tahun menunjukkan jumlah publikasi memuncak pada 2024–2025, dengan Energi Listrik dan Energi Surya sebagai jenis energi yang paling sering diteliti.',
            'Tabel di bagian bawah memuat judul paper, sumber jurnal, kategori, jenis energi, ringkasan implementasi, tahun, dan DOI, sehingga bisa dipakai sebagai titik awal mencari referensi.',
        ],
    ],

];
