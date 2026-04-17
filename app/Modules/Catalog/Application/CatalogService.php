<?php

declare(strict_types=1);

namespace Modules\Catalog\Application;

use Modules\Catalog\Application\Jobs\TrackCatalogCurrencyUsageJob;
use Modules\Catalog\Domain\Contracts\SmartphoneCatalogRepository;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Domain\Contracts\ClockInterface;
use Modules\Currency\Domain\Currency;

final class CatalogService
{
    public function __construct(
        private readonly CurrencyExchangeFacade $currencyExchange,
        private readonly SmartphoneCatalogRepository $catalogRepository,
        private readonly ClockInterface $clock,
    ) {}

    public function getCatalog(string $currencyCode): array
    {
        $currency = Currency::fromCode($currencyCode);
        TrackCatalogCurrencyUsageJob::dispatch($currency->code(), $this->clock->now());

        $products = $this->catalogRepository->getSmartphones(5);

        return collect($products)->map(function (array $product) use ($currency) {
            $price = $product['price'];

            if ($currency !== Currency::USD) {
                $converted = $this->currencyExchange->convertFromUsd((float) $price, $currency->value);
                $price = $converted->convertedPrice;
            }

            return [
                'id' => $product['id'],
                'title' => $product['title'],
                'price' => $price,
                'rating' => $product['rating'],
                'thumbnail' => $product['thumbnail'],
            ];
        })->values()->all();
    }
}
