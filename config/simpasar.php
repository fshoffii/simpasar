<?php

return [
    // Jatuh tempo SKRD (hari sejak terbit).
    'skrd_jatuh_tempo_hari' => (int) env('SKRD_JATUH_TEMPO_HARI', 7),

    'qris' => [
        'driver' => env('QRIS_DRIVER', 'fake'),          // fake | midtrans
        'webhook_secret' => env('QRIS_WEBHOOK_SECRET'),  // hanya untuk driver fake (HMAC-SHA256)
        'expiry_menit' => (int) env('QRIS_EXPIRY_MENIT', 30),

        // Midtrans Snap / Core API.
        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        ],
    ],

    // Masa berlaku tautan atur ulang kata sandi (menit).
    'reset_sandi_menit' => (int) env('RESET_SANDI_MENIT', 60),

    'roles' => ['pedagang', 'admin', 'super_admin'],
];
