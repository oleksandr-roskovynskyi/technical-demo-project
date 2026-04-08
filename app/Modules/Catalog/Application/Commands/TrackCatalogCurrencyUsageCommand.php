<?php

declare(strict_types=1);

namespace Modules\Catalog\Application\Commands;

final readonly class TrackCatalogCurrencyUsageCommand
{
    public function __construct(
        public string $currency,
        public \DateTimeImmutable $requestedAt,
    ) {}
}
