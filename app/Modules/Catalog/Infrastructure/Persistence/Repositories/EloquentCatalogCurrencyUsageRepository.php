<?php

declare(strict_types=1);

namespace Modules\Catalog\Infrastructure\Persistence\Repositories;

use Modules\Catalog\Domain\Contracts\CatalogCurrencyUsageRepositoryInterface;
use Modules\Catalog\Infrastructure\Persistence\Models\CatalogCurrencyUsage;

final readonly class EloquentCatalogCurrencyUsageRepository implements CatalogCurrencyUsageRepositoryInterface
{
    public function track(string $currency, \DateTimeImmutable $requestedAt): void
    {
        CatalogCurrencyUsage::query()->create([
            'currency' => $currency,
            'requested_at' => $requestedAt,
        ]);
    }
}
