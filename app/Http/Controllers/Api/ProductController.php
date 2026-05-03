<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * List products.
     *
     * Returns a paginated product catalogue. Supports search, price range,
     * stock availability and sorting by price or creation date.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Product::class);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:price,-price,created_at,-created_at'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $products = Product::query()
            ->when($validated['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($validated['min_price'] ?? null, fn ($query, $price) => $query->where('price', '>=', $price))
            ->when($validated['max_price'] ?? null, fn ($query, $price) => $query->where('price', '<=', $price))
            ->when($request->has('in_stock'), function ($query) use ($request): void {
                $request->boolean('in_stock')
                    ? $query->where('stock', '>', 0)
                    : $query->where('stock', '=', 0);
            });

        [$column, $direction] = match ($validated['sort'] ?? '-created_at') {
            'price' => ['price', 'asc'],
            '-price' => ['price', 'desc'],
            'created_at' => ['created_at', 'asc'],
            default => ['created_at', 'desc'],
        };

        return ProductResource::collection(
            $products
                ->orderBy($column, $direction)
                ->paginate($validated['per_page'] ?? 15)
                ->withQueryString()
        );
    }

    /**
     * Create product.
     *
     * Requires a Sanctum bearer token.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $product = Product::create($request->validated());

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => ProductResource::make($product)->resolve(),
        ], 201);
    }

    /**
     * Show product.
     */
    public function show(Product $product): ProductResource
    {
        $this->authorize('view', $product);

        return ProductResource::make($product);
    }

    /**
     * Update product.
     *
     * Requires a Sanctum bearer token.
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $product->update($request->validated());

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => ProductResource::make($product->refresh())->resolve(),
        ]);
    }

    /**
     * Delete product.
     *
     * Soft deletes a product. Requires a Sanctum bearer token.
     */
    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }
}
