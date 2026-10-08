<?php

/*
 * Konten halaman Struktur (Figma node 77-341). Foto di public/images/struktur
 * (sosok orang di kanvas persegi transparan; latar bingkai dibuat oleh komponen kartu).
 */

return [

    'meta' => [
        'title' => 'Struktur',
        'description' => 'Struktur kepengurusan Laboratorium Information Retrieval Institut Teknologi PLN tahun ajaran 2025/2026: kepala lab dan pengurus asisten.',
    ],

    'badge' => 'Tim Laboratorium',
    'title' => 'Struktur Kepengurusan Lab',
    'subtitle' => 'Berikut merupakan struktur kepengurusan Lab Information Retrieval Tahun Ajaran 2025-2026',

    // Label periode di setiap kartu (ditulis dua baris: "25" / "26"). Ganti tiap tahun ajaran.
    'periode' => '25/26',

    // Panel foto bersama di samping kartu Kepala Lab.
    'tim' => [
        'title' => 'Meet Our Team',
        'caption' => 'Information Retrieval',
        'tahun_ajaran' => '2025/2026',
        'photo' => 'images/struktur/tim-lab-ir.webp',
    ],

    // tagline = teks "Our ..." di pojok kanan atas foto; tagline_large = baris kedua memakai ukuran besar.
    'kepala' => [
        'position' => 'Kepala Lab',
        'name' => 'Dine Tiara Kusuma, S.T., M.Kom',
        'tagline' => 'Kalab',
        'tagline_large' => true,
        'photo' => 'images/struktur/dine-tiara-kusuma.webp',
    ],

    // Urutan per baris sesuai grid desain (kiri ke kanan, atas ke bawah).
    'pengurus' => [
        ['position' => 'Bendahara', 'name' => 'Hilda Maghfira Genansi', 'tagline' => 'Treasurer', 'photo' => 'images/struktur/hilda-maghfira-genansi.webp'],
        ['position' => 'Koor Lab', 'name' => 'Ahmad Zulfadli', 'tagline' => 'Koor', 'tagline_large' => true, 'photo' => 'images/struktur/ahmad-zulfadli.webp'],
        ['position' => 'Sekretaris', 'name' => 'Jahraini Saputri', 'tagline' => 'Secretary', 'photo' => 'images/struktur/jahraini-saputri.webp'],
        ['position' => 'Software 1', 'name' => 'Michael Christia Putra', 'tagline' => 'Software', 'photo' => 'images/struktur/michael-christia-putra.webp'],
        ['position' => 'Hardware 1', 'name' => 'Rafi Daniswara Putra W.', 'tagline' => 'Hardware', 'photo' => 'images/struktur/rafi-daniswara-putra-w.webp'],
        ['position' => 'Media', 'name' => 'Suci Dwi Aprilia', 'tagline' => 'Media', 'photo' => 'images/struktur/suci-dwi-aprilia.webp'],
        ['position' => 'Software 2', 'name' => 'Muh Bintang Putra Erfin', 'tagline' => 'Software', 'photo' => 'images/struktur/muh-bintang-putra-erfin.webp'],
        ['position' => 'Hardware 2', 'name' => 'Rama Dinantiar', 'tagline' => 'Hardware', 'photo' => 'images/struktur/rama-dinantiar.webp'],
        // Desain menulis "Our Invent" (terpotong); dilengkapi menjadi "Inventory".
        ['position' => 'Inventaris', 'name' => 'Zahra Windi Aulia', 'tagline' => 'Inventory', 'photo' => 'images/struktur/zahra-windi-aulia.webp'],
    ],

    // Staff baru di bawah pengurus (Figma: grup ALE, JEPE, JENNY 1, THALA, KAMEL, AZKA, AISYAH, DAVID
    // di bawah frame Struktur). Urutan per baris sesuai desain.
    'staff' => [
        'title' => 'Our New Staff',
        'members' => [
            ['position' => 'Staff', 'name' => 'Alesandra Firstya Putri', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/alesandra-firstya-putri.webp'],
            ['position' => 'Staff', 'name' => 'Naufal Rizky Jaya Putra', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/naufal-rizky-jaya-putra.webp'],
            ['position' => 'Staff', 'name' => 'Jenny Agustina Rahman', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/jenny-agustina-rahman.webp'],
            ['position' => 'Staff', 'name' => 'Shifa Athallah Muzakki', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/shifa-athallah-muzakki.webp'],
            ['position' => 'Staff', 'name' => 'Kamalia Kurniasari', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/kamalia-kurniasari.webp'],
            ['position' => 'Staff', 'name' => 'Azka Nazalla', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/azka-nazalla.webp'],
            ['position' => 'Staff', 'name' => 'Aisyah Nur Kusuma Wardani', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/aisyah-nur-kusuma-wardani.webp'],
            ['position' => 'Staff', 'name' => 'David Lie Agatha', 'tagline' => 'Staff', 'tagline_large' => true, 'photo' => 'images/struktur/david-lie-agatha.webp'],
        ],
    ],

];
