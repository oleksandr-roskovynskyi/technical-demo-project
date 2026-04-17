<?php

declare(strict_types=1);

namespace Modules\Currency\Domain\Contracts;

interface ClockInterface
{
    public function now(): \DateTimeImmutable;

    public function today(): \DateTimeImmutable;
}
