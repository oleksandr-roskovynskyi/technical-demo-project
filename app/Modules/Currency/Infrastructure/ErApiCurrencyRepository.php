<?php

declare(strict_types=1);

namespace Modules\Currency\Infrastructure;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use RuntimeException;

final class ErApiCurrencyRepository implements ExchangeRateProviderInterface
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly array $options = [],
    ) {}

    public function getAllRates(): array
    {
        $response = Http::connectTimeout($this->timeout)
            ->timeout($this->timeout)
            ->get($this->baseUrl, $this->options)
            ->throw();

        $rates = $response->json('rates', []);
        if (! is_array($rates)) {
            throw new RuntimeException('Invalid ER API response payload');
        }
        $date = $response->json('time_last_update_utc', now()->toDateString());

        return collect($rates)
            ->map(static function (float|int $rate, string $currencyCode) use ($date) {
                if ((float) $rate === 0.0) {
                    return null;
                }

                return new CurrencyRate(
                    name: $currencyCode,
                    rate: round(1 / (float) $rate, 6),
                    currencyCode: strtoupper($currencyCode),
                    exchangeDate: (string) $date,
                );
            })
            ->filter()
            ->values()
            ->all();
    }
}
