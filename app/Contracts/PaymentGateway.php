<?php

namespace App\Contracts;

use App\Data\PaymentInitiation;
use App\Models\Order;

interface PaymentGateway
{
    public function name(): string;

    public function initiate(Order $order): PaymentInitiation;
}
