<?php

declare(strict_types=1);

namespace Modules\Catalog\Domain\Contracts;

interface SmartphoneCatalogRepository
{
    public function getSmartphones(int $limit): array;
}
