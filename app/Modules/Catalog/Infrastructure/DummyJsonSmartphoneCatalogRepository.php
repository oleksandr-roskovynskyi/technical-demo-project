<?php

declare(strict_types=1);

namespace Modules\Catalog\Infrastructure;

use Illuminate\Support\Facades\Http;
use Modules\Catalog\Domain\Contracts\SmartphoneCatalogRepository;

final class DummyJsonSmartphoneCatalogRepository implements SmartphoneCatalogRepository
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeout,
    ) {}

    public function getSmartphones(int $limit): array
    {
        $response = Http::connectTimeout($this->timeout)
            ->timeout($this->timeout)
            ->get($this->baseUrl, [
                'limit' => $limit,
            ])
            ->throw();

        return $response->json('products', []);
    }
}
