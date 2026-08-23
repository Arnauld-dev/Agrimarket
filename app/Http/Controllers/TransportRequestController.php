<?php

namespace App\Http\Controllers;

use App\Models\TransportRequest;
use Illuminate\Http\Request;

class TransportRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(TransportRequest::with(['order', 'transporter.user', 'deliveries'])->latest()->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['order_id' => ['required', 'exists:orders,id'], 'pickup_address' => ['required', 'string'], 'pickup_province' => ['required', 'string'], 'pickup_commune' => ['required', 'string'], 'delivery_address' => ['required', 'string'], 'delivery_province' => ['required', 'string'], 'delivery_commune' => ['required', 'string'], 'requested_date' => ['required', 'date'], 'estimated_cost' => ['required', 'numeric', 'min:0'], 'notes' => ['nullable', 'string']]);
        return response()->json(TransportRequest::create($data)->load('order'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(TransportRequest $transportRequest)
    {
        return response()->json($transportRequest->load(['order', 'transporter.user', 'deliveries']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transportRequest = TransportRequest::findOrFail($id);
        $transportRequest->update($request->validate(['transporter_id' => ['nullable', 'exists:transporter_profiles,id'], 'final_cost' => ['nullable', 'numeric', 'min:0'], 'status' => ['sometimes', 'in:pending,accepted,rejected'], 'notes' => ['nullable', 'string']]));
        return response()->json($transportRequest->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TransportRequest::findOrFail($id)->delete();
        return response()->noContent();
    }
}
