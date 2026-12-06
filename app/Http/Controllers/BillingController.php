<?php

namespace App\Http\Controllers;

use App\Services\BillingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Halaman tagihan untuk admin gereja (/billing), ekspor data (/export/members),
 * dan panel pemilik platform (/owner/billing).
 * ASUMSI yang perlu dicek bersama Pak Handoko: id gereja ada di Auth::guard('admin')->user()->id_church
 * dan id_member pemilik diisi di .env  BILLING_OWNER_IDS=1,2
 */
class BillingController extends Controller
{
    private $billing;

    public function __construct(BillingService $billing)
    {
        $this->billing = $billing;
    }

    private function churchId()
    {
        $u = Auth::guard('admin')->user();
        return $u && isset($u->id_church) ? (int) $u->id_church : null;
    }

    private function isOwner()
    {
        $u = Auth::guard('admin')->user();
        return $u && in_array((int) $u->id_member, config('billing.owner_member_ids'), true);
    }

    // ---------- Admin gereja ----------

    public function index()
    {
        $idChurch = $this->churchId();
        if (!$idChurch) {
            abort(403);
        }
        $sub = $this->billing->subscription($idChurch);
        $plans = DB::table('plans')->orderBy('rank')->get();
        $data = ['sub' => $sub, 'plans' => $plans, 'client_key' => config('billing.client_key'),
                 'snap_js' => config('billing.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'];

        if ($sub) {
            $plan = $plans->firstWhere('code', $sub->plan_code);
            $data['plan'] = $plan;
            $data['estimate'] = $this->billing->estimate($idChurch);
            $data['trial_left'] = $sub->status === 'trial'
                ? max(0, Carbon::now()->diffInDays(Carbon::parse($sub->trial_ends_at), false)) : null;
            $data['invoices'] = DB::table('invoices')->where('id_church', $idChurch)->orderBy('id', 'desc')->limit(24)->get();
            $data['open_invoice'] = DB::table('invoices')->where('id_church', $idChurch)->where('status', 'unpaid')->orderBy('id', 'desc')->first();
        }
        return view('billing.index', $data);
    }

    /** Ganti paket berlaku mulai periode berikutnya (tidak ada prorata). */
    public function changePlan(Request $request)
    {
        $idChurch = $this->churchId();
        $plan = DB::table('plans')->where('code', $request->input('plan'))->first();
        $sub = $idChurch ? $this->billing->subscription($idChurch) : null;
        if (!$plan || !$sub) {
            return redirect('/billing')->with('error', 'Paket tidak dikenal.');
        }
        DB::table('subscriptions')->where('id', $sub->id)->update(['plan_code' => $plan->code, 'updated_at' => Carbon::now()]);
        return redirect('/billing')->with('success', 'Paket diubah ke ' . $plan->name . '. Berlaku untuk tagihan berikutnya.');
    }

    /**
     * Ekspor jemaat sebagai CSV. Tetap boleh saat mode hanya-baca (GET).
     * ASUMSI: tabel chc_member punya kolom id_church. Kolom sensitif dibuang di bawah.
     */
    public function exportMembers()
    {
        $idChurch = $this->churchId();
        if (!$idChurch) {
            abort(403);
        }
        $skip = ['password', 'remember_token', 'api_token', 'token'];
        $filename = 'jemaat_' . $idChurch . '_' . date('Ymd') . '.csv';

        return response()->streamDownload(function () use ($idChurch, $skip) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            $header = false;
            DB::table('chc_member')->where('id_church', $idChurch)->orderBy('id')->chunk(500, function ($rows) use ($out, &$header, $skip) {
                foreach ($rows as $row) {
                    $arr = array_diff_key((array) $row, array_flip($skip));
                    if (!$header) {
                        fputcsv($out, array_keys($arr));
                        $header = true;
                    }
                    fputcsv($out, array_map(function ($v) {
                        // cegah formula injection saat dibuka di Excel
                        return is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;
                    }, array_values($arr)));
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ---------- Pemilik platform ----------

    public function owner()
    {
        if (!$this->isOwner()) {
            abort(403);
        }
        $rows = DB::table('subscriptions')->leftJoin('plans', 'plans.code', '=', 'subscriptions.plan_code')
            ->select('subscriptions.*', 'plans.name as plan_name', 'plans.price')->orderBy('subscriptions.id_church')->get();

        $counts = ['trial' => 0, 'active' => 0, 'invoiced' => 0, 'readonly' => 0, 'cancelled' => 0];
        $mrr = 0;
        foreach ($rows as $r) {
            if (isset($counts[$r->status])) {
                $counts[$r->status]++;
            }
            if (in_array($r->status, ['active', 'invoiced'], true)) {
                $mrr += (int) $r->price;
            }
        }
        $revenue = DB::table('invoices')->where('status', 'paid')
            ->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as bulan, SUM(total) as jumlah, COUNT(*) as n")
            ->groupBy('bulan')->orderBy('bulan', 'desc')->limit(12)->get();
        $unpaid = DB::table('invoices')->where('status', 'unpaid')->sum('total');

        return view('billing.owner', compact('rows', 'counts', 'mrr', 'revenue', 'unpaid'));
    }
}
