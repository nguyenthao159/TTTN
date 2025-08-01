<?php

return [
    // Cấu hình MoMo
    'momo' => [
        'partner_code' => env('MOMO_PARTNER_CODE', 'MOMO'),
        'access_key' => env('MOMO_ACCESS_KEY', ''),
        'secret_key' => env('MOMO_SECRET_KEY', ''),
        'endpoint' => env('MOMO_ENDPOINT', 'https://test-payment.momo.vn/v2/gateway/api/create'),
    ],

    // Cấu hình VNPay
    'vnpay' => [
        'tmn_code' => env('VNPAY_TMN_CODE', ''),
        'hash_secret' => env('VNPAY_HASH_SECRET', ''),
        'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),
    ],

    // Cấu hình chuyển khoản ngân hàng
    'bank_transfer' => [
        'banks' => [
            [
                'name' => 'Vietcombank',
                'code' => 'VCB',
                'account_number' => '1234567890',
                'account_name' => 'NGUYEN VAN A',
                'branch' => 'Chi nhánh Hà Nội'
            ],
            [
                'name' => 'Techcombank',
                'code' => 'TCB',
                'account_number' => '0987654321',
                'account_name' => 'NGUYEN VAN A',
                'branch' => 'Chi nhánh TP.HCM'
            ],
            [
                'name' => 'BIDV',
                'code' => 'BIDV',
                'account_number' => '1122334455',
                'account_name' => 'NGUYEN VAN A',
                'branch' => 'Chi nhánh Đà Nẵng'
            ]
        ]
    ],

    // Cấu hình chung
    'currency' => 'VND',
    'timeout' => 15, // phút
];
