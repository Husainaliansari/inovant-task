<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->sendResponse(
            Product::with('images')->latest()->get(),
            'Products retrieved successfully.'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $product = Product::create($request->validated());

        $this->handleImageUpload($request, $product);

        return $this->sendResponse($product->load('images'), 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->sendError('Product not found.');
        }
        return $this->sendResponse($product->load('images'), 'Product retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, Product $product)
    {
        $product->update($request->validated());

        $this->handleImageUpload($request, $product);

        $updated = $product->refresh();

        return $this->sendResponse($updated->load('images'), 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image files
        $product->images->each(function ($image) {
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
        });

        // Delete database records
        $product->images()->delete();
        $product->delete();

        return $this->sendResponse(null, 'Product deleted successfully.');
    }

    /**
     * Handle image upload and association.
     */
    private function handleImageUpload(Request $request, Product $product): void
    {
        if ($request->hasFile('images')) {
            $images = collect($request->file('images'))->map(fn($file) => [
                'image' => $file->store('products', 'public')
            ])->toArray();

            $product->images()->createMany($images);
        }
    }
}
