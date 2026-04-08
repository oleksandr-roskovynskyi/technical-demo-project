<?php

declare(strict_types=1);

namespace Modules\Currency\Infrastructure;

use Modules\Currency\Domain\Contracts\ClockInterface;

final class LaravelClock implements ClockInterface
{
    public function now(): \DateTimeImmutable
    {
        return now()->toDateTimeImmutable();
    }

    public function today(): \DateTimeImmutable
    {
        return now()->startOfDay()->toDateTimeImmutable();
    }
}
