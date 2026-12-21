<?php

namespace App\Actions\Finance;

use App\Models\User;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionType;
use Throwable;

/**
 * Best-effort bridge to the audit workstream's App\Actions\Audit\RecordAudit.
 *
 * Audit logging is owned by another workstream; a missing or changed class must
 * never break the wallet operation. When available, arguments are matched to
 * its signature by name first, then by compatible type.
 */
class RecordWalletAudit
{
    public function __invoke(User $subject, string $direction, int $amount, int $balanceAfter, ?User $actor): void
    {
        $class = 'App\\Actions\\Audit\\RecordAudit';

        if (! class_exists($class)) {
            return;
        }

        $event = 'wallet.'.$direction;
        $description = sprintf(
            'کیف پول %s: %s %s ریال.',
            $subject->name,
            $direction === 'credit' ? 'اعتبار' : 'برداشت',
            number_format($amount)
        );

        // Keys are normalised parameter names so B1's signature resolves exactly.
        $pool = [
            'action' => $event,
            'subjecttype' => User::class,
            'subjectid' => $subject->id,
            'context' => [
                'direction' => $direction,
                'amount_rial' => $amount,
                'balance_after_rial' => $balanceAfter,
                'description' => $description,
            ],
            'actor' => $actor,
            'user' => $subject,
            'subject' => $subject,
            'model' => $subject,
            'target' => $subject,
            'description' => $description,
            'message' => $description,
            'note' => $description,
            'type' => 'wallet',
            'event' => $event,
        ];

        try {
            $recorder = app($class);

            if (! is_callable($recorder)) {
                return;
            }

            $args = [];
            foreach ((new ReflectionMethod($recorder, '__invoke'))->getParameters() as $parameter) {
                $args[] = $this->resolve($parameter, $pool);
            }

            $recorder(...$args);
        } catch (Throwable $e) {
            // Integration is optional; a failed audit call must not break the ledger.
            report($e);
        }
    }

    /** @param array<string, mixed> $pool */
    private function resolve(ReflectionParameter $parameter, array $pool): mixed
    {
        $name = strtolower(str_replace('_', '', $parameter->getName()));

        if (array_key_exists($name, $pool) && $this->accepts($parameter->getType(), $pool[$name])) {
            return $pool[$name];
        }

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
                'int' => is_int($value),
                'array' => is_array($value),
                'bool' => is_bool($value),
                default => true,
            };
        }

        $name = $type->getName();

        return $value instanceof $name;
    }
}
