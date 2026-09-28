<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'message' => 'Halo, saya ingin bertanya tentang open recruitment asisten.',
        ], $overrides);
    }

    public function test_valid_message_is_mailed_and_redirects_back_to_contact_section(): void
    {
        Mail::fake();
        config(['lab.contact.mail_to' => 'lab@example.com']);

        $response = $this->from('/belajar')->post(route('kontak.store'), $this->validData());

        $response->assertRedirect(url('/belajar').'#kontak');
        $response->assertSessionHas('contact_status');
        $response->assertSessionHasNoErrors();

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail) {
            return $mail->hasTo('lab@example.com')
                && $mail->hasReplyTo('budi@example.com')
                && $mail->senderName === 'Budi Santoso'
                && str_contains($mail->body, 'open recruitment');
        });
    }

    public function test_success_message_is_shown_after_redirect(): void
    {
        Mail::fake();

        $this->from('/')->followingRedirects()
            ->post(route('kontak.store'), $this->validData())
            ->assertOk()
            ->assertSee('pesan kamu sudah terkirim');
    }

    public function test_required_fields_are_validated(): void
    {
        Mail::fake();

        $response = $this->from('/struktur')->post(route('kontak.store'), [
            'name' => '',
            'email' => '',
            'message' => '',
        ]);

        $response->assertRedirect(url('/struktur').'#kontak');
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        Mail::assertNothingSent();
    }

    public function test_invalid_email_and_too_long_input_are_rejected(): void
    {
        Mail::fake();

        $response = $this->from('/')->post(route('kontak.store'), $this->validData([
            'name' => str_repeat('a', 101),
            'email' => 'bukan-email',
            'message' => str_repeat('b', 2001),
        ]));

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        Mail::assertNothingSent();
    }

    public function test_validation_errors_are_shown_under_fields(): void
    {
        Mail::fake();

        $this->from('/')->followingRedirects()
            ->post(route('kontak.store'), $this->validData(['email' => '']))
            ->assertOk()
            ->assertSee('Email wajib diisi.')
            ->assertSee('id="kontak-email-error"', false);
    }

    public function test_submissions_are_throttled_to_three_per_minute(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->from('/')->post(route('kontak.store'), $this->validData())
                ->assertSessionHasNoErrors();
        }

        $response = $this->from('/')->post(route('kontak.store'), $this->validData());

        $response->assertRedirect(url('/').'#kontak');
        $response->assertSessionHasErrors('contact');
        Mail::assertSentCount(3);
    }
}
