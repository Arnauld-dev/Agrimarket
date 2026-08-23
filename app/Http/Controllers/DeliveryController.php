<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Delivery::with('transportRequest.order')->latest()->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['transport_request_id' => ['required', 'exists:transport_requests,id'], 'estimated_arrival_at' => ['nullable', 'date'], 'delivery_code' => ['required', 'string', 'max:50']]);
        return response()->json(Delivery::create($data)->load('transportRequest'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Delivery $delivery)
    {
        return response()->json($delivery->load('transportRequest.order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $delivery = Delivery::findOrFail($id);
        $delivery->update($request->validate(['status' => ['required', 'in:pending,in_transit,delivered,failed'], 'receiver_name' => ['nullable', 'string'], 'receiver_phone' => ['nullable', 'string'], 'delivered_at' => ['nullable', 'date']]));
        return response()->json($delivery->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
