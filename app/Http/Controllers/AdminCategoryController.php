<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->string('search') . '%'))
            ->latest()->paginate(15)->withQueryString();

        return $request->is('api/*')
            ? response()->json($categories)
            : view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create', ['category' => new Category()]);
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = str()->slug($data['name']) . '-' . str()->random(5);
        $category = Category::create($data);

        return $request->is('api/*')
            ? response()->json(['message' => 'Catégorie créée avec succès.', 'data' => $category], 201)
            : redirect()->route('admin.categories.index')->with('success', 'Catégorie créée avec succès.');
    }

    public function show(Request $request, Category $category)
    {
        $category->loadCount('products');
        return $request->is('api/*')
            ? response()->json($category->load('products'))
            : view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return $request->is('api/*')
            ? response()->json(['message' => 'Catégorie modifiée avec succès.', 'data' => $category->fresh()])
            : redirect()->route('admin.categories.show', $category)->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_if($category->products()->exists(), 422, 'Cette catégorie contient encore des produits.');
        $category->delete();
        return $request->is('api/*')
            ? response()->json(['message' => 'Catégorie supprimée avec succès.'])
            : redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée avec succès.');
    }
}
