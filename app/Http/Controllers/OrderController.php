<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Order::with(['items.product', 'buyer.user', 'transportRequests'])->latest()->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'buyer_id' => ['required', 'exists:buyer_profiles,id'],
            'delivery_address' => ['required', 'string'],
            'delivery_province' => ['required', 'string'],
            'delivery_commune' => ['required', 'string'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'notes' => ['nullable', 'string'],


            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        $order = DB::transaction(function () use ($data) {
            $subtotal = 0;
            $items = [];
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                abort_if($product->status !== 'disponible' || $product->quantity_available < $item['quantity'], 422, 'Produit indisponible ou quantité insuffisante.');
                $lineTotal = $product->price_per_unit * $item['quantity'];
                $subtotal += $lineTotal;
                $items[] = ['product_id' => $product->id, 'producer_id' => $product->producer_id, 'quantity' => $item['quantity'], 'unit' => $product->unit, 'unit_price' => $product->price_per_unit, 'subtotal' => $lineTotal];
                $product->decrement('quantity_available', $item['quantity']);
            }
            $deliveryFee = $data['delivery_fee'] ?? 0;
            $orderNumber = 'AM' . str_pad(((Order::max('id') ?? 0) + 1), 4, '0', STR_PAD_LEFT);
            $order = Order::create(array_merge($data, ['order_number' => $orderNumber, 'subtotal' => $subtotal, 'delivery_fee' => $deliveryFee, 'total_amount' => $subtotal + $deliveryFee, 'currency' => $data['currency'] ?? 'Fbu', 'ordered_at' => now()]));
            $order->items()->createMany($items);
            return $order;
        });

        return response()->json($order->load('items.product'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return response()->json($order->load(['items.product', 'buyer.user', 'payments', 'transportRequests', 'reviews']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->validate(['status' => ['required', 'in:pending,confirmed,shipped,delivered,cancelled'], 'notes' => ['nullable', 'string']]));
        return response()->json($order->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        abort_if($order->status !== 'pending', 422, 'Cette commande ne peut plus être annulée.');
        $order->update(['status' => 'cancelled', 'canceled_at' => now()]);
        return response()->json($order);
    }
}
