<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * Display a paginated listing of filtered products.
     *
     * List responses use the compact ProductListResource (no descriptions,
     * specifications or timestamps) to keep payloads small.
     */
    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        $validated = $request->validated();
        $perPage = min((int) ($validated['per_page'] ?? 20), 50);

        $products = Product::with(['category:id,name,slug', 'brand:id,name,slug'])
            ->filter($validated)
            ->paginate($perPage)
            ->withQueryString();

        return ProductListResource::collection($products);
    }

    /**
     * Display the specified product resource.
     */
    public function show(Product $product): ProductResource
    {
        $product->loadMissing(['category', 'brand']);

        return new ProductResource($product);
    }
}
