<?php

namespace App\Http\Controllers;

use App\Services\RegistrationNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Aktivasi akun lewat email (3 Des 2026, permintaan Pak Ivan).
 *
 *   GET  /aktivasi/{token}   halaman buat password (atau pesan link tidak berlaku / sudah aktif)
 *   POST /aktivasi/{token}   simpan password, akun aktif
 *   POST /aktivasi-ulang     kirim ulang link ke email (jawaban selalu sama, supaya email tidak bisa ditebak)
 *
 * Token di link = 64 karakter acak. Di database hanya disimpan SHA-256-nya,
 * jadi orang yang bisa membaca database pun tidak bisa memakai link-nya.
 */
class ActivationController extends Controller
{
    /** Buat token baru untuk pendaftaran $id. Token lama otomatis tidak berlaku. */
    public static function issueToken(int $id): string
    {
        $token = bin2hex(random_bytes(32));
        DB::select('CALL sp_reg_activation_set(?, ?, ?)', [
            $id, hash('sha256', $token), (int) config('registration.activation_hours', 24),
        ]);
        return $token;
    }

    protected function find(string $token)
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        $rows = DB::select('CALL sp_reg_activation_find(?)', [hash('sha256', $token)]);
        return $rows[0] ?? null;
    }

    public function show(string $token)
    {
        $r = $this->find($token);
        if (!$r) {
            return view('aktivasi.form', ['state' => 'invalid', 'token' => null, 'r' => null]);
        }
        if ((int) $r->is_expired) {
            return view('aktivasi.form', ['state' => 'expired', 'token' => null, 'r' => $r]);
        }
        return view('aktivasi.form', ['state' => 'form', 'token' => $token, 'r' => $r]);
    }

    public function store(Request $request, string $token)
    {
        $r = $this->find($token);
        if (!$r || (int) $r->is_expired) {
            return redirect('aktivasi/' . $token);
        }

        $request->validate([
            'password' => ['required', 'string', 'min:6', 'max:72', 'confirmed', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'],
        ], [
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.max'       => 'Kata sandi maksimal 72 karakter.',
            'password.confirmed' => 'Ulangi kata sandi belum sama.',
            'password.regex'     => 'Kata sandi harus berisi huruf dan angka.',
        ]);
        $pw = (string) $request->input('password');
        if (strcasecmp($pw, (string) $r->email) === 0 || strcasecmp($pw, strstr((string) $r->email, '@', true) ?: '') === 0) {
            return back()->withErrors(['password' => 'Kata sandi tidak boleh sama dengan email.']);
        }

        $pwHash = Hash::make($pw); // bcrypt, sama dengan login (Auth::guard('admin')->attempt) dan sp_login('password_reset')
        $ok = DB::select('CALL sp_reg_activation_complete(?, ?, ?)', [
            (int) $r->id_church_requests, hash('sha256', $token), $pwHash,
        ]);
        if (!(int) ($ok[0]->ok ?? 0)) {
            return redirect('aktivasi/' . $token);
        }

        // Buat akun login lewat SP dari Pak Ivan (REQUEST HANDOKO 10, 3 Des 2026)
        $siap = true;
        try {
            self::regUser($r, $pwHash);
        } catch (\Throwable $e) {
            $siap = false;
            Log::warning('aktivasi #' . $r->id_church_requests . ': sp_reg_user gagal: ' . $e->getMessage());
        }

        return view('aktivasi.form', ['state' => $siap ? 'done' : 'done_pending', 'token' => null, 'r' => $r]);
    }

    /**
     * CALL sp_reg_user('reg_user', hash1..hash4 (i1-i4), '' x6 (i5-i10),
     *                  id_registration (i11), nama (i12), No. HP (i13), alamat (i14),
     *                  username = email (i15), password hash (i16), '' x14 (i17-i30))
     * hash1..hash4 dibiarkan apa adanya sesuai arahan Pak Ivan ("yang lainnya biarkan saja dulu as-is").
     */
    public static function regUser($r, string $pwHash): void
    {
        $args = array_fill(0, 30, '');
        $args[0] = 'hash1'; $args[1] = 'hash2'; $args[2] = 'hash3'; $args[3] = 'hash4';
        $idField = (string) config('registration.reg_user_id_field', 'church_code');
        $args[10] = (string) ($idField === 'id' ? $r->id_church_requests : ($r->church_code ?? $r->id_church_requests));
        $args[11] = (string) $r->pic_name;
        $args[12] = (string) ($r->wa ?? '');
        $args[13] = (string) ($r->addresschurch ?? '');
        $args[14] = strtolower(trim((string) $r->email));
        $args[15] = $pwHash;
        $rows = DB::select('CALL sp_reg_user (?' . str_repeat(', ?', 30) . ')', array_merge(['reg_user'], $args));
        if (isset($rows[0]->message) && stripos((string) $rows[0]->message, 'success') === false && stripos((string) $rows[0]->message, 'berhasil') === false) {
            throw new \RuntimeException('sp_reg_user: ' . $rows[0]->message);
        }
    }

    public function resend(Request $request, RegistrationNotifier $notifier)
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $rows = DB::select('CALL sp_reg_activation_lookup_email(?)', [$email]);
            $r = $rows[0] ?? null;
            // Batasi: paling cepat 2 menit sekali per pendaftaran
            if ($r && (!$r->activation_sent_at || strtotime($r->activation_sent_at) < time() - 120)) {
                $token = self::issueToken((int) $r->id_church_requests);
                try {
                    $notifier->notifyUser([
                        'nama' => $r->pic_name, 'email' => $r->email, 'gereja' => $r->namechurch,
                        'paket' => $r->plan_code, 'church_code' => $r->church_code,
                        'activation_url' => url('aktivasi/' . $token),
                        'activation_hours' => (int) config('registration.activation_hours', 24),
                    ]);
                } catch (\Throwable $e) {
                    Log::error('aktivasi-ulang gagal kirim #' . $r->id_church_requests . ': ' . $e->getMessage());
                }
            }
        }
        return view('aktivasi.form', ['state' => 'resent', 'token' => null, 'r' => null, 'email' => $email]);
    }
}
