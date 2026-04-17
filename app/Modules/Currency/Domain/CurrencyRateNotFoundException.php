<?php

declare(strict_types=1);

namespace Modules\Currency\Domain;

final class CurrencyRateNotFoundException extends \RuntimeException
{
    public static function forCurrency(string $currencyCode): self
    {
        return new self(sprintf('Rate for currency "%s" was not found.', $currencyCode));
    }
}
