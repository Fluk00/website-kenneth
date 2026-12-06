<?php

namespace App\Services;

/**
 * Klien Midtrans tipis (tanpa paket tambahan) untuk Snap dan cek status.
 * Sandbox dipakai selama MIDTRANS_IS_PRODUCTION=false.
 */
class MidtransClient
{
    private function snapBase()
    {
        return config('billing.is_production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
    }

    private function apiBase()
    {
        return config('billing.is_production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    private function request($method, $url, array $body = null)
    {
        $ch = curl_init($url);
        $headers = ['Accept: application/json', 'Content-Type: application/json'];
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_USERPWD => config('billing.server_key') . ':',
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }
        $raw = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($raw === false) {
            throw new \RuntimeException('Midtrans tidak terjangkau: ' . $err);
        }
        $json = json_decode($raw, true);
        return is_array($json) ? $json : [];
    }

    /** Buat transaksi Snap untuk satu invoice. Mengembalikan ['token'=>..., 'redirect_url'=>...]. */
    public function createSnap($orderId, $grossAmount, $email, $description)
    {
        $res = $this->request('POST', $this->snapBase() . '/snap/v1/transactions', [
            'transaction_details' => ['order_id' => $orderId, 'gross_amount' => (int) $grossAmount],
            'customer_details' => ['email' => $email],
            'item_details' => [['id' => $orderId, 'price' => (int) $grossAmount, 'quantity' => 1, 'name' => substr($description, 0, 50)]],
        ]);
        if (empty($res['token'])) {
            throw new \RuntimeException('Gagal membuat transaksi Snap: ' . json_encode($res));
        }
        return $res;
    }

    /** Cek status resmi ke Midtrans; jangan percaya payload webhook saja. */
    public function status($orderId)
    {
        return $this->request('GET', $this->apiBase() . '/v2/' . rawurlencode($orderId) . '/status');
    }

    /** SHA512(order_id + status_code + gross_amount + server_key) */
    public function signature($orderId, $statusCode, $grossAmount)
    {
        return hash('sha512', $orderId . $statusCode . $grossAmount . config('billing.server_key'));
    }
}
