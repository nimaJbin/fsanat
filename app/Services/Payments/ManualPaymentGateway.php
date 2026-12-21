<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGateway;
use App\Data\PaymentInitiation;
use App\Enums\PaymentStatus;
use App\Models\Order;

class ManualPaymentGateway implements PaymentGateway
{
    public function name(): string
    {
        return 'manual';
    }

    public function initiate(Order $order): PaymentInitiation
    {
        $payment = $order->payments()->create([
            'provider' => $this->name(),
            'status' => PaymentStatus::Pending,
            'amount_rial' => $order->grand_total_rial,
        ]);

        return new PaymentInitiation($payment);
    }
}
