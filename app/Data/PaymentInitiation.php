<?php

namespace App\Data;

use App\Models\Payment;

readonly class PaymentInitiation
{
    public function __construct(
        public Payment $payment,
        public ?string $redirectUrl = null,
    ) {}
}
