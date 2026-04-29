<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $sortMap = [
            'name' => 'name',
            '-name' => 'name',
            'created_at' => 'created_at',
            '-created_at' => 'created_at',
            'price_cents' => 'price_cents',
            '-price_cents' => 'price_cents',
        ];

        $sort = (string) $request->query('sort', 'name');
        $sortColumn = $sortMap[$sort] ?? 'name';
        $sortDirection = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $active = $request->has('active') ? filter_var($request->query('active'), FILTER_VALIDATE_BOOL) : null;
        $perPage = min(max((int) $request->query('per_page', config('products.per_page')), 1), 100);

        $products = Product::query()
            ->with(['category', 'unit', 'supplier'])
            ->active($active)
            ->search($request->query('search'))
            ->orderBy($sortColumn, $sortDirection)
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = DB::transaction(fn () => Product::query()->create($request->validated()));

        return ProductResource::make($product->load(['category', 'unit', 'supplier']))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Product $product): ProductResource
    {
        return ProductResource::make($product->load(['category', 'unit', 'supplier']));
    }

    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return ProductResource::make($product->load(['category', 'unit', 'supplier']));
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
