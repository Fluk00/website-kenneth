<?php

namespace App\Http\Controllers;

use App\Services\BillingService;
use App\Services\MidtransClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Endpoint notifikasi Midtrans. Aturan inti pemilik: langganan lanjut
 * HANYA jika pembayaran terverifikasi lewat webhook ini.
 * Langkah: cek signature -> cocokkan invoice dan jumlah -> cek status ke API Midtrans -> tandai lunas (idempoten).
 */
class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransClient $midtrans, BillingService $billing)
    {
        $p = $request->all();
        $orderId = isset($p['order_id']) ? (string) $p['order_id'] : '';
        $statusCode = isset($p['status_code']) ? (string) $p['status_code'] : '';
        $gross = isset($p['gross_amount']) ? (string) $p['gross_amount'] : '';
        $sent = isset($p['signature_key']) ? (string) $p['signature_key'] : '';
        $tx = isset($p['transaction_status']) ? (string) $p['transaction_status'] : '';

        $valid = $sent !== '' && hash_equals($midtrans->signature($orderId, $statusCode, $gross), $sent);
        $logId = DB::table('webhook_logs')->insertGetId([
            'order_id' => $orderId, 'transaction_status' => $tx, 'signature_valid' => $valid,
            'payload' => json_encode($p), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $done = function ($result, $http = 200) use ($logId) {
            DB::table('webhook_logs')->where('id', $logId)->update(['result' => $result, 'updated_at' => now()]);
            return response()->json(['result' => $result], $http);
        };

        if (!$valid) {
            return $done('rejected_bad_signature', 403);
        }

        $invoice = DB::table('invoices')->where('order_id', $orderId)->first();
        if (!$invoice) {
            return $done('ignored_unknown_order');
        }
        // jumlah harus sama dengan invoice (Midtrans mengirim "199000.00")
        if ((int) round((float) $gross) !== (int) $invoice->total) {
            return $done('rejected_amount_mismatch', 400);
        }

        // jangan percaya payload: tanya langsung ke Midtrans
        $official = $midtrans->status($orderId);
        $offStatus = isset($official['transaction_status']) ? $official['transaction_status'] : '';
        $fraud = isset($official['fraud_status']) ? $official['fraud_status'] : null;

        DB::table('payments')->insert([
            'invoice_id' => $invoice->id, 'order_id' => $orderId,
            'payment_type' => isset($official['payment_type']) ? $official['payment_type'] : null,
            'transaction_status' => $offStatus ?: $tx, 'fraud_status' => $fraud,
            'gross_amount' => $gross, 'raw' => json_encode($official), 'created_at' => now(), 'updated_at' => now(),
        ]);

        $paid = ($offStatus === 'settlement') || ($offStatus === 'capture' && ($fraud === 'accept' || $fraud === null));
        if (!$paid) {
            return $done('ignored_status_' . ($offStatus ?: 'unknown'));
        }

        $changed = $billing->markPaid($invoice);
        return $done($changed ? 'paid' : 'duplicate_ignored');
    }
}
