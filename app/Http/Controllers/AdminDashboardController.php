<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProducerProfile;
use App\Models\Report;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'usersCount'          => User::count(),
            'producersCount'      => User::where('role', 'producer')->count(),
            'buyersCount'         => User::where('role', 'buyer')->count(),
            'productsCount'       => Product::count(),
            'activeProductsCount' => Product::where('status', 'disponible')->count(),
            'ordersCount'         => Order::count(),
            'pendingOrdersCount'  => Order::where('status', 'pending')->count(),
            'revenueTotal'        => Order::whereIn('status', ['delivered', 'confirmed', 'shipped'])->sum('total_amount'),
            'pendingProducers'    => ProducerProfile::where('verification_status', 'pending')->with('user')->latest()->limit(5)->get(),
            'recentOrders'        => Order::with('buyer.user')->latest()->limit(8)->get(),
            'reportsCount'        => \Illuminate\Support\Facades\Schema::hasTable('reports') ? Report::where('status', 'pending')->count() : 0,
        ];

        return view('admin.dashboard', $data);
    }
}
