<?php

/*
 * Data statis Lab IR yang dipakai bersama oleh layout publik.
 * Ganti nilainya di sini (atau di .env), bukan di Blade.
 */

return [

    'name' => 'Laboratorium Information Retrieval',

    // Tombol Login di navbar publik membuka project teman (sistem terpisah).
    'external_login_url' => env('EXTERNAL_LOGIN_URL', '#'),

    'contact' => [
        // Alamat tujuan pesan form Contact Us.
        'mail_to' => env('CONTACT_MAIL_TO', 'labsimpel@itpln.ac.id'),

        // Email yang ditampilkan di footer.
        'email' => 'labsimpel@itpln.ac.id',

        'address' => [
            'Institut Teknologi PLN, Duri Kosambi,',
            'Cengkareng, Jakarta Barat',
        ],

        // Embed Google Maps tanpa API key (t=k: citra satelit seperti di desain).
        'maps_embed_url' => 'https://maps.google.com/maps?q='.urlencode('Institut Teknologi PLN, Duri Kosambi, Cengkareng, Jakarta Barat').'&t=k&z=18&output=embed',
    ],

    // Akun admin yang dibuat/diperbarui AdminSeeder.
    'admin' => [
        'name' => 'Admin Lab IR',
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Tautan media sosial di footer. Tambahkan kunci baru di sini dan di components/footer.blade.php
    // (mis. 'youtube') kalau akunnya sudah ada.
    'social' => [
        'instagram' => 'https://www.instagram.com/informationretrievallab_itpln/',
        'linkedin' => 'https://www.linkedin.com/in/information-retrieval-laboratory-11483b424/',
    ],

];
