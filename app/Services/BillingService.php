<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BillingService
{
    private $midtrans;

    public function __construct(MidtransClient $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    // ---------- Langganan ----------

    /** Mulai trial 90 hari untuk satu gereja (gereja lama juga ikut, sesuai keputusan). */
    public function startTrial($idChurch, $planCode, $email, $notify = true)
    {
        $existing = DB::table('subscriptions')->where('id_church', $idChurch)->first();
        if ($existing) {
            return $existing;
        }
        $now = Carbon::now();
        $id = DB::table('subscriptions')->insertGetId([
            'id_church' => $idChurch, 'plan_code' => $planCode, 'status' => 'trial',
            'trial_ends_at' => $now->copy()->addDays(config('billing.trial_days')),
            'billing_email' => $email, 'created_at' => $now, 'updated_at' => $now,
        ]);
        if ($notify) {
            $this->notify($idChurch, 'Selamat datang di inChurch',
                'Trial ' . config('billing.trial_days') . ' hari dimulai. Semua fitur Pro terbuka tanpa biaya.');
        }
        return DB::table('subscriptions')->find($id);
    }

    public function subscription($idChurch)
    {
        return DB::table('subscriptions')->where('id_church', $idChurch)->first();
    }

    /** Paket yang berlaku untuk hak akses: saat trial dipakai paket trial_plan. */
    public function effectivePlanCode($sub)
    {
        return $sub->status === 'trial' ? config('billing.trial_plan') : $sub->plan_code;
    }

    public function hasFeature($idChurch, $feature)
    {
        $sub = $this->subscription($idChurch);
        if (!$sub) {
            return true; // gereja yang belum didaftarkan ke billing: tidak dibatasi (masa migrasi)
        }
        $plan = DB::table('plans')->where('code', $this->effectivePlanCode($sub))->first();
        if (!$plan) {
            return false;
        }
        return DB::table('plan_features')->where('plan_id', $plan->id)->where('feature_key', $feature)->exists();
    }

    /**
     * ASUMSI yang perlu dicek: nama tabel dan kolom jemaat aktif.
     * Sesuaikan dengan skema database inChurch yang sebenarnya.
     */
    public function activeMembers($idChurch)
    {
        return (int) DB::table('chc_member')->where('id_church', $idChurch)->count();
    }

    public function estimate($idChurch)
    {
        $sub = $this->subscription($idChurch);
        $plan = DB::table('plans')->where('code', $sub->plan_code)->first();
        $members = $this->activeMembers($idChurch);
        $extra = max(0, $members - $plan->quota_members);
        return ['base' => (int) $plan->price, 'overage' => $extra * (int) $plan->overage_price, 'members' => $members, 'extra' => $extra];
    }

    // ---------- Invoice ----------

    public function issueInvoice($sub)
    {
        $est = $this->estimate($sub->id_church);
        $seq = DB::table('invoices')->count() + 1;
        $number = 'INV-' . date('Y') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);
        $total = $est['base'] + $est['overage'];
        $now = Carbon::now();

        $invoiceId = DB::table('invoices')->insertGetId([
            'id_church' => $sub->id_church, 'subscription_id' => $sub->id, 'number' => $number,
            'order_id' => $number, 'period_no' => $sub->period_no, 'base_amount' => $est['base'],
            'overage_amount' => $est['overage'], 'total' => $total, 'status' => 'unpaid',
            'issued_at' => $now, 'created_at' => $now, 'updated_at' => $now,
        ]);

        $snap = $this->midtrans->createSnap($number, $total, $sub->billing_email, 'inChurch periode ' . $sub->period_no);
        DB::table('invoices')->where('id', $invoiceId)->update([
            'snap_token' => $snap['token'], 'payment_url' => isset($snap['redirect_url']) ? $snap['redirect_url'] : null,
        ]);
        DB::table('subscriptions')->where('id', $sub->id)->update(['status' => 'invoiced', 'updated_at' => $now]);

        $this->notify($sub->id_church, 'Invoice ' . $number . ' terbit',
            'Total Rp' . number_format($total, 0, ',', '.') . ' untuk periode ' . $sub->period_no .
            '. Bayar hari ini lewat: ' . (isset($snap['redirect_url']) ? $snap['redirect_url'] : '(buka halaman Tagihan)'),
            'invoice', ['number' => $number, 'base' => $est['base'], 'overage' => $est['overage'], 'total' => $total,
                'pay_url' => isset($snap['redirect_url']) ? $snap['redirect_url'] : url('/billing')]);

        return DB::table('invoices')->find($invoiceId);
    }

    /** Dipanggil HANYA dari webhook yang sudah lolos verifikasi. Idempoten. */
    public function markPaid($invoice)
    {
        return DB::transaction(function () use ($invoice) {
            $locked = DB::table('invoices')->where('id', $invoice->id)->lockForUpdate()->first();
            if ($locked->status === 'paid') {
                return false; // notifikasi ganda
            }
            $now = Carbon::now();
            DB::table('invoices')->where('id', $locked->id)->update(['status' => 'paid', 'paid_at' => $now, 'updated_at' => $now]);
            $sub = DB::table('subscriptions')->where('id', $locked->subscription_id)->first();
            DB::table('subscriptions')->where('id', $sub->id)->update([
                'status' => 'active', 'period_no' => $sub->period_no + 1, 'period_start' => $now,
                'period_end' => $now->copy()->addDays(config('billing.period_days')), 'updated_at' => $now,
            ]);
            $this->notify($sub->id_church, 'Pembayaran diterima', 'Terima kasih. ' . $locked->number . ' lunas dan periode berikutnya aktif.',
                'paid', ['number' => $locked->number, 'total' => $locked->total,
                    'period_end' => $now->copy()->addDays(config('billing.period_days'))->format('d M Y')]);
            return true;
        });
    }

    // ---------- Pemberitahuan ----------

    /**
     * Catat ke tabel dan kirim email. $template = nama view di resources/views/emails/billing
     * (umum, trial_reminder, invoice, paid, restricted); $data = variabel untuk view itu.
     */
    public function notify($idChurch, $subject, $body, $template = 'umum', array $data = [])
    {
        $emailed = false;
        $sub = $this->subscription($idChurch);
        if ($sub && $sub->billing_email) {
            try {
                $vars = array_merge(['subject' => $subject, 'body' => $body], $data);
                Mail::send('emails.billing.' . $template, $vars, function ($m) use ($sub, $subject) {
                    $m->to($sub->billing_email)->subject($subject);
                });
                $emailed = true;
            } catch (\Exception $e) {
                $emailed = false; // tetap tercatat di tabel
            }
        }
        DB::table('billing_notifications')->insert([
            'id_church' => $idChurch, 'subject' => $subject, 'body' => $body,
            'emailed' => $emailed, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now(),
        ]);
    }
}
