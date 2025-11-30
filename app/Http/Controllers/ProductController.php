<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Product::query()->orderByDesc('created_at');

        if ($request->boolean('only_active')) {
            $query->where('is_active', true);
        }

        return response(ProductResource::collection(
            $query->paginate($request->integer('per_page', 15))
        ));
    }

    public function store(StoreProductRequest $request): Response
    {
        $product = Product::create($request->validated());

        return response(new ProductResource($product), 201);
    }

    public function show(Product $product): Response
    {
        return response(new ProductResource($product));
    }

    public function update(UpdateProductRequest $request, Product $product): Response
    {
        $product->update($request->validated());

        return response(new ProductResource($product));
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response(status: 204);
    }
}
