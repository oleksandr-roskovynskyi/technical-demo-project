<?php

declare(strict_types=1);

namespace Modules\Currency\Domain\Contracts;

use Modules\Currency\Domain\CurrencyRate;

interface ExchangeRateProviderInterface
{
    /**
     * @return CurrencyRate[]
     */
    public function getAllRates(): array;
}
