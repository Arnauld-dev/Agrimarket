<?php

namespace App\Http\Controllers;

use App\Models\ProducerProfile;
use App\Models\Favorite;
use Illuminate\Http\Request;

class ProducerPublicController extends Controller
{
    public function show(ProducerProfile $producer)
    {
        $producer->load(['user', 'products' => function ($q) {
            $q->where('status', 'disponible')->with(['category', 'images'])->latest()->limit(12);
        }, 'farms']);

        $reviews = \App\Models\Review::where('reviewable_type', ProducerProfile::class)
            ->where('reviewable_id', $producer->id)
            ->where('status', 'approved')
            ->with('reviewer')
            ->latest()
            ->limit(10)
            ->get();

        $reviewsAvg   = round((float) $reviews->avg('rating'), 1);
        $isFavorited  = auth()->check()
            ? Favorite::where('user_id', auth()->id())
                ->where('producer_profile_id', $producer->id)
                ->exists()
            : false;

        return view('producers.show', compact('producer', 'reviews', 'reviewsAvg', 'isFavorited'));
    }
}
