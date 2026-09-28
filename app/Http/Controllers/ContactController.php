<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Mail::to(config('lab.contact.mail_to'))->send(
            new ContactMessage($data['name'], $data['email'], $data['message'])
        );

        return redirect()->to(url()->previous().'#kontak')
            ->with('contact_status', 'Terima kasih, pesan kamu sudah terkirim. Kami akan membalas lewat email.');
    }
}
