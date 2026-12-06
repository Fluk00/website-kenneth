<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Pemberitahuan pendaftaran gereja baru.
 *  - notifyOwner: email + WA ke Pak Ivan (alamat & nomor dari .env)
 *  - notifyUser : email konfirmasi ke pendaftar (tanpa menyebut WA)
 */
class RegistrationNotifier
{
    public function notifyOwner(array $d): bool
    {
        $sent = false;
        $subject = 'Pendaftaran gereja baru: ' . $d['gereja'] . ' (' . $d['church_code'] . ')';

        $to = config('registration.owner_email');
        if ($to) {
            RegistrationSmtp::mailer()->send('emails.registration.owner', ['d' => $d], function ($m) use ($to, $subject) {
                $m->from(RegistrationSmtp::FROM_ADDRESS, RegistrationSmtp::FROM_NAME)
                  ->to($to)->subject($subject);
            });
            $sent = true;
        }

        $wa = config('registration.owner_wa');
        if ($wa && $this->sendWa($wa, $this->ownerWaText($d))) {
            $sent = true;
        }
        return $sent;
    }

    public function notifyUser(array $d): bool
    {
        if (empty($d['email'])) {
            return false;
        }
        // Sejak 3 Des 2026: email ke pendaftar berisi link aktivasi untuk membuat password
        RegistrationSmtp::mailer()->send('emails.registration.activation', ['d' => $d], function ($m) use ($d) {
            $m->from(RegistrationSmtp::FROM_ADDRESS, RegistrationSmtp::FROM_NAME)
              ->to($d['email'], $d['nama'])->subject('Aktifkan akun inChurch Anda: ' . $d['gereja']);
        });
        return true;
    }

    protected function ownerWaText(array $d): string
    {
        return "Pendaftaran gereja baru inChurch\n"
            . "Kode: {$d['church_code']}\n"
            . "Gereja: {$d['gereja']}\n"
            . "Alamat: {$d['alamat']}\n"
            . "PIC: {$d['nama']}\n"
            . "Email: {$d['email']}\n"
            . "WA: {$d['wa']}\n"
            . "Paket: " . strtoupper($d['paket'])
            . (!empty($d['jemaat']) ? "\nPerkiraan jemaat: {$d['jemaat']}" : '')
            . "\nWaktu: {$d['waktu']}";
    }

    /** Kirim WA lewat gateway HTTP generik (Fonnte/Wablas/dll). */
    protected function sendWa(string $to, string $text): bool
    {
        $g = config('registration.wa_gateway', []);
        if (empty($g['url']) || empty($g['token'])) {
            Log::info('trial-register: WA gateway belum diatur, WA ke pemilik dilewati');
            return false;
        }
        $payload = http_build_query([$g['field_to'] => $to, $g['field_text'] => $text]);
        $ctx = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => $g['auth_header'] . ': ' . $g['token'] . "\r\n"
                       . "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $payload,
            'timeout' => 10,
            'ignore_errors' => true,
        ]]);
        $res = @file_get_contents($g['url'], false, $ctx);
        $code = 0;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $code = (int) $m[1];
        }
        if ($res === false || $code >= 400) {
            Log::warning('trial-register: kirim WA gagal (HTTP ' . $code . ')');
            return false;
        }
        return true;
    }
}
