<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\BuyerProfile;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect($cart)->map(function ($quantity, $productId) use ($products) {
            $product = $products->get($productId);
            return $product ? ['product' => $product, 'quantity' => $quantity, 'subtotal' => $product->price_per_unit * $quantity] : null;
        })->filter()->values();
        $subtotal = $items->sum('subtotal');
        $deliveryFee = $items->isEmpty() ? 0 : 10000;

        return view('cart', compact('items', 'subtotal', 'deliveryFee'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['nullable', 'numeric', 'min:1']]);
        abort_if($product->status !== 'disponible', 422, 'Ce produit n’est plus disponible.');
        abort_if($product->quantity_available < ($data['quantity'] ?? 1), 422, 'La quantité demandée dépasse le stock disponible.');
        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + ($data['quantity'] ?? 1);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Produit ajouté au panier.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'numeric', 'min:1']]);
        abort_if($product->status !== 'disponible' || $product->quantity_available < $data['quantity'], 422, 'La quantité demandée dépasse le stock disponible.');
        $cart = $request->session()->get('cart', []);
        $cart[$product->id] = $data['quantity'];
        $request->session()->put('cart', $cart);

        return back();
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back();
    }

    public function checkout(Request $request): View
    {
        [$items, $subtotal, $deliveryFee] = $this->cartSummary($request);
        abort_if($items->isEmpty(), 404, 'Votre panier est vide.');
        return view('checkout', compact('items', 'subtotal', 'deliveryFee'));
    }

    public function confirm(Request $request): RedirectResponse
    {
        [$items, $subtotal, $deliveryFee] = $this->cartSummary($request);
        abort_if($items->isEmpty(), 422, 'Votre panier est vide.');
        $data = $request->validate(['delivery_address' => ['required', 'string'], 'delivery_province' => ['required', 'string'], 'delivery_commune' => ['required', 'string'], 'payment_method' => ['required', 'in:delivery,mobile_money,bank_transfer'], 'notes' => ['nullable', 'string']]);
        $order = DB::transaction(function () use ($request, $items, $subtotal, $deliveryFee, $data) {
            $buyer = BuyerProfile::firstOrCreate(['user_id' => $request->user()->id], ['buyer_type' => 'individual']);
            $orderNumber = 'AM' . str_pad(((Order::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT);
            $order = Order::create(array_merge($data, ['buyer_id' => $buyer->id, 'order_number' => $orderNumber, 'subtotal' => $subtotal, 'delivery_fee' => $deliveryFee, 'total_amount' => $subtotal + $deliveryFee, 'currency' => 'Fbu', 'ordered_at' => now()]));
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product']->id);
                abort_if($product->status !== 'disponible' || $product->quantity_available < $item['quantity'], 422, 'Le stock a changé pour ' . $product->name . '.');
                $order->items()->create(['product_id' => $product->id, 'producer_id' => $product->producer_id, 'quantity' => $item['quantity'], 'unit' => $product->unit, 'unit_price' => $product->price_per_unit, 'subtotal' => $product->price_per_unit * $item['quantity']]);
                $product->decrement('quantity_available', $item['quantity']);
            }
            return $order;
        });
        $request->session()->forget('cart');
        return redirect()->route('orders.show', $order)->with('status', 'Commande confirmée.');
    }

    private function cartSummary(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect($cart)->map(function ($quantity, $productId) use ($products) { $product = $products->get($productId); return $product ? ['product' => $product, 'quantity' => $quantity, 'subtotal' => $product->price_per_unit * $quantity] : null; })->filter()->values();
        return [$items, $items->sum('subtotal'), $items->isEmpty() ? 0 : 10000];
    }
}
