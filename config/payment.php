<?php

use App\Services\Payments\ManualPaymentGateway;

return [
    /*
     * Gateway provider and credentials are intentionally pending and will be
     * supplied by the project owner later. Until then orders use manual review.
     */
    'default' => env('PAYMENT_GATEWAY', 'manual'),

    'drivers' => [
        'manual' => ManualPaymentGateway::class,
    ],
];
