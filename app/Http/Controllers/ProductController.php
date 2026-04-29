<?php

namespace App\Http\Controllers;

use App\Services\ProductCodeGenerator;
use App\Services\ProductNameNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [],
            'message' => 'Product list placeholder.',
        ]);
    }

    public function show(int $product): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $product,
                'name' => 'Product placeholder',
            ],
        ]);
    }

    public function store(
        Request $request,
        ProductNameNormalizer $normalizer,
        ProductCodeGenerator $codeGenerator,
    ): JsonResponse {
        $name = $normalizer->normalize((string) $request->input('name', 'Unnamed product'));

        return response()->json([
            'data' => [
                'name' => $name,
                'code' => $codeGenerator->next(),
            ],
        ], 201);
    }

    public function update(Request $request, int $product): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $product,
                'changes' => $request->only(['name', 'sku']),
            ],
        ]);
    }

    public function destroy(int $product): Response
    {
        return response()->noContent();
    }
}
