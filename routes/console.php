<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cek pengaturan SMTP: php artisan lab:test-mail (default ke CONTACT_MAIL_TO) atau lab:test-mail alamat@contoh.id
Artisan::command('lab:test-mail {to? : Alamat tujuan, default CONTACT_MAIL_TO}', function () {
    $to = $this->argument('to') ?: config('lab.contact.mail_to');
    $mailer = config('mail.default');

    $this->line("Mailer: {$mailer}".($mailer === 'smtp' ? ' ('.config('mail.mailers.smtp.host').':'.config('mail.mailers.smtp.port').')' : ''));
    $this->line('Dari  : '.config('mail.from.address'));
    $this->line("Ke    : {$to}");

    try {
        Mail::raw(
            'Email uji dari website '.config('lab.name').' ('.config('app.url').'). Kalau email ini sampai, pengaturan SMTP sudah benar.',
            fn ($message) => $message->to($to)->subject('Uji SMTP — '.config('lab.name')),
        );
    } catch (Throwable $e) {
        $this->error('Gagal mengirim: '.$e->getMessage());

        return 1;
    }

    $this->info($mailer === 'log'
        ? 'Terkirim ke log (MAIL_MAILER=log), lihat storage/logs/laravel.log.'
        : 'Terkirim. Cek kotak masuk (dan folder spam) alamat tujuan.');

    return 0;
})->purpose('Kirim email uji untuk memeriksa pengaturan SMTP');
