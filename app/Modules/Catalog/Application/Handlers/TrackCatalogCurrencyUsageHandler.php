<?php

declare(strict_types=1);

namespace Modules\Catalog\Application\Handlers;

use Modules\Catalog\Application\Commands\TrackCatalogCurrencyUsageCommand;
use Modules\Catalog\Domain\Contracts\CatalogCurrencyUsageRepositoryInterface;

final readonly class TrackCatalogCurrencyUsageHandler
{
    public function __construct(
        private CatalogCurrencyUsageRepositoryInterface $repository,
    ) {}

    public function handle(TrackCatalogCurrencyUsageCommand $command): void
    {
        $this->repository->track(
            currency: $command->currency,
            requestedAt: $command->requestedAt,
        );
    }
}
