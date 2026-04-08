<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Modules\Catalog\Application\Jobs\TrackCatalogCurrencyUsageJob;
use Modules\Catalog\Infrastructure\Persistence\Models\CatalogCurrencyUsage;
use Tests\TestCase;

class TrackCatalogCurrencyUsageJobDatabaseTest extends TestCase
{
    public function test_it_persists_catalog_currency_usage_in_database(): void
    {
        $requestedAt = new \DateTimeImmutable('2026-03-02 12:34:56');

        TrackCatalogCurrencyUsageJob::dispatch('EUR', $requestedAt);

        $this->assertDatabaseHas(CatalogCurrencyUsage::TABLE, [
            'currency' => 'EUR',
            'requested_at' => '2026-03-02 12:34:56',
        ]);
    }
}
