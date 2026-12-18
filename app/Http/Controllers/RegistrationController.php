<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationConfirmation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    private const TICKET_PRICE = 250000;

    public function __invoke(Request $request): RedirectResponse
    {
        $registration = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'quantity' => ['required', 'integer', 'between:1,4'],
        ]);

        $quantity = (int) $registration['quantity'];

        // 1. Cek stok di Supabase
        $response = Http::withHeaders([
            'apikey' => config('services.supabase.key'),
            'Authorization' => 'Bearer ' . config('services.supabase.key'),
        ])->get(config('services.supabase.url') . '/rest/v1/concert_tickets?id=eq.1&select=stock');

        $ticket = $response->json()[0] ?? null;

        if (!$ticket || $ticket['stock'] < $quantity) {
            return back()->withErrors(['quantity' => 'Maaf, stok tiket tidak mencukupi.']);
        }

        // 2. Simpan pendaftaran ke Supabase
        Http::withHeaders([
            'apikey' => config('services.supabase.key'),
            'Authorization' => 'Bearer ' . config('services.supabase.key'),
            'Content-Type' => 'application/json',
            'Prefer' => 'return=minimal',
        ])->post(config('services.supabase.url') . '/rest/v1/pendaftar', [
            'full_name' => $registration['full_name'],
            'email' => $registration['email'],
            'phone' => $registration['phone'],
            'quantity' => $quantity,
        ]);

        // 3. Update stok (kurangi)
        Http::withHeaders([
            'apikey' => config('services.supabase.key'),
            'Authorization' => 'Bearer ' . config('services.supabase.key'),
            'Content-Type' => 'application/json',
        ])->patch(config('services.supabase.url') . '/rest/v1/concert_tickets?id=eq.1', [
            'stock' => $ticket['stock'] - $quantity,
        ]);

        // 4. Kirim email (try-catch agar tidak mematikan flow jika SMTP error)
        try {
            Mail::to($registration['email'])->send(new RegistrationConfirmation(
                fullName: $registration['full_name'],
                phone: $registration['phone'],
                quantity: $quantity,
                totalPrice: $quantity * self::TICKET_PRICE,
            ));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email pendaftaran: ' . $e->getMessage());
        }

        return redirect()
            ->route('home')
            ->with('success', 'Pendaftaran berhasil! Konfirmasi tiket telah dikirim ke email kamu.');
    }
}
