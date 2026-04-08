<?php

declare(strict_types=1);

namespace Modules\Currency\Domain;

final readonly class CurrencyExchangeConfig
{
    public function __construct(
        public int $cacheTtl,
    ) {}
}
