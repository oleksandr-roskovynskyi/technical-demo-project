<?php

declare(strict_types=1);

namespace Modules\Currency\Infrastructure;

use Illuminate\Support\Facades\Http;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyRate;
use RuntimeException;

final class NbuApiCurrencyRepository implements ExchangeRateProviderInterface
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly array $options = [],
    ) {}

    /**
     * @return CurrencyRate[]
     */
    public function getAllRates(): array
    {
        $response = Http::connectTimeout($this->timeout)
            ->timeout($this->timeout)
            ->get($this->baseUrl, $this->options)
            ->throw();

        $payload = $response->json();
        if (! is_array($payload)) {
            throw new RuntimeException('Invalid NBU response payload');
        }

        return array_map(
            static fn (array $item) => new CurrencyRate(
                name: (string) $item['txt'],
                rate: (float) $item['rate'],
                currencyCode: strtoupper((string) $item['cc']),
                exchangeDate: (string) $item['exchangedate'],
            ),
            $payload,
        );
    }
}
