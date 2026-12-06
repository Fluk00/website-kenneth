<?php

/*
|--------------------------------------------------------------------------
| Pendaftaran gereja dari landing page (Setuju, Lanjut Daftar)
|--------------------------------------------------------------------------
| Semua nilai rahasia (email & WA Pak Ivan, token WA gateway) ada di .env,
| tidak pernah dikirim ke browser.
*/

return [

    // Paket yang boleh dipilih di form Daftar (kode = bill_plans.code)
    'plans' => ['basic', 'plus', 'pro', 'max'],

    /*
    | Format Church Code (DISETUJUI Pak Ivan, 2 Des 2026):
    |   urutan_tanggal daftar_singkatan nama gereja
    | Placeholder:
    |   {seq}       nomor urut permintaan, 3 digit (seq_pad)
    |   {timestamp} tanggal daftar, format yymmdd (timestamp_format)
    |   {abbr}      singkatan nama gereja (huruf pertama tiap kata, maks abbr_max huruf)
    | Contoh hasil: 007_261202_GKIKS
    */
    'church_code_format' => env('REG_CHURCH_CODE_FORMAT', '{seq}_{timestamp}_{abbr}'),
    'seq_pad'            => 3,
    'timestamp_format'   => 'ymd',
    'abbr_max'           => 6,

    // Pengirim semua email pendaftaran (keputusan Pak Ivan)
    'mail_from' => [
        'address' => env('REG_MAIL_FROM', 'cc@integrated.church'),
        'name'    => env('REG_MAIL_FROM_NAME', 'inChurch Notification'),
    ],

    // Penerima pemberitahuan pendaftaran baru (Pak Ivan)
    'owner_email' => env('REG_OWNER_EMAIL', ''),
    'owner_wa'    => env('REG_OWNER_WA', ''),      // contoh 62818xxxxxxx, hanya di server

    // WA gateway (pilih penyedia: Fonnte / Wablas / Qontak / lainnya).
    // Kosongkan REG_WA_GATEWAY_URL kalau belum ada: pengiriman WA dilewati, email tetap jalan.
    'wa_gateway' => [
        'url'         => env('REG_WA_GATEWAY_URL', ''),     // contoh https://api.fonnte.com/send
        'token'       => env('REG_WA_GATEWAY_TOKEN', ''),
        'auth_header' => env('REG_WA_GATEWAY_AUTH_HEADER', 'Authorization'),
        'field_to'    => env('REG_WA_GATEWAY_FIELD_TO', 'target'),
        'field_text'  => env('REG_WA_GATEWAY_FIELD_TEXT', 'message'),
    ],

    // Aktivasi akun lewat email (3 Des 2026): link berlaku sekian jam, bisa dikirim ulang
    'activation_hours' => (int) env('REG_ACTIVATION_HOURS', 24),

    // Cara link aktivasi sampai ke pendaftar:
    //   'email'  : dikirim lewat email (butuh SMTP)
    //   'screen' : SEMENTARA, selama SMTP belum siap: link ditampilkan di halaman Daftar setelah submit
    //              (email tetap dicoba dikirim). Ganti ke 'email' begitu SMTP siap.
    'activation_delivery' => env('REG_ACTIVATION_DELIVERY', 'screen'),

    // Nilai id_registration (parameter 11) untuk sp_reg_user: 'church_code' (mis. 007_261202_GKIKS) atau 'id'
    'reg_user_id_field' => env('REG_USER_ID_FIELD', 'church_code'),

    // Link yang dicantumkan di email ke pendaftar
    'login_url' => env('REG_LOGIN_URL', 'https://integrated.church/develop/v7/integrated/login'),
];
