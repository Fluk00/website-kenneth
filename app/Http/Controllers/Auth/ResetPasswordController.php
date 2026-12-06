<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\Providers\RouteServiceProvider;

/**
 * Atur ulang kata sandi lewat link dari email (4 Des 2026).
 * Link lama /passwordreset?id_member=... tidak berlaku lagi.
 */
class ResetPasswordController extends Controller
{
    use ResetsPasswords; // tetap ada untuk rute bawaan Auth::routes()

    protected $redirectTo = RouteServiceProvider::HOME;

    /** Akun dari link yang sah, atau null. */
    protected function akunDariLink(Request $request)
    {
        if (!$request->hasValidSignature()) {
            return null;
        }
        $id = (string) $request->query('m', '');
        $user = $id !== '' ? Auth::guard('admin')->getProvider()->retrieveById($id) : null;
        if (!$user || empty($user->password)) {
            return null;
        }
        $ok = hash_equals(ForgotPasswordController::fingerprint($user->password), (string) $request->query('f', ''));
        return $ok ? $user : null;
    }

    public function getForm(Request $request)
    {
        if (!$request->has('signature')) {
            return redirect('/passwordforgot');
        }
        $user = $this->akunDariLink($request);
        if (!$user) {
            return view('auth.reset-password', ['invalid' => true]);
        }
        return view('auth.reset-password', ['invalid' => false, 'nama' => trim((string) ($user->namemember ?? ''))]);
    }

    public function resetPassword(Request $request)
    {
        $user = $this->akunDariLink($request);
        if (!$user) {
            return view('auth.reset-password', ['invalid' => true]);
        }
        $request->validate([
            'newpass' => ['required', 'string', 'min:6', 'max:72', 'confirmed', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'],
        ], [
            'newpass.required'  => 'Masukkan kata sandi baru.',
            'newpass.min'       => 'Kata sandi minimal 6 karakter.',
            'newpass.max'       => 'Kata sandi maksimal 72 karakter.',
            'newpass.confirmed' => 'Ulangi kata sandi belum sama.',
            'newpass.regex'     => 'Kata sandi harus berisi huruf dan angka.',
        ]);

        try {
            $rows = DB::select("CALL sp_login ('password_reset','','','','','','','','','','',?,?,'','','','','','','','','','','','','','','','','','')", [
                (string) $user->getAuthIdentifier(), Hash::make((string) $request->input('newpass')),
            ]);
            $pesan = isset($rows[0]) ? (string) ($rows[0]->message ?? '') : '';
            $berhasil = stripos($pesan, 'succes') !== false;
        } catch (\Throwable $e) {
            Log::error('atur ulang sandi gagal: ' . $e->getMessage());
            $berhasil = false;
        }
        return view('auth.result-reset-password', $berhasil ? ['success' => true] : ['failed' => true]);
    }

    public function result()
    {
        return redirect('/login');
    }
}
