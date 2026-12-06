<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Dijalankan harian oleh scheduler:  php artisan billing:run
 * 1) pengingat trial  2) trial selesai -> periode 1  3) akhir periode -> terbit invoice
 * 4) invoice belum lunas 1 hari -> mode hanya-baca (tanpa masa tenggang)
 */
class BillingRun extends Command
{
    protected $signature = 'billing:run {--dry : hanya tampilkan, jangan ubah data}';
    protected $description = 'Proses harian langganan: trial, invoice, pembatasan akses';

    public function handle(BillingService $billing)
    {
        $now = Carbon::now();
        $dry = $this->option('dry');

        // 1) pengingat trial
        $reminders = config('billing.trial_reminders'); // contoh [30,10,2]
        foreach (DB::table('subscriptions')->where('status', 'trial')->get() as $s) {
            $left = $now->diffInDays(Carbon::parse($s->trial_ends_at), false);
            $idx = (int) $s->trial_reminders_sent;
            if ($idx < count($reminders) && $left <= $reminders[$idx]) {
                $this->line("[pengingat] gereja {$s->id_church}: sisa trial {$left} hari");
                if (!$dry) {
                    $billing->notify($s->id_church, 'Trial berakhir ' . $left . ' hari lagi',
                        'Pilih paket Anda. Tidak ada biaya sebelum trial selesai.',
                        'trial_reminder', ['days_left' => $left, 'trial_end' => Carbon::parse($s->trial_ends_at)->format('d M Y')]);
                    DB::table('subscriptions')->where('id', $s->id)->update(['trial_reminders_sent' => $idx + 1]);
                }
            }
        }

        // 2) trial selesai -> periode berbayar pertama
        foreach (DB::table('subscriptions')->where('status', 'trial')->where('trial_ends_at', '<=', $now)->get() as $s) {
            $this->line("[trial selesai] gereja {$s->id_church}");
            if (!$dry) {
                DB::table('subscriptions')->where('id', $s->id)->update([
                    'status' => 'active', 'period_no' => 1, 'period_start' => $s->trial_ends_at,
                    'period_end' => Carbon::parse($s->trial_ends_at)->addDays(config('billing.period_days')), 'updated_at' => $now,
                ]);
                $billing->notify($s->id_church, 'Trial selesai', 'Periode berbayar pertama dimulai; tagihan terbit di akhir periode.');
            }
        }

        // 3) akhir periode -> terbit invoice
        foreach (DB::table('subscriptions')->where('status', 'active')->where('period_end', '<=', $now)->get() as $s) {
            $this->line("[invoice] gereja {$s->id_church} periode {$s->period_no}");
            if (!$dry) {
                try {
                    $billing->issueInvoice($s);
                } catch (\Exception $e) {
                    $this->error('Gagal menerbitkan invoice gereja ' . $s->id_church . ': ' . $e->getMessage());
                }
            }
        }

        // 4) invoice belum lunas lewat 1 hari -> hanya-baca
        $cut = $now->copy()->subDay();
        $overdue = DB::table('subscriptions')
            ->join('invoices', 'invoices.subscription_id', '=', 'subscriptions.id')
            ->where('subscriptions.status', 'invoiced')->where('invoices.status', 'unpaid')
            ->where('invoices.issued_at', '<=', $cut)->select('subscriptions.*')->get();
        foreach ($overdue as $s) {
            $this->line("[hanya-baca] gereja {$s->id_church}");
            if (!$dry) {
                DB::table('subscriptions')->where('id', $s->id)->update(['status' => 'readonly', 'updated_at' => $now]);
                $billing->notify($s->id_church, 'Akses dibatasi',
                    'Pembayaran belum terverifikasi. Akun masuk mode hanya-baca; data aman dan bisa diekspor.',
                    'restricted', ['number' => DB::table('invoices')->where('subscription_id', $s->id)->where('status', 'unpaid')->orderBy('id', 'desc')->value('number')]);
            }
        }

        $this->info('billing:run selesai' . ($dry ? ' (dry run)' : ''));
    }
}
