<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status', 'all')->toString();


        $orders = Order::with(['buyer.user', 'items.product'])

            ->when($status !== 'all', fn ($q) => $q->where('status', $status))

            ->when($request->filled('search'), fn ($q) =>
                $q->where('order_number', 'like', '%' . $request->string('search') . '%')
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        //orders counted
        $counts = [
            'all'       => Order::count(),
            'pending'   => Order::where('status', 'pending')->count(),
            'confirmed' => Order::where('status', 'confirmed')->count(),
            'shipped'   => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'status', 'counts'));
    }

    public function show(Order $order)
    {
        //show automatique the order
        $order->load(['buyer.user', 'items.product.producer.user', 'transportRequests.transporter.user']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,shipped,delivered,cancelled'],
        ]);

        $order->status = $data['status'];

        if ($data['status'] === 'confirmed' && ! $order->confirmed_at) {
            $order->confirmed_at = now();

        } elseif ($data['status'] === 'delivered' && ! $order->delivered_at) {

            $order->delivered_at = now();

        } elseif ($data['status'] === 'cancelled' && ! $order->canceled_at) {

            $order->canceled_at = now();
        }

        $order->save();

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Statut de la commande mis à jour.');
    }
}
