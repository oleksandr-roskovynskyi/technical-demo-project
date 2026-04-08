<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Domain\Contracts\ClockInterface;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyExchangeConfig;
use Modules\Currency\Domain\Contracts\CurrencyRateCache;
use Modules\Currency\Domain\CurrencyRate;
use Tests\TestCase;

class CurrencyExchangeServiceTest extends TestCase
{
    public function test_it_caches_rates_for_same_day(): void
    {
        $counter = new class {
            public int $calls = 0;
        };

        $provider = new class($counter) implements ExchangeRateProviderInterface {
            public function __construct(private object $counter) {}

            public function getAllRates(): array
            {
                $this->counter->calls++;

                return [
                    new CurrencyRate('Dollar', 41.5, 'USD', '02.03.2026'),
                ];
            }
        };

        $cacheState = [];
        $cache = new class($cacheState) implements CurrencyRateCache {
            public function __construct(private array &$cacheState) {}

            public function remember(string $key, int $ttlMinutes, callable $callback): array
            {
                if (! array_key_exists($key, $this->cacheState)) {
                    $this->cacheState[$key] = $callback();
                }

                return $this->cacheState[$key];
            }
        };

        $config = new CurrencyExchangeConfig(cacheTtl: 10 * 60);

        $service = new CurrencyExchangeService(
            $provider,
            $cache,
            $config,
            new class('2026-03-02 10:00:00') implements ClockInterface {
                public function __construct(private string $now) {}
                public function now(): \DateTimeImmutable
                {
                    return new \DateTimeImmutable($this->now);
                }
                public function today(): \DateTimeImmutable
                {
                    return $this->now()->setTime(0, 0);
                }
            },
        );

        $service->findRateByCode('USD');
        $service->findRateByCode('USD');

        $this->assertSame(1, $counter->calls);
    }

    public function test_it_uses_provider_resolved_by_factory(): void
    {
        $provider = new class implements ExchangeRateProviderInterface {
            public function getAllRates(): array
            {
                return [new CurrencyRate('Euro', 45.2, 'EUR', '02.03.2026')];
            }
        };

        $cache = new class implements CurrencyRateCache {
            public function remember(string $key, int $ttlMinutes, callable $callback): array
            {
                return $callback();
            }
        };

        $config = new CurrencyExchangeConfig(cacheTtl: 10 * 60);

        $service = new CurrencyExchangeService(
            $provider,
            $cache,
            $config,
            new class('2026-03-02 10:00:00') implements ClockInterface {
                public function __construct(private string $now) {}
                public function now(): \DateTimeImmutable
                {
                    return new \DateTimeImmutable($this->now);
                }
                public function today(): \DateTimeImmutable
                {
                    return $this->now()->setTime(0, 0);
                }
            },
        );

        $rate = $service->findRateByCode('EUR');
        $this->assertSame(45.2, $rate->rate);
    }

    public function test_it_fetches_fresh_rates_on_new_calendar_day(): void
    {
        $counter = new class {
            public int $calls = 0;
        };

        $provider = new class($counter) implements ExchangeRateProviderInterface {
            public function __construct(private object $counter) {}

            public function getAllRates(): array
            {
                $this->counter->calls++;
                return [new CurrencyRate('Dollar', 42.0, 'USD', '03.03.2026')];
            }
        };

        $cache = new class implements CurrencyRateCache {
            private array $storage = [];
            public function remember(string $key, int $ttlMinutes, callable $callback): array
            {
                if (! isset($this->storage[$key])) {
                    $this->storage[$key] = $callback();
                }
                return $this->storage[$key];
            }
        };

        $config = new CurrencyExchangeConfig(10 * 60);
        $clock = new class implements ClockInterface {
            public string $now = '2026-03-02 23:59:00';
            public function now(): \DateTimeImmutable
            {
                return new \DateTimeImmutable($this->now);
            }
            public function today(): \DateTimeImmutable
            {
                return $this->now()->setTime(0, 0);
            }
        };
        $service = new CurrencyExchangeService($provider, $cache, $config, $clock);

        $service->findRateByCode('USD');

        $clock->now = '2026-03-03 00:01:00';
        $service->findRateByCode('USD');

        $this->assertSame(2, $counter->calls);
    }
}
