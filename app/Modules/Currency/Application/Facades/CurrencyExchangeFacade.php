<?php

declare(strict_types=1);

namespace Modules\Currency\Application\Facades;

use Modules\Currency\Domain\ConvertedPrice;
use Modules\Currency\Domain\Currency;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Domain\CurrencyRate;

class CurrencyExchangeFacade
{
    public function __construct(
        private readonly CurrencyExchangeService $service,
    ) {}

    public function getRate(string $currencyCode): CurrencyRate
    {
        return $this->service->findRateByCode($currencyCode);
    }

    public function convertFromUsd(float $price, string $toCurrency): ConvertedPrice
    {
        $targetCurrency = Currency::fromCode($toCurrency);

        if ($targetCurrency === Currency::USD) {
            return new ConvertedPrice(
                originalPrice: (int) $price,
                convertedPrice: round($price, 2),
                fromCurrency: Currency::USD->code(),
                toCurrency: Currency::USD->code(),
                rate: 1.0,
            );
        }

        $usdRate = $this->service->findRateByCode(Currency::USD->value);

        if ($targetCurrency === Currency::UAH) {
            $convertedPrice = $price * $usdRate->rate;

            return new ConvertedPrice(
                originalPrice: (int) $price,
                convertedPrice: round($convertedPrice, 2),
                fromCurrency: Currency::USD->code(),
                toCurrency: Currency::UAH->code(),
                rate: $usdRate->rate,
            );
        }

        $targetRate = $this->service->findRateByCode($targetCurrency->value);
        $convertedPrice = ($price * $usdRate->rate) / $targetRate->rate;

        return new ConvertedPrice(
            originalPrice: (int) $price,
            convertedPrice: round($convertedPrice, 2),
            fromCurrency: Currency::USD->code(),
            toCurrency: $targetCurrency->code(),
            rate: $usdRate->rate / $targetRate->rate,
        );
    }
}
