<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\ProducerProfile;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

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

    public function producerIndex(Request $request)
    {
        $producer = $this->producerProfile($request);
        $products = $producer->products()->with(['category', 'images'])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->string('search') . '%'))
            ->latest()->paginate(12)->withQueryString();

        if ($request->is('api/*')) {
            return response()->json($products);
        }

        return view('producer.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        return view('producer.products.create', ['categories' => Category::where('status', 'active')->orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $producer = $this->producerProfile($request);
        unset($data['images']);
        $data['producer_id'] = $producer->id;
        $data['currency'] = $data['currency'] ?? 'Fbu';
        $data['slug'] = str()->slug($data['name']) . '-' . str()->random(6);
        $product = Product::create($data);
        $this->storeImages($request, $product);

        if ($request->is('api/*')) {
            return response()->json(['message' => 'Produit créé avec succès.', 'data' => $product->load(['producer', 'category', 'images'])], 201);
        }

        return redirect()->route('producer.products.index')->with('success', 'Produit créé avec succès.');
    }

    public function producerStore(ProductRequest $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product->load(['producer.user', 'category', 'images', 'productionLots']));
    }

    public function producerShowApi(Request $request, Product $product)
    {
        $request->user()->can('view', $product) || abort(403);
        return $this->show($product);
    }

    public function producerShow(Request $request, Product $product): View
    {
        $request->user()->can('view', $product) || abort(403);
        return view('producer.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Product $product): View
    {
        $request->user()->can('update', $product) || abort(403);
        return view('producer.products.edit', ['product' => $product, 'categories' => Category::where('status', 'active')->orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $request->user()->can('update', $product) || abort(403);
        $data = $request->validated();
        unset($data['images']);
        $product->update($data);
        $this->storeImages($request, $product);

        if (! $request->is('api/*')) {
            return redirect()->route('producer.products.show', $product)->with('success', 'Produit modifié avec succès.');
        }

        return response()->json(['message' => 'Produit modifié avec succès.', 'data' => $product->fresh()->load(['producer', 'category', 'images'])]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $product)
    {
        $request->user()->can('delete', $product) || abort(403);
        $product->load('images')->images->each(fn ($image) => Storage::disk('public')->delete($image->image_path));
        $product->delete();

        if (! $request->is('api/*')) {
            return redirect()->route('producer.products.index')->with('success', 'Produit supprimé avec succès.');
        }

        return response()->json(['message' => 'Produit supprimé avec succès.']);
    }

    public function producerUpdate(ProductRequest $request, Product $product)
    {
        return $this->update($request, $product);
    }

    public function producerDestroy(Request $request, Product $product)
    {
        return $this->destroy($request, $product);
    }

    private function producerProfile(Request $request): ProducerProfile
    {
        return $request->user()->producerProfile()->firstOrCreate(['user_id' => $request->user()->id], ['producer_type' => 'individual']);
    }

    private function storeImages(ProductRequest $request, Product $product): void
    {
        foreach ($request->file('images', []) as $index => $image) {
            $product->images()->create([
                'image_path' => $image->store('products', 'public'),
                'is_primary' => $index === 0 && ! $product->images()->exists(),
                'sort_order' => $index,
            ]);
        }
    }
}
