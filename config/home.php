<?php

/*
 * Konten halaman Home (Figma node 77-34). Teks disalin dari desain; salah ketik yang jelas diperbaiki.
 * Gambar ada di public/images/home. Data bersama (kontak, sosial media) tetap di config/lab.php.
 */

return [

    'meta' => [
        'title' => 'Home',
        'description' => 'Laboratorium Information Retrieval Institut Teknologi PLN: visi misi, program, mata kuliah yang diampu, dan tools praktikum.',
    ],

    'hero' => [
        'badge' => 'Information Retrieval Laboratory',
        // Kata "Laboratory" diberi warna primary seperti di desain.
        'title' => ['before' => 'Computer', 'highlight' => 'Laboratory', 'after' => 'At Institut Teknologi PLN'],
        'description' => 'This is a computer laboratory focused on data search, analysis, and modeling, and it conducts practical sessions for courses relevant to these fields.',
        'image' => 'images/home/hero-bg.webp',
        'partners' => [
            ['name' => 'Laboratorium Information Retrieval', 'image' => 'images/home/partners/lab-ir.webp', 'width' => 89, 'height' => 86],
            ['name' => 'Laboratorium Komputer Informatika IT-PLN', 'image' => 'images/home/partners/lab-komputer-informatika.webp', 'width' => 93, 'height' => 93],
            ['name' => 'Fakultas Telematika Energi IT PLN', 'image' => 'images/home/partners/ften.webp', 'width' => 135, 'height' => 53],
            ['name' => 'Institut Teknologi PLN', 'image' => 'images/home/partners/itpln.webp', 'width' => 149, 'height' => 63],
        ],
    ],

    'visi_misi' => [
        'badge' => 'Arah Lab',
        'title' => 'Visi & Misi',
        'visi' => 'Menjadi laboratorium unggulan berkelas internasional dalam bidang Perolehan Informasi (Information Retrieval), yang berfokus pada inovasi pengorganisasian, penyimpanan, dan pencarian data guna mendukung penerapan teknologi di bidang energi yang berwawasan lingkungan.',
        'misi' => [
            'Menyelenggarakan kegiatan praktikum dan pendidikan akademik yang berkualitas tinggi, adaptif, dan terstruktur pada bidang teknologi guna mencetak mahasiswa yang kompeten dan berdaya saing.',
            // TODO: kalimat di desain terpotong ("... di bidang"); minta kalimat lengkap ke lab.
            'Mengembangkan penelitian dan inovasi teknologi berstandar internasional dalam hal representasi, penyimpanan, dan sistem pencarian informasi (Information Retrieval) untuk menyelesaikan permasalahan di bidang',
            'Mengaplikasikan ilmu pengetahuan dan teknologi pencarian dan pengolahan data melalui kegiatan pengabdian masyarakat yang memberikan nilai tambah serta berwawasan lingkungan.',
            'Membangun kolaborasi strategis dengan industri dan institusi lain dalam skala nasional maupun internasional untuk meningkatkan kualitas riset, relevansi pendidikan, serta kesiapan mahasiswa menghadapi tantangan era digital.',
            'Menyelenggarakan tata kelola laboratorium yang profesional, mandiri, dan berkelanjutan untuk memastikan peningkatan kualitas sarana, prasarana, serta pelayanan di lingkungan Fakultas Telematika Energi ITPLN.',
        ],
    ],

    'program' => [
        'badge' => 'Program Laboratorium',
        'title' => 'Program Kami',
        'description' => 'Terdapat 5 Program Unggulan yang kami laksanakan rutin setiap tahun ajaran baru',
        // Deskripsi dari tabel "Deskripsi program" di PRD. Beberapa foto per program didukung (indikator titik).
        'items' => [
            [
                'name' => 'Praktikum',
                'description' => 'Program inti pembelajaran terstruktur mingguan bagi praktikan — mencakup modul praktikum, pengerjaan Pretest & Posttest, hingga evaluasi akhir per mata kuliah.',
                'photos' => ['images/home/programs/praktikum.webp'],
            ],
            [
                'name' => 'Maintenance',
                'description' => 'Pemeliharaan rutin infrastruktur laboratorium — perangkat komputer, jaringan, dan sistem IR Lab Portal — agar seluruh kegiatan praktikum berjalan lancar tanpa kendala. Dilakukan setiap awal semester.',
                // TODO: foto Maintenance belum ada di desain; sementara memakai foto Praktikum.
                'photos' => ['images/home/programs/praktikum.webp'],
            ],
            [
                'name' => 'Workshop',
                'description' => 'Sesi pelatihan tambahan di luar jadwal praktikum reguler, dirancang untuk memperdalam skill teknis tertentu yang sedang ramai di industri.',
                // TODO: foto Workshop belum ada di desain; sementara memakai foto Praktikum.
                'photos' => ['images/home/programs/praktikum.webp'],
            ],
            [
                'name' => 'Open Recruitment',
                'description' => 'Proses rekrutmen terbuka calon asisten laboratorium baru setiap periode — mulai dari seleksi berkas, wawancara, hingga onboarding sebagai bagian dari tim IR Lab.',
                // TODO: foto Open Recruitment belum ada di desain; sementara memakai foto Praktikum.
                'photos' => ['images/home/programs/praktikum.webp'],
            ],
            [
                'name' => 'Quick Tutor',
                'description' => 'Program praktikum kilat yang diadakan sebelum UTS maupun UAS praktikum, guna mengingat dan melatih kembali materi praktikum yang sudah diajarkan.',
                // TODO: foto Quick Tutor belum ada di desain; sementara memakai foto Praktikum.
                'photos' => ['images/home/programs/praktikum.webp'],
            ],
        ],
    ],

    'mata_kuliah' => [
        'badge' => 'Mata Kuliah',
        'title' => 'Mata Kuliah yang Diampu',
        'description' => 'Terdapat beberapa mata kuliah yang diampu oleh lab kami, berikut mata kuliah nya',
        // Urutan & warna kotak ikon mengikuti grid desain (kiri-kanan, atas-bawah).
        'items' => [
            ['name' => 'Data Warehouse', 'description' => 'Perancangan & integrasi penyimpanan data terpusat untuk mendukung kebutuhan analitik.', 'icon' => 'data-warehouse', 'color' => 'bg-primary-normal'],
            ['name' => 'Pengantar Kecerdasan Buatan', 'description' => 'Konsep dasar pengembangan sistem cerdas dan pemecahan masalah adaptif.', 'icon' => 'kecerdasan-buatan', 'color' => 'bg-secondary-normal'],
            ['name' => 'Pengantar Big Data', 'description' => 'Pengelolaan dan pemrosesan arsitektur data berskala masif secara terdistribusi.', 'icon' => 'big-data', 'color' => 'bg-accent-normal'],
            ['name' => 'Rekayasa Perangkat Lunak', 'description' => 'Metodologi perancangan & pemeliharaan sistem aplikasi perangkat lunak.', 'icon' => 'rekayasa-perangkat-lunak', 'color' => 'bg-primary-light-active'],
            ['name' => 'Pemrograman Mobile', 'description' => 'Pengembangan aplikasi sistem operasi seluler yang fungsional dan responsif.', 'icon' => 'pemrograman-mobile', 'color' => 'bg-primary-light-active'],
            ['name' => 'Simulasi Pemodelan', 'description' => 'Representasi sistem nyata secara matematis untuk menganalisis perilaku dan skenario.', 'icon' => 'simulasi-pemodelan', 'color' => 'bg-primary-normal'],
            ['name' => 'Business Intelligence', 'description' => 'Transformasi data bisnis menjadi visualisasi untuk pengambilan keputusan strategis.', 'icon' => 'business-intelligence', 'color' => 'bg-secondary-normal'],
            ['name' => 'Teknologi Blockchain', 'description' => 'Sistem basis data terdesentralisasi yang transparan, dan tidak dapat dimanipulasi.', 'icon' => 'blockchain', 'color' => 'bg-accent-normal'],
        ],
    ],

    'tools' => [
        'badge' => 'Tech Stack Praktikum',
        'title' => 'Software & Tools yang Digunakan',
        'description' => 'Berikut Perangkat yang dipakai aslab dan praktikan sehari-hari di laboratorium',
        // Tag = mata kuliah yang memakai tools (singkatan sesuai desain: PKB, PBD, Simpel).
        'items' => [
            ['name' => 'XAMPP', 'tags' => 'Data Warehouse', 'logo' => 'images/home/tools/xampp.webp'],
            ['name' => 'VS Code', 'tags' => 'Simpel, Blockchain', 'logo' => 'images/home/tools/vscode.webp'],
            ['name' => 'Tableau', 'tags' => 'Business Intelligence', 'logo' => 'images/home/tools/tableau.webp'],
            ['name' => 'Google Colab', 'tags' => 'PKB, PBD', 'logo' => 'images/home/tools/colab.webp'],
            ['name' => 'Android Studio', 'tags' => 'Pemrograman Mobile', 'logo' => 'images/home/tools/android-studio.webp'],
            ['name' => 'Draw.io', 'tags' => 'Rekayasa Perangkat Lunak', 'logo' => 'images/home/tools/drawio.webp'],
        ],
    ],

];
