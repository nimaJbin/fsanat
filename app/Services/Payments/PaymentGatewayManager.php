<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGateway;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

class PaymentGatewayManager
{
    public function __construct(private readonly Container $container) {}

    public function default(): PaymentGateway
    {
        return $this->make((string) config('payment.default', 'manual'));
    }

    public function make(string $name): PaymentGateway
    {
        $drivers = config('payment.drivers', []);
        $class = $drivers[$name] ?? null;

        if (! is_string($class) || ! class_exists($class)) {
            throw new InvalidArgumentException("درایور پرداخت «{$name}» پیکربندی نشده است.");
        }

        $gateway = $this->container->make($class);

        if (! $gateway instanceof PaymentGateway) {
            throw new InvalidArgumentException('درایور پرداخت باید PaymentGateway را پیاده کند.');
        }

        return $gateway;
    }
}
