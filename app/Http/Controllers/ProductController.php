<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query()
            ->with(['producer.user', 'category', 'images'])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->string('search') . '%'))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->filled('province'), fn ($query) => $query->where('province', $request->string('province')))
            ->where('status', 'disponible')
            ->latest()
            ->paginate(12);

        return response()->json($products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'producer_id' => ['required', 'exists:producer_profiles,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity_available' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'in:kg,g,l,ml,pcs'],
            'price_per_unit' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'minimum_order_quantity' => ['nullable', 'numeric', 'min:0'],
            'province' => ['required', 'string', 'max:255'],
            'commune' => ['required', 'string', 'max:255'],
        ]);
        $data['slug'] = str()->slug($data['name']) . '-' . str()->random(6);
        $product = Product::create($data);

        return response()->json($product->load(['producer', 'category']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product->load(['producer.user', 'category', 'images', 'productionLots']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity_available' => ['sometimes', 'numeric', 'min:0'],
            'price_per_unit' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:disponible,indisponible'],
        ]);
        $product->update($data);

        return response()->json($product->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();
        return response()->noContent();
    }
}
