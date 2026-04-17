<?php

declare(strict_types=1);

namespace Tests\Unit;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use Modules\Currency\Infrastructure\FallbackExchangeRateProvider;
use Psr\Log\NullLogger;
use Tests\TestCase;

class FallbackExchangeRateProviderTest extends TestCase
{
    public function test_it_returns_primary_rates_when_primary_succeeds(): void
    {
        $primary = new class implements ExchangeRateProviderInterface {
            public function getAllRates(): array
            {
                return [new CurrencyRate('Dollar', 41.0, 'USD', '02.03.2026')];
            }
        };

        $fallback = new class implements ExchangeRateProviderInterface {
            public function getAllRates(): array
            {
                return [new CurrencyRate('Dollar', 42.0, 'USD', '02.03.2026')];
            }
        };

        $provider = new FallbackExchangeRateProvider($primary, $fallback, 'nbu', 'er_api', new NullLogger());
        $rates = $provider->getAllRates();

        $this->assertSame(41.0, $rates[0]->rate);
    }

    public function test_it_uses_fallback_when_primary_throws(): void
    {
        $primary = new class implements ExchangeRateProviderInterface {
            public function getAllRates(): array
            {
                throw new \RuntimeException('Primary unavailable');
            }
        };

        $fallback = new class implements ExchangeRateProviderInterface {
            public function getAllRates(): array
            {
                return [new CurrencyRate('Euro', 50.0, 'EUR', '02.03.2026')];
            }
        };

        $provider = new FallbackExchangeRateProvider($primary, $fallback, 'nbu', 'er_api', new NullLogger());
        $rates = $provider->getAllRates();

        $this->assertSame('EUR', $rates[0]->currencyCode);
        $this->assertSame(50.0, $rates[0]->rate);
    }
}
