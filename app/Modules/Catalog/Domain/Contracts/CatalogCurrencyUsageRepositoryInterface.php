<?php

declare(strict_types=1);

namespace Modules\Catalog\Domain\Contracts;

interface CatalogCurrencyUsageRepositoryInterface
{
    public function track(string $currency, \DateTimeImmutable $requestedAt): void;
}
