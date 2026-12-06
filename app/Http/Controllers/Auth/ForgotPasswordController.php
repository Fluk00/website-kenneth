<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\RegistrationSmtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

/**
 * Lupa kata sandi (4 Des 2026).
 * Dulu: email diisi -> form kata sandi baru langsung tampil (siapa pun bisa mengganti sandi akun orang lain).
 * Sekarang: link atur ulang (bertanda tangan, berlaku 60 menit, sekali pakai) dikirim ke email pemilik akun.
 */
class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails; // tetap ada untuk rute bawaan Auth::routes()

    const LINK_MINUTES = 60;

    public function forget(Request $request)
    {
        $request->validate(
            ['emails' => 'required|email|max:150'],
            ['emails.required' => 'Masukkan email akun Anda.', 'emails.email' => 'Format email tidak valid.']
        );
        $email = strtolower(trim((string) $request->input('emails')));

        try {
            $rows = DB::select("CALL sp_login ('password_forgot','','','','','','','','','','','',?,'','','','','','','','','','','','','','','','','','')", [$email]);
            $id = isset($rows[0]) ? ($rows[0]->id_member ?? null) : null;
            if ($id) {
                $user = Auth::guard('admin')->getProvider()->retrieveById($id);
                if ($user && !empty($user->password)) {
                    $url = URL::temporarySignedRoute('sandi.atur', now()->addMinutes(self::LINK_MINUTES), [
                        'm' => $id,
                        'f' => self::fingerprint($user->password),
                    ]);
                    $nama = trim((string) ($user->namemember ?? ''));
                    RegistrationSmtp::mailer()->send('emails.password.reset', ['url' => $url, 'nama' => $nama, 'menit' => self::LINK_MINUTES], function ($m) use ($email, $nama) {
                        $m->from(RegistrationSmtp::FROM_ADDRESS, RegistrationSmtp::FROM_NAME)
                          ->to($email, $nama !== '' ? $nama : null)
                          ->subject('Atur ulang kata sandi inChurch');
                    });
                }
            }
        } catch (\Throwable $e) {
            Log::error('lupa sandi gagal: ' . $e->getMessage());
        }

        // Jawaban selalu sama, supaya tidak bisa dipakai menebak email yang terdaftar
        return view('auth.result-reset-password', ['sent' => $email]);
    }

    /** Sidik kata sandi lama: link otomatis tidak berlaku lagi begitu kata sandi diganti. */
    public static function fingerprint(string $hash): string
    {
        return substr(hash('sha256', $hash), 0, 24);
    }
}
