<?php

declare(strict_types=1);

namespace Modules\Currency\Domain;

use Modules\Currency\Domain\Contracts\ClockInterface;
use Modules\Currency\Domain\Contracts\CurrencyRateCache;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;

final class CurrencyExchangeService
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $provider,
        private readonly CurrencyRateCache $cache,
        private readonly CurrencyExchangeConfig $config,
        private readonly ClockInterface $clock,
    ) {}

    public function findRateByCode(string $currencyCode): CurrencyRate
    {
        $currency = Currency::fromCode($currencyCode);
        $date = $this->clock->today()->format('Y-m-d');
        $cacheKey = sprintf('currency:rate:%s:%s', $currency->value, $date);

        $cached = $this->cache->remember(
            $cacheKey,
            $this->config->cacheTtl,
            fn () => [$this->findRateInProvider($this->provider, $currency)],
        );

        return $cached[0];
    }

    private function findRateInProvider(ExchangeRateProviderInterface $provider, Currency $currency): CurrencyRate
    {
        foreach ($provider->getAllRates() as $rate) {
            if ($rate->currencyCode === $currency->code()) {
                return $rate;
            }
        }

        throw CurrencyRateNotFoundException::forCurrency($currency->code());
    }
}
