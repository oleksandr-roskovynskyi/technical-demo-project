<?php

declare(strict_types=1);

namespace Modules\Currency\Domain;

enum Currency: string
{
    case USD = 'usd';
    case EUR = 'eur';
    case UAH = 'uah';

    public static function fromCode(string $code): self
    {
        return self::from(strtolower($code));
    }

    public static function catalogValues(): array
    {
        return array_map(
            static fn (self $currency): string => $currency->value,
            [self::USD, self::EUR, self::UAH],
        );
    }

    public static function exchangeRateValues(): array
    {
        return array_map(
            static fn (self $currency): string => $currency->value,
            [self::USD, self::EUR],
        );
    }

    public function code(): string
    {
        return strtoupper($this->value);
    }
}
