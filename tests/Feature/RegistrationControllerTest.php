<?php

use App\Mail\RegistrationConfirmation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    config([
        'services.supabase.url' => 'https://mock.supabase.co',
        'services.supabase.key' => 'mock-key',
    ]);
});

it('sends a confirmation email to a valid registrant', function () {
    Mail::fake();
    Http::fake([
        '*/rest/v1/concert_tickets?id=eq.1&select=stock' => Http::response([['stock' => 10]], 200),
        '*/rest/v1/pendaftar' => Http::response([], 201),
        '*/rest/v1/concert_tickets?id=eq.1' => Http::response([], 200),
    ]);

    $response = $this->followingRedirects()->post(route('registrations.store'), [
        'full_name' => 'Nadia Putri',
        'email' => 'nadia@example.com',
        'phone' => '08123456789',
        'quantity' => '2',
    ]);

    $response->assertOk();
    $response->assertSee('Pendaftaran berhasil!');
    $response->assertSee('Detail tiket telah dikirim ke emailmu.');

    Mail::assertSent(
        RegistrationConfirmation::class,
        fn (RegistrationConfirmation $mail): bool => $mail->hasTo('nadia@example.com')
            && $mail->fullName === 'Nadia Putri'
            && $mail->quantity === 2
            && $mail->totalPrice === 500000,
    );
});

it('does not send a confirmation email when registration data is invalid', function () {
    Mail::fake();
    Http::fake();

    $response = $this->followingRedirects()->post(route('registrations.store'), [
        'full_name' => 'Nadia Putri',
        'email' => 'not-an-email',
        'phone' => '08123456789',
        'quantity' => '5',
    ]);

    $response->assertSee('role="alert"', false);
    $response->assertDontSee('registration-success');

    Mail::assertNothingSent();
});
