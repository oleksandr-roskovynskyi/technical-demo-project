<?php

declare(strict_types=1);

namespace Modules\Currency\Domain\Contracts;

interface CurrencyRateCache
{
    public function remember(string $key, int $ttl, callable $callback): array;
}
