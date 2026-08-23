<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\ProducerProfile;
use App\Models\Product;
use App\Models\Review;
use App\Models\TransportRequest;
use App\Models\TransportVehicule;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $user->role ?? 'buyer';

        if ($role === 'admin') {
            $data = $this->adminData();
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json($data);
            }
            return view('dashboard-admin', $data);
        }

        if ($role === 'producer') {
            $data = $this->producerData($user);
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json($data);
            }
            return view('dashboard-producer', $data);
        }

        if ($role === 'transporter') {
            $data = $this->transporterData($user);
            if ($request->is('api/*') || $request->wantsJson()) {
                return response()->json($data);
            }
            return view('dashboard', $data);
        }

        // Buyer default
        $data = $this->buyerData($user);
        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json($data);
        }
        return view('dashboard', $data);
    }

    private function adminData(): array
    {
        return [
            'usersCount' => User::count(),
            'producersCount' => ProducerProfile::count(),
            'productsCount' => Product::count(),
            'activeProductsCount' => Product::where('status', 'disponible')->count(),
            'categoriesCount' => Category::count(),
            'ordersCount' => Order::count(),
            'pendingOrdersCount' => Order::where('status', 'pending')->count(),
            'revenueTotal' => Order::whereNotIn('status', ['cancelled'])->sum('total_amount'),
            'recentUsers' => User::latest()->limit(5)->get(),
            'recentOrders' => Order::with('buyer.user')->latest()->limit(5)->get(),
        ];
    }

    private function producerData(User $user): array
    {
        $producerId = $user->producerProfile?->id;
        $ordersQuery = $producerId
            ? Order::whereHas('items', fn ($query) => $query->where('producer_id', $producerId))
            : Order::query()->whereRaw('1 = 0');

        $reviewsQuery = $producerId
            ? Review::where('reviewable_type', ProducerProfile::class)->where('reviewable_id', $producerId)
            : Review::query()->whereRaw('1 = 0');

        return [
            'productsCount' => $producerId ? Product::where('producer_id', $producerId)->count() : 0,
            'ordersCount' => (clone $ordersQuery)->count(),
            'pendingOrdersCount' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'confirmedOrdersCount' => (clone $ordersQuery)->where('status', 'confirmed')->count(),
            'shippedOrdersCount' => (clone $ordersQuery)->where('status', 'shipped')->count(),
            'deliveredOrdersCount' => (clone $ordersQuery)->where('status', 'delivered')->count(),
            'transportRequestsCount' => (clone $ordersQuery)->has('transportRequests')->count(),
            'revenueTotal' => (clone $ordersQuery)->whereNotIn('status', ['cancelled'])->sum('total_amount'),
            'reviewsAverage' => round((float) $reviewsQuery->avg('rating'), 1),
            'reviewsCount' => $reviewsQuery->count(),
            'recentOrders' => (clone $ordersQuery)->with('buyer.user')->latest()->limit(5)->get(),
        ];
    }

    private function buyerData(User $user): array
    {
        $buyerId = $user->buyerProfile?->id;
        $ordersQuery = $buyerId
            ? Order::where('buyer_id', $buyerId)
            : Order::query()->whereRaw('1 = 0');

        return [
            'productsCount' => Product::where('status', 'disponible')->count(),
            'ordersCount' => (clone $ordersQuery)->count(),
            'pendingOrdersCount' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'transportRequestsCount' => (clone $ordersQuery)->whereHas('transportRequests')->count(),
            'revenueTotal' => (clone $ordersQuery)->whereNotIn('status', ['cancelled'])->sum('total_amount'),
            'recentOrders' => (clone $ordersQuery)->with('buyer.user')->latest()->limit(5)->get(),
        ];
    }

    private function transporterData(User $user): array
    {
        $transporterId = $user->transporterProfile?->id;
        $transportQuery = $transporterId
            ? TransportRequest::where('transporter_id', $transporterId)
            : TransportRequest::query();

        return [
            'productsCount' => Product::where('status', 'disponible')->count(),
            'vehiclesCount' => $transporterId ? TransportVehicule::where('transporter_id', $transporterId)->count() : 0,
            'ordersCount' => (clone $transportQuery)->count(),
            'pendingOrdersCount' => (clone $transportQuery)->where('status', 'pending')->count(),
            'transportRequestsCount' => (clone $transportQuery)->count(),
            'revenueTotal' => (clone $transportQuery)->where('status', 'accepted')->sum('final_cost'),
            'recentOrders' => (clone $transportQuery)->with('order.buyer.user')->latest()->limit(5)->get(),
        ];
    }
}
