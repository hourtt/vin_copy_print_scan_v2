<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PrinterController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Middleware\SetCatalogApiLocale;
use Illuminate\Support\Facades\Route;

// Public catalog endpoints are throttled and accept an optional ?locale=en|km|zh_CN.
Route::middleware(['throttle:api', SetCatalogApiLocale::class])->group(function () {

    // Categories
    Route::apiResource('/categories', CategoryController::class)->only(['index', 'show']);

    // Products (filterable via ?category_id, ?category, ?brand_id, ?search, ?sort, ?per_page)
    Route::apiResource('/products', ProductController::class)->only(['index']);

    // Printer model reference / compatibility lookup
    Route::apiResource('/printers', PrinterController::class)->only(['index', 'show']);

    // Convenience aliases — same ProductController, pre-filtered by category slug
    foreach ([
        'toners' => 'toners',
        'papers' => 'papers',
        'inks' => 'ink-cartridges',
    ] as $slug => $category) {
        Route::get("/{$slug}", [ProductController::class, 'index'])
            ->defaults('category', $category)
            ->name("api.{$slug}.index");
    }
});