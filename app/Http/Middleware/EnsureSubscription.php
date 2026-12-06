<?php

namespace App\Http\Middleware;

use App\Services\BillingService;
use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Pemakaian di route:  ->middleware('subscription')            mode hanya-baca saat belum bayar
 *                      ->middleware('subscription:ai')         plus gerbang fitur paket
 */
class EnsureSubscription
{
    private $billing;

    public function __construct(BillingService $billing)
    {
        $this->billing = $billing;
    }

    public function handle($request, Closure $next, $feature = null)
    {
        $idChurch = $this->churchId();
        if (!$idChurch) {
            return $next($request);
        }
        $sub = $this->billing->subscription($idChurch);
        if (!$sub) {
            return $next($request); // belum didaftarkan ke billing
        }

        if ($sub->status === 'readonly' || $sub->status === 'cancelled') {
            $isRead = in_array($request->method(), ['GET', 'HEAD', 'OPTIONS']);
            if (!$isRead && !$this->allowed($request)) {
                return $this->deny($request, 'Akun dalam mode hanya-baca karena pembayaran belum terverifikasi. Bayar invoice untuk membuka kembali.');
            }
        }

        if ($feature && !$this->billing->hasFeature($idChurch, $feature)) {
            return $this->deny($request, 'Fitur ini tidak tersedia di paket Anda. Silakan naik paket.');
        }

        return $next($request);
    }

    /** ASUMSI: id gereja ada di user admin yang login. Sesuaikan dengan struktur sebenarnya. */
    private function churchId()
    {
        $u = Auth::guard('admin')->user();
        return $u && isset($u->id_church) ? (int) $u->id_church : null;
    }

    private function allowed($request)
    {
        foreach (config('billing.readonly_allow') as $pat) {
            if ($request->is($pat) || $request->is($pat . '/*')) {
                return true;
            }
        }
        return false;
    }

    private function deny($request, $msg)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $msg], 403);
        }
        return redirect()->back()->with('error', $msg);
    }
}
