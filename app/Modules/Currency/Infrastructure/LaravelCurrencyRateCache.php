<?php

declare(strict_types=1);

namespace Modules\Currency\Infrastructure;

use Illuminate\Support\Facades\Cache;
use Modules\Currency\Domain\Contracts\CurrencyRateCache;

final class LaravelCurrencyRateCache implements CurrencyRateCache
{
    public function remember(string $key, int $ttl, callable $callback): array
    {
        return Cache::remember($key, $ttl, $callback);
    }
}
