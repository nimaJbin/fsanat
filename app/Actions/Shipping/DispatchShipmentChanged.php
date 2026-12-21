<?php

namespace App\Actions\Shipping;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionType;
use Throwable;

/**
 * Best-effort bridge to the notification workstream's App\Events\ShipmentChanged.
 *
 * The event is owned by another workstream and may not exist yet, so shipping
 * actions never hard-depend on it. When available, its constructor signature is
 * inspected and the matching values are supplied.
 */
class DispatchShipmentChanged
{
    public function __invoke(Shipment $shipment, ?ShipmentStatus $previous): void
    {
        $class = 'App\\Events\\ShipmentChanged';

        if (! class_exists($class)) {
            return;
        }

        $pool = [
            'order' => $shipment->order,
            'shipment' => $shipment,
            'actor' => auth()->user(),
            'previous' => $previous,
            'previousstatus' => $previous,
        ];

        try {
            $reflection = new ReflectionClass($class);
            $constructor = $reflection->getConstructor();

            if ($constructor === null) {
                event(new $class);

                return;
            }

            $args = [];
            foreach ($constructor->getParameters() as $parameter) {
                $args[] = $this->resolve($parameter, $pool);
            }

            event($reflection->newInstanceArgs($args));
        } catch (Throwable $e) {
            // Integration is optional; a failed dispatch must not break fulfillment.
            report($e);
        }
    }

    /** @param array<string, mixed> $pool */
    private function resolve(ReflectionParameter $parameter, array $pool): mixed
    {
        $name = strtolower(str_replace('_', '', $parameter->getName()));

        foreach ($pool as $key => $value) {
            if (str_contains($name, $key) && $this->accepts($parameter->getType(), $value)) {
                return $value;
            }
        }

        foreach ($pool as $value) {
            if ($this->accepts($parameter->getType(), $value)) {
                return $value;
            }
        }

        if ($parameter->isDefaultValueAvailable()) {
            return $parameter->getDefaultValue();
        }

        return null;
    }

    private function accepts(?ReflectionType $type, mixed $value): bool
    {
        if (! $type instanceof ReflectionNamedType) {
            return true;
        }

        if ($value === null) {
            return $type->allowsNull();
        }

        if ($type->isBuiltin()) {
            return match ($type->getName()) {
                'string' => is_string($value),
                'array' => is_array($value),
                'bool' => is_bool($value),
                'int' => is_int($value),
                default => true,
            };
        }

        $name = $type->getName();

        return $value instanceof $name;
    }
}
