<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Public product listing.
     */
    public function index()
    {
        $this->authorize('viewAny', Product::class);

        return Product::with('certifications')->paginate(20);
    }

    /**
     * Public product detail.
     */
    public function show(Product $product)
    {
        $this->authorize('view', $product);

        return $product->load('certifications.certificationBody');
    }

    /**
     * Admin-only product creation.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'barcode' => 'nullable|string|max:64|unique:products,barcode',
            'description' => 'nullable|string',
        ]);

        return Product::create($data);
    }

    /**
     * Admin-only product update.
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'brand' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product->update($data);

        return $product;
    }
}