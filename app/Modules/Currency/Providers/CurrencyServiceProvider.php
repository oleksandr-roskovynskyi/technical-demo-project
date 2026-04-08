<?php

declare(strict_types=1);

namespace Modules\Currency\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Currency\Application\Facades\CurrencyExchangeFacade;
use Modules\Currency\Domain\Contracts\ClockInterface;
use Modules\Currency\Domain\Contracts\CurrencyRateCache;
use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Modules\Currency\Domain\CurrencyExchangeConfig;
use Modules\Currency\Domain\CurrencyExchangeService;
use Modules\Currency\Infrastructure\ErApiCurrencyRepository;
use Modules\Currency\Infrastructure\FallbackExchangeRateProvider;
use Modules\Currency\Infrastructure\LaravelClock;
use Modules\Currency\Infrastructure\LaravelCurrencyRateCache;
use Modules\Currency\Infrastructure\NbuApiCurrencyRepository;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CurrencyExchangeConfig::class, function () {
            return new CurrencyExchangeConfig(
                cacheTtl: (int) config('currency.cache_ttl'),
            );
        });

        $this->app->singleton(CurrencyRateCache::class, LaravelCurrencyRateCache::class);
        $this->app->singleton(ClockInterface::class, LaravelClock::class);

        $this->app->singleton(ExchangeRateProviderInterface::class, function ($app) {
            $providersConfig = (array) config('currency.providers', []);
            $primaryProvider = (string) config('currency.primary');
            $fallbackProvider = (string) config('currency.fallback');

            $providers = [
                'nbu' => new NbuApiCurrencyRepository(
                    baseUrl: (string) ($providersConfig['nbu']['base_url'] ?? ''),
                    timeout: (int) ($providersConfig['nbu']['timeout'] ?? 2),
                    options: (array) ($providersConfig['nbu']['options'] ?? []),
                ),
                'er_api' => new ErApiCurrencyRepository(
                    baseUrl: (string) ($providersConfig['er_api']['base_url'] ?? ''),
                    timeout: (int) ($providersConfig['er_api']['timeout'] ?? 3),
                    options: (array) ($providersConfig['er_api']['options'] ?? []),
                ),
            ];

            if (! isset($providers[$primaryProvider])) {
                throw new \InvalidArgumentException('Unsupported provider: '.$primaryProvider);
            }

            if ($primaryProvider === $fallbackProvider) {
                return $providers[$primaryProvider];
            }

            if (! isset($providers[$fallbackProvider])) {
                throw new \InvalidArgumentException('Unsupported fallback provider: '.$fallbackProvider);
            }

            return new FallbackExchangeRateProvider(
                primary: $providers[$primaryProvider],
                fallback: $providers[$fallbackProvider],
                primaryName: $primaryProvider,
                fallbackName: $fallbackProvider,
                logger: $app->make(\Psr\Log\LoggerInterface::class),
            );
        });

        $this->app->singleton(CurrencyExchangeService::class, function ($app) {
            return new CurrencyExchangeService(
                $app->make(ExchangeRateProviderInterface::class),
                $app->make(CurrencyRateCache::class),
                $app->make(CurrencyExchangeConfig::class),
                $app->make(ClockInterface::class),
            );
        });

        $this->app->singleton(CurrencyExchangeFacade::class, function ($app) {
            return new CurrencyExchangeFacade(
                $app->make(CurrencyExchangeService::class),
            );
        });
    }
}
