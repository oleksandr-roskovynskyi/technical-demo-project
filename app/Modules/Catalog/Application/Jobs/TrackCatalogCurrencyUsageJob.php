<?php

declare(strict_types=1);

namespace Modules\Catalog\Application\Jobs;

use Modules\Catalog\Application\Commands\TrackCatalogCurrencyUsageCommand;
use Modules\Catalog\Application\Handlers\TrackCatalogCurrencyUsageHandler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

final class TrackCatalogCurrencyUsageJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;

    public function __construct(
        private readonly string $currency,
        private readonly \DateTimeImmutable $requestedAt,
    ) {}

    public function handle(TrackCatalogCurrencyUsageHandler $handler): void
    {
        $handler->handle(
            new TrackCatalogCurrencyUsageCommand(
                currency: $this->currency,
                requestedAt: $this->requestedAt,
            )
        );
    }
}
