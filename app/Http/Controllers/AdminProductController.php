<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['producer.user', 'category'])

            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->string('search') . '%'))

            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))

            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))

            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Category::where('status', 'active')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['producer.user', 'category', 'images', 'orderItems']);

        return view('admin.products.show', compact('product'));
    }

    public function updateStatus(Request $request, Product $product)
    {
        $data = $request->validate([
            'status' => ['required', 'in:disponible,indisponible,sold_out'],
        ]);

        $product->update(['status' => $data['status']]);

        return back()->with('status', 'Statut du produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('status', 'Produit supprimé.');
    }
}
