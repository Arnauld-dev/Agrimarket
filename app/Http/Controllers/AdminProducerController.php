<?php

namespace App\Http\Controllers;

use App\Models\ProducerProfile;
use App\Models\User;
use Illuminate\Http\Request;

class AdminProducerController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status', 'all')->toString();


        //display producers with user on panel admin
        $producers = ProducerProfile::with(['user', 'products'])

            ->when($status !== 'all', fn ($q) => $q->where('verification_status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.producers.index', compact('producers', 'status'));
    }

    public function show(ProducerProfile $producer)
    {
        $producer->load(['user', 'products.category', 'farms']);

        return view('admin.producers.show', compact('producer'));
    }

    public function verify(Request $request, ProducerProfile $producer)
    {
        $data = $request->validate([
            'verification_status' => ['required', 'in:verified,rejected,pending'],
        ]);

        //to update producers
        $producer->update([
            'verification_status' => $data['verification_status'],
            'verified_at' => $data['verification_status'] === 'verified' ? now() : null,
        ]);


        // matching data for status verfication

        $label = match($data['verification_status']) {
            'verified' => 'vérifié',
            'rejected' => 'rejeté',
            default    => 'remis en attente',
        };


        return redirect()->route('admin.producers.show', $producer)->with('status', "Producteur {$label} avec succès.");
    }
}
