<?php

return [
    'server_key'    => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    'trial_days'      => 90,
    'period_days'     => 30,
    'trial_plan'      => 'pro',     // selama trial semua fitur setara Pro
    'trial_reminders' => [30, 10, 2], // sisa hari yang memicu pengingat
    'owner_member_ids' => array_filter(array_map('intval', explode(',', env('BILLING_OWNER_IDS', '')))), // id_member pemilik platform
    'retention_days'  => 180,       // data disimpan 6 bulan setelah berhenti

    // Rute yang tetap boleh dipakai (POST) saat mode hanya-baca
    'readonly_allow'  => ['logout', 'billing*', 'export*'],
];
