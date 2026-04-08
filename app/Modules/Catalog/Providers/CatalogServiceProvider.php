<?php

declare(strict_types=1);

namespace Modules\Catalog\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Catalog\Domain\Contracts\CatalogCurrencyUsageRepositoryInterface;
use Modules\Catalog\Domain\Contracts\SmartphoneCatalogRepository;
use Modules\Catalog\Infrastructure\DummyJsonSmartphoneCatalogRepository;
use Modules\Catalog\Infrastructure\Persistence\Repositories\EloquentCatalogCurrencyUsageRepository;

final class CatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CatalogCurrencyUsageRepositoryInterface::class,
            EloquentCatalogCurrencyUsageRepository::class,
        );
        $this->app->bind(SmartphoneCatalogRepository::class, function () {
            $config = (array) config('catalog.providers.main', []);

            return new DummyJsonSmartphoneCatalogRepository(
                baseUrl: (string) ($config['base_url'] ?? ''),
                timeout: (int) ($config['timeout'] ?? 3),
            );
        });
    }
}
