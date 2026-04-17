<?php

declare(strict_types=1);

namespace Modules\Currency\Infrastructure;

use Modules\Currency\Domain\Contracts\ExchangeRateProviderInterface;
use Psr\Log\LoggerInterface;

final class FallbackExchangeRateProvider implements ExchangeRateProviderInterface
{
    public function __construct(
        private readonly ExchangeRateProviderInterface $primary,
        private readonly ExchangeRateProviderInterface $fallback,
        private readonly string $primaryName,
        private readonly string $fallbackName,
        private readonly LoggerInterface $logger,
    ) {}

    public function getAllRates(): array
    {
        try {
            return $this->primary->getAllRates();
        } catch (\Throwable $exception) {
            $this->logger->warning('Primary exchange-rate provider failed; using fallback.', [
                'primary' => $this->primaryName,
                'fallback' => $this->fallbackName,
                'error' => $exception->getMessage(),
            ]);
        }

        return $this->fallback->getAllRates();
    }
}
