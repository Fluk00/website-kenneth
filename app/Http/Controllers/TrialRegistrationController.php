<?php

namespace App\Http\Controllers;

use App\Services\RegistrationNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Pendaftaran gereja dari landing page (tombol "Setuju, Lanjut Daftar").
 *
 * POST /trial-register  (JSON, tanpa login, dibatasi throttle)
 *   200/201 {ok:true, church_code}
 *   409     {ok:false, message}  -> email / WA / gereja sudah terdaftar
 *   422     {ok:false, message}  -> data tidak lengkap
 *
 * Langkah sesuai permintaan Pak Ivan (2 Des 2026):
 *   1. Validasi supaya pendaftar / gereja yang sudah ada tidak dobel
 *   2. Buat instance (permintaan + Church Code standar)
 *   3. Kirim WA + email ke Pak Ivan, dan email konfirmasi ke pendaftar
 *      (halaman tidak menyebut WA; nomor WA hanya di .env)
 *
 * Tambahan 3 Des 2026 (aktivasi akun): tanpa password di form. Email ke pendaftar berisi
 * link aktivasi /aktivasi/{token}; di sana ia membuat password. Login memakai email.
 */
class TrialRegistrationController extends Controller
{
    /**
     * GET /trial-register : token CSRF untuk form Daftar di landing page (domain yang sama).
     * Landing page statis tidak bisa menyisipkan @csrf, jadi token diambil dulu lewat sini,
     * lalu POST mengirimnya di header X-CSRF-TOKEN. Tidak perlu mengubah VerifyCsrfToken.
     */
    public function token()
    {
        return response()->json([
            'token' => csrf_token(),
            'mode'  => (string) config('registration.activation_delivery', 'email'),
        ])->header('Cache-Control', 'no-store');
    }

    public function store(Request $request, RegistrationNotifier $notifier)
    {
        // Jebakan bot: field tersembunyi "website" harus kosong
        if (trim((string) $request->input('website', '')) !== '') {
            return response()->json(['ok' => true], 201);
        }

        $plans = config('registration.plans', ['basic', 'plus', 'pro', 'max']);
        $input = [
            'nama'    => trim((string) $request->input('nama', '')),
            'gereja'  => trim((string) $request->input('gereja', '')),
            'alamat'  => trim((string) $request->input('alamat', '')),
            'email'   => strtolower(trim((string) $request->input('email', ''))),
            'wa'      => self::normalizeWa((string) $request->input('wa', '')),
            'jemaat'  => trim((string) $request->input('jemaat', '')),
            'paket'   => strtolower(trim((string) $request->input('paket', 'plus'))),
            'setuju'  => $request->input('setuju'),
        ];

        $v = Validator::make($input, [
            'nama'   => 'required|string|max:120',
            'gereja' => 'required|string|max:150',
            'alamat' => 'required|string|max:255',
            'email'  => 'required|email|max:150',
            'wa'     => ['required', 'regex:/^62[0-9]{8,13}$/'],
            'jemaat' => 'nullable|string|max:30',
            'paket'  => 'required|in:' . implode(',', $plans),
            'setuju' => 'accepted',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'message' => 'Data belum lengkap atau tidak valid. Mohon periksa kembali formulir.'], 422);
        }

        // 1. Validasi duplikat
        $check = DB::select('CALL sp_reg_request_check(?, ?, ?, ?)', [
            $input['email'], $input['wa'], $input['gereja'], $input['alamat'],
        ]);
        $c = $check[0] ?? null;
        if ($c && ((int) $c->dup_email || (int) $c->dup_wa || (int) $c->dup_church)) {
            return response()->json([
                'ok' => false,
                'message' => 'Gereja atau email ini sudah terdaftar. Silakan masuk, atau hubungi kami lewat halaman Kontak.',
            ], 409);
        }

        // 2. Buat instance: simpan permintaan lalu beri Church Code
        try {
            $row = DB::select('CALL sp_reg_request_insert(?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                $input['gereja'], $input['alamat'], $input['nama'], $input['email'], $input['wa'],
                $input['jemaat'], $input['paket'], $request->ip(), substr((string) $request->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // UNIQUE email bisa bentrok bila dua permintaan masuk bersamaan
            Log::warning('trial-register insert gagal: ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => 'Gereja atau email ini sudah terdaftar.'], 409);
        }
        $id   = (int) ($row[0]->id_church_requests ?? 0);
        $code = self::churchCode((int) ($row[0]->seq ?? $id), $input['gereja']);
        DB::select('CALL sp_reg_request_set_code(?, ?)', [$id, $code]);

        // Token aktivasi: yang dikirim ke email token mentah, yang disimpan hanya SHA-256-nya
        $token = ActivationController::issueToken($id);

        // 3. Pemberitahuan (gagal kirim tidak menggagalkan pendaftaran)
        $data = $input + [
            'id' => $id, 'church_code' => $code, 'waktu' => date('d-m-Y H:i'),
            'activation_url' => url('aktivasi/' . $token),
            'activation_hours' => (int) config('registration.activation_hours', 24),
        ];
        try {
            if ($notifier->notifyOwner($data)) {
                DB::select('CALL sp_reg_request_notified(?, ?)', [$id, 'owner']);
            }
            // Mode 'screen': link tetap ditampilkan di layar. Email ke pendaftar dikirim juga
            // kalau SMTP inChurch sudah diisi (RegistrationSmtp), supaya halaman tidak menunggu SMTP kosong.
            $kirimEmail = config('registration.activation_delivery', 'email') !== 'screen' || \App\Services\RegistrationSmtp::ready();
            if ($kirimEmail && $notifier->notifyUser($data)) {
                DB::select('CALL sp_reg_request_notified(?, ?)', [$id, 'user']);
            }
        } catch (\Throwable $e) {
            Log::error('trial-register notifikasi gagal #' . $id . ': ' . $e->getMessage());
        }

        $res = ['ok' => true, 'church_code' => $code];
        if (config('registration.activation_delivery', 'email') === 'screen') {
            $res['activation_url'] = $data['activation_url']; // sementara, selama SMTP belum siap
        }
        return response()->json($res, 201);
    }

    /** 0812-3456 7890 / +62 812... / 812... -> 62812... */
    public static function normalizeWa(string $raw): string
    {
        $d = preg_replace('/\D+/', '', $raw);
        if (strpos($d, '0') === 0) {
            $d = '62' . substr($d, 1);
        } elseif (strpos($d, '8') === 0) {
            $d = '62' . $d;
        }
        return $d;
    }

    /** Church Code dari config('registration.church_code_format') */
    public static function churchCode(int $seq, string $churchName, ?int $time = null): string
    {
        $fmt  = config('registration.church_code_format', '{seq}_{timestamp}_{abbr}');
        $pad  = (int) config('registration.seq_pad', 3);
        $tsf  = config('registration.timestamp_format', 'ymd');
        $max  = (int) config('registration.abbr_max', 6);

        // Singkatan: akronim (GKI, HKBP) dipakai utuh, kata lain diambil huruf pertamanya.
        // Nama satu kata dipakai utuh (dipotong abbr_max).
        $words = array_values(array_filter(preg_split('/\s+/', trim(preg_replace('/[^A-Za-z0-9 ]+/', ' ', $churchName))), 'strlen'));
        $abbr = '';
        if (count($words) === 1) {
            $abbr = strtoupper($words[0]);
        } else {
            foreach ($words as $w) {
                $abbr .= (ctype_upper($w) && strlen($w) <= 5) ? $w : strtoupper($w[0]);
            }
        }
        $abbr = substr($abbr !== '' ? $abbr : 'GRJ', 0, $max);

        return strtr($fmt, [
            '{seq}'       => str_pad((string) $seq, $pad, '0', STR_PAD_LEFT),
            '{timestamp}' => date($tsf, $time ?? time()),
            '{abbr}'      => $abbr,
        ]);
    }
}
