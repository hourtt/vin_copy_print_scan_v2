<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PrinterController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// All public API endpoints are throttled (see AppServiceProvider::configureRateLimiting).
Route::middleware(['throttle:api'])->group(function () {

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