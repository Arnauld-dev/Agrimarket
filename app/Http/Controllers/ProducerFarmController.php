<?php

namespace App\Http\Controllers;

use App\Http\Requests\FarmRequest;
use App\Models\Farm;
use App\Models\ProducerProfile;
use Illuminate\Http\Request;

class ProducerFarmController extends Controller
{
    public function index(Request $request)
    {
        $producer = $this->producerProfile($request);
        $farms = $producer->farms()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('province', 'like', $term)
                        ->orWhere('commune', 'like', $term);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->is('api/*')) {
            return response()->json($farms);
        }

        return view('producer.farms.index', compact('farms'));
    }

    public function create()
    {
        return view('producer.farms.create', ['farm' => new Farm()]);
    }

    public function store(FarmRequest $request)
    {
        $producer = $this->producerProfile($request);
        $data = $request->validated();
        $data['producer_id'] = $producer->id;

        $farm = Farm::create($data);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Exploitation ajoutee avec succes.',
                'data' => $farm,
            ], 201);
        }

        return redirect()->route('producer.farms.index')->with('success', 'Exploitation ajoutee avec succes.');
    }

    public function show(Request $request, Farm $farm)
    {
        $request->user()->can('view', $farm) || abort(403);

        if ($request->is('api/*')) {
            return response()->json($farm);
        }

        return view('producer.farms.show', compact('farm'));
    }

    public function edit(Request $request, Farm $farm)
    {
        $request->user()->can('update', $farm) || abort(403);
        return view('producer.farms.edit', compact('farm'));
    }

    public function update(FarmRequest $request, Farm $farm)
    {
        $request->user()->can('update', $farm) || abort(403);
        $farm->update($request->validated());

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Exploitation modifiee avec succes.',
                'data' => $farm->fresh(),
            ]);
        }

        return redirect()->route('producer.farms.show', $farm)->with('success', 'Exploitation modifiee avec succes.');
    }

    public function destroy(Request $request, Farm $farm)
    {
        $request->user()->can('delete', $farm) || abort(403);
        $farm->delete();

        if ($request->is('api/*')) {
            return response()->json(['message' => 'Exploitation supprimee avec succes.']);
        }

        return redirect()->route('producer.farms.index')->with('success', 'Exploitation supprimee avec succes.');
    }

    private function producerProfile(Request $request): ProducerProfile
    {
        return $request->user()->producerProfile()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['producer_type' => 'individual']
        );
    }
}
