<?php

declare(strict_types=1);

namespace Tests\Unit;

use Illuminate\Support\Facades\Bus;
use Modules\Catalog\Application\Commands\TrackCatalogCurrencyUsageCommand;
use Modules\Catalog\Application\Handlers\TrackCatalogCurrencyUsageHandler;
use Modules\Catalog\Application\Jobs\TrackCatalogCurrencyUsageJob;
use Modules\Catalog\Domain\Contracts\CatalogCurrencyUsageRepositoryInterface;
use Tests\TestCase;

class TrackCatalogCurrencyUsageJobTest extends TestCase
{
    public function test_it_dispatches_currency_usage_job(): void
    {
        Bus::fake();

        TrackCatalogCurrencyUsageJob::dispatch('EUR', new \DateTimeImmutable());

        Bus::assertDispatched(TrackCatalogCurrencyUsageJob::class);
    }

    public function test_it_passes_data_to_handler_repository(): void
    {
        $dateTimeImmutable = new \DateTimeImmutable('2025-01-01 12:00:00');
        $capturedCommand = null;

        $repository = new class($capturedCommand) implements CatalogCurrencyUsageRepositoryInterface {
            public function __construct(private mixed &$capturedCommand) {}

            public function track(string $currency, \DateTimeImmutable $requestedAt): void
            {
                $this->capturedCommand = new TrackCatalogCurrencyUsageCommand($currency, $requestedAt);
            }
        };

        $handler = new TrackCatalogCurrencyUsageHandler($repository);
        $job = new TrackCatalogCurrencyUsageJob('EUR', $dateTimeImmutable);

        $job->handle($handler);

        $this->assertInstanceOf(TrackCatalogCurrencyUsageCommand::class, $capturedCommand);
        $this->assertSame('EUR', $capturedCommand->currency);
        $this->assertEquals($dateTimeImmutable, $capturedCommand->requestedAt);
    }
}
