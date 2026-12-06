<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mendaftarkan SEMUA gereja yang sudah ada ke trial 90 hari (gereja lama ikut, sesuai keputusan meeting).
 *   php artisan billing:backfill --dry            lihat dulu, tidak mengubah apa pun
 *   php artisan billing:backfill --plan=basic     jalankan sungguhan (paket tujuan setelah trial)
 * Aman dijalankan ulang: gereja yang sudah punya langganan dilewati.
 * ASUMSI yang perlu dicek bersama Pak Handoko: nama tabel gereja, kolom id, dan kolom email.
 */
class BillingBackfill extends Command
{
    protected $signature = 'billing:backfill
        {--dry : hanya tampilkan, jangan ubah data}
        {--plan=basic : paket tujuan setelah trial (basic|plus|pro|max)}
        {--table=mst_church : tabel daftar gereja}
        {--id-column=id : kolom id gereja}
        {--email-column=email : kolom email gereja; kosongkan jika tidak ada}
        {--notify : kirim email selamat datang (default: tidak, agar tidak mengirim massal)}';
    protected $description = 'Daftarkan gereja yang sudah ada ke masa percobaan';

    public function handle(BillingService $billing)
    {
        $table = $this->option('table');
        $idCol = $this->option('id-column');
        $emailCol = $this->option('email-column');
        $plan = $this->option('plan');
        $dry = $this->option('dry');

        if (!DB::table('plans')->where('code', $plan)->exists()) {
            $this->error("Paket '{$plan}' tidak ada di tabel plans. Jalankan SQL/seeder paket dulu.");
            return 1;
        }
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $idCol)) {
            $this->error("Tabel '{$table}' atau kolom '{$idCol}' tidak ditemukan. Sesuaikan --table dan --id-column.");
            return 1;
        }
        $hasEmail = $emailCol !== '' && Schema::hasColumn($table, $emailCol);
        if ($emailCol !== '' && !$hasEmail) {
            $this->warn("Kolom email '{$emailCol}' tidak ada; email tagihan dikosongkan (isi nanti dari halaman Tagihan).");
        }

        $added = $skipped = $noEmail = 0;
        DB::table($table)->orderBy($idCol)->chunk(200, function ($rows) use ($billing, $idCol, $emailCol, $hasEmail, $plan, $dry, &$added, &$skipped, &$noEmail) {
            foreach ($rows as $r) {
                $id = $r->$idCol;
                if (DB::table('subscriptions')->where('id_church', $id)->exists()) {
                    $skipped++;
                    continue;
                }
                $email = $hasEmail && !empty($r->$emailCol) ? trim($r->$emailCol) : null;
                if (!$email) {
                    $noEmail++;
                }
                $this->line(($dry ? '[dry] ' : '') . "gereja {$id} -> trial, paket {$plan}, email " . ($email ?: '(kosong)'));
                if (!$dry) {
                    $billing->startTrial($id, $plan, $email, (bool) $this->option('notify'));
                }
                $added++;
            }
        });

        $this->info(($dry ? '[dry] ' : '') . "ditambahkan: {$added}, sudah ada (dilewati): {$skipped}, tanpa email: {$noEmail}");
        return 0;
    }
}
