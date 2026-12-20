<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\PrinterModel;
use App\Models\Product;
use App\Observers\BrandObserver;
use App\Observers\CategoryObserver;
use App\Observers\PrinterModelObserver;
use App\Observers\ProductObserver;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
        Model::automaticallyEagerLoadRelationships();

        $this->configureRateLimiting();

        TextColumn::configureUsing(function (TextColumn $column): void {
            $column->placeholder('N/A');
        });

        TextInput::configureUsing(function (TextInput $component): void {
            $component->placeholder('N/A');
        });

        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Brand::observe(BrandObserver::class);
        PrinterModel::observe(PrinterModelObserver::class);
    }

    /**
     * Configure named rate limiters for public/expensive endpoints.
     */
    private function configureRateLimiting(): void
    {
        // Expensive catalog searches (DB LIKE scans + HTML rendering).
        RateLimiter::for('catalog', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        // Public read-only API.
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });

        // Authenticated inquiry creation (writes a DB row per call).
        RateLimiter::for('inquiry', function (Request $request) {
            return Limit::perMinute(20)->by(optional($request->user())->id ?? $request->ip());
        });

        // Profile image upload (sync image processing).
        RateLimiter::for('image-upload', function (Request $request) {
            return Limit::perMinute(5)->by(optional($request->user())->id ?? $request->ip());
        });
    }
}
