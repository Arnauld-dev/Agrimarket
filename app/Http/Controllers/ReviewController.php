<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Review::with(['reviewer', 'reviewable', 'order'])->latest()->paginate(15));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate(['reviewer_id' => ['required', 'exists:users,id'], 'reviewable_type' => ['required', 'string'], 'reviewable_id' => ['required', 'integer'], 'order_id' => ['nullable', 'exists:orders,id'], 'rating' => ['required', 'integer', 'between:1,5'], 'comment' => ['nullable', 'string']]);
        return response()->json(Review::create($data), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        return response()->json($review->load(['reviewer', 'reviewable', 'order']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $review = Review::findOrFail($id);
        $review->update($request->validate(['rating' => ['sometimes', 'integer', 'between:1,5'], 'comment' => ['nullable', 'string'], 'status' => ['sometimes', 'in:pending,approved,rejected']]));
        return response()->json($review->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Review::findOrFail($id)->delete();
        return response()->noContent();
    }
}
