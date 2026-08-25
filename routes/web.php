<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\TransportRequest;
use App\Models\Message;
use App\Models\User;
use App\Models\Review;
use App\Models\ProducerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::all();
    $popularProducts = Product::with('images')
    ->latest()
    ->take(6)
    ->get();
    return view('welcome',compact('categories','popularProducts'));
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', \App\Http\Controllers\AdminCategoryController::class);
});

Route::middleware(['auth', 'role:producer'])->prefix('producer')->name('producer.')->group(function () {
    Route::get('/products', [\App\Http\Controllers\ProductController::class, 'producerIndex'])->name('products.index');
    Route::get('/products/create', [\App\Http\Controllers\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [\App\Http\Controllers\ProductController::class, 'producerShow'])->name('products.show');
    Route::get('/products/{product}/edit', [\App\Http\Controllers\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
});

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    $user = $request->user();
    $producerId = $user->producerProfile?->id;
    $buyerId = $user->buyerProfile?->id;
    $ordersQuery = $producerId
        ? Order::whereHas('items', fn ($query) => $query->where('producer_id', $producerId))
        : Order::when($buyerId, fn ($query) => $query->where('buyer_id', $buyerId));
    $reviewsQuery = $producerId ? Review::where('reviewable_type', ProducerProfile::class)->where('reviewable_id', $producerId) : Review::query()->whereRaw('1 = 0');

    $data = [
        'productsCount' => $producerId ? Product::where('producer_id', $producerId)->count() : Product::where('status', 'disponible')->count(),
        'ordersCount' => (clone $ordersQuery)->count(),
        'pendingOrdersCount' => (clone $ordersQuery)->where('status', 'pending')->count(),
        'transportRequestsCount' => $producerId ? (clone $ordersQuery)->has('transportRequests')->count() : (clone $ordersQuery)->whereHas('transportRequests')->count(),
        'revenueTotal' => $producerId ? (clone $ordersQuery)->sum('total_amount') : (clone $ordersQuery)->sum('total_amount'),
        'reviewsAverage' => round((float) $reviewsQuery->avg('rating'), 1),
        'reviewsCount' => $reviewsQuery->count(),
        'recentOrders' => (clone $ordersQuery)->with('buyer.user')->latest()->limit(5)->get(),
    ];

    return view($request->user()->role === 'producer' ? 'dashboard-producer' : 'dashboard', $data);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/marketplace', function (\Illuminate\Http\Request $request) {
    $products = Product::with(['category', 'producer.user'])
        ->where('status', 'disponible')
        ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%' . $request->string('search') . '%'))
        ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
        ->when($request->filled('province'), fn ($query) => $query->where('province', $request->string('province')))
        ->latest()->paginate(12)->withQueryString();
    return view('marketplace', ['products' => $products, 'categories' => Category::where('status', 'active')->orderBy('name')->get()]);
})->middleware('auth')->name('marketplace');

Route::get('/products/{product}', function (Product $product) {
    $product->load(['category', 'producer.user', 'images']);
    return view('product-show', compact('product'));
})->middleware('auth')->name('products.show');

Route::middleware('auth')->group(function () {
    Route::middleware('role:buyer')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/{product}', [CartController::class, 'store'])->name('cart.store');
        Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
        Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [CartController::class, 'confirm'])->name('checkout.confirm');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/orders', function (\Illuminate\Http\Request $request) {
        $status = $request->string('status')->toString();
        $user = $request->user();
        $producerId = $user->producerProfile?->id;
        $buyerId = $user->buyerProfile?->id;
        $orders = Order::with('buyer.user')
            ->when($producerId, fn ($query) => $query->whereHas('items', fn ($items) => $items->where('producer_id', $producerId)))
            ->when(! $producerId && $buyerId, fn ($query) => $query->where('buyer_id', $buyerId))
            ->when(in_array($status, ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'], true), fn ($query) => $query->where('status', $status))
            ->latest()->paginate(15)->withQueryString();
        return view('orders', compact('orders', 'status'));
    })->name('orders.index');
    Route::get('/orders/{order}', function (\Illuminate\Http\Request $request, Order $order) {
        $allowed = $order->buyer?->user_id === $request->user()->id || $order->items()->where('producer_id', $request->user()->producerProfile?->id)->exists();
        abort_unless($allowed, 403);
        return view('order-show', compact('order'));
    })->name('orders.show');
    Route::patch('/orders/{order}/status', function (\Illuminate\Http\Request $request, Order $order) {
        $allowed = $order->buyer?->user_id === $request->user()->id 
            || $order->items()->where('producer_id', $request->user()->producerProfile?->id)->exists()
            || $request->user()->role === 'admin';
        abort_unless($allowed, 403);
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,shipped,delivered,cancelled']
        ]);
        $order->status = $data['status'];
        if ($data['status'] === 'confirmed' && !$order->confirmed_at) {
            $order->confirmed_at = now();
        } elseif ($data['status'] === 'delivered' && !$order->delivered_at) {
            $order->delivered_at = now();
        } elseif ($data['status'] === 'cancelled' && !$order->canceled_at) {
            $order->canceled_at = now();
        }
        $order->save();
        return redirect()->route('orders.show', $order)->with('status', 'Statut de la commande mis à jour.');
    })->name('orders.updateStatus');
    Route::get('/messages', function (Request $request) {
        $contacts = User::where('id', '!=', $request->user()->id)->orderBy('name')->get();
        $selectedContact = $contacts->firstWhere('id', $request->integer('with')) ?? $contacts->first();
        $messages = $selectedContact ? Message::where(function ($query) use ($request, $selectedContact) { $query->where('sender_id', $request->user()->id)->where('receiver_id', $selectedContact->id); })->orWhere(function ($query) use ($request, $selectedContact) { $query->where('sender_id', $selectedContact->id)->where('receiver_id', $request->user()->id); })->with(['sender', 'receiver'])->orderBy('sent_at')->get() : collect();
        if ($selectedContact) { Message::where('sender_id', $selectedContact->id)->where('receiver_id', $request->user()->id)->update(['read_at' => now(), 'status' => 'read']); }
        return view('messages', compact('contacts', 'selectedContact', 'messages'));
    })->name('messages.index');
    Route::post('/messages', function (Request $request) {
        $data = $request->validate(['receiver_id' => ['required', 'exists:users,id', 'different:' . $request->user()->id], 'message' => ['required', 'string', 'max:2000'], 'order_id' => ['nullable', 'exists:orders,id']]);
        Message::create(['sender_id' => $request->user()->id, 'receiver_id' => $data['receiver_id'], 'message' => $data['message'], 'order_id' => $data['order_id'] ?? null, 'sent_at' => now(), 'status' => 'unread']);
        return redirect()->route('messages.index', ['with' => $data['receiver_id']]);
    })->name('messages.store');
    Route::get('/transport-requests', function (Request $request) {
        $user = $request->user();
        $transportRequests = TransportRequest::with(['order', 'transporter.user'])
            ->when($user->transporterProfile, fn ($query) => $query->where('transporter_id', $user->transporterProfile->id))
            ->when(! $user->transporterProfile, fn ($query) => $query->whereHas('order', function ($order) use ($user) {
                $order->where('buyer_id', $user->buyerProfile?->id)->orWhereHas('items', fn ($items) => $items->where('producer_id', $user->producerProfile?->id));
            }))
            ->latest()->paginate(12);
        return view('transport-requests', compact('transportRequests'));
    })->name('transport-requests.index');
    Route::middleware('role:buyer,producer')->group(function () {
        Route::get('/transport-requests/create', function (Request $request) {
        $orders = Order::when($request->user()->buyerProfile, fn ($query) => $query->where('buyer_id', $request->user()->buyerProfile->id))
            ->when($request->user()->producerProfile, fn ($query) => $query->orWhereHas('items', fn ($items) => $items->where('producer_id', $request->user()->producerProfile->id)))
            ->latest()->get();
        return view('transport-request-create', compact('orders'));
        })->name('transport-requests.create');
        Route::post('/transport-requests', function (Request $request) {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'pickup_address' => ['required', 'string'],
            'pickup_province' => ['required', 'string'],
            'pickup_commune' => ['required', 'string'],
            'delivery_address' => ['required', 'string'],
            'delivery_province' => ['required', 'string'],
            'delivery_commune' => ['required', 'string'],
            'requested_date' => ['required', 'date', 'after_or_equal:today'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $order = Order::findOrFail($data['order_id']);
        $allowed = $order->buyer?->user_id === $request->user()->id || $order->items()->where('producer_id', $request->user()->producerProfile?->id)->exists();
        abort_unless($allowed, 403);
        TransportRequest::create($data);
        return redirect()->route('transport-requests.index')->with('status', 'Demande de transport créée.');
        })->name('transport-requests.store');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
