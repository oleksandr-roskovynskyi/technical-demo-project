<?php

declare(strict_types=1);

namespace Modules\Catalog\Application\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Application\CatalogService;
use Modules\Catalog\Application\Http\Requests\CatalogRequest;

final class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalogService,
    ) {}

    public function index(CatalogRequest $request): JsonResponse
    {
        $currencyCode = (string) $request->route('currency');
        $products = $this->catalogService->getCatalog($currencyCode);

        return response()->json(['data' => $products]);
    }
}
