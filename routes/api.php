<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Application\Http\Controllers\CatalogController;
use Modules\Currency\Application\Http\Controllers\ExchangeRateController;

Route::get('/catalog/{currency}', [CatalogController::class, 'index']);
Route::get('/exchangeRate/{currency}', [ExchangeRateController::class, 'show']);
