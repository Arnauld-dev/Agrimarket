<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Models\TransporterProfile;
use App\Models\TransportVehicule;
use Illuminate\Http\Request;

class TransporterVehicleController extends Controller
{
    public function index(Request $request)
    {
        $transporter = $this->transporterProfile($request);
        $vehicles = $transporter->vehicles()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->string('search') . '%';
                $query->where(function ($sub) use ($term) {
                    $sub->where('registration_number', 'like', $term)
                        ->orWhere('vehicle_type', 'like', $term)
                        ->orWhere('brand', 'like', $term)
                        ->orWhere('model', 'like', $term);
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->is('api/*')) {
            return response()->json($vehicles);
        }

        return view('transporter.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('transporter.vehicles.create', ['vehicle' => new TransportVehicule()]);
    }

    public function store(VehicleRequest $request)
    {
        $transporter = $this->transporterProfile($request);
        $data = $request->validated();
        $data['transporter_id'] = $transporter->id;

        $vehicle = TransportVehicule::create($data);

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Véhicule ajouté avec succès.',
                'data' => $vehicle,
            ], 201);
        }

        return redirect()->route('transporter.vehicles.index')->with('success', 'Véhicule ajouté avec succès.');
    }

    public function show(Request $request, TransportVehicule $vehicle)
    {
        $request->user()->can('view', $vehicle) || abort(403);

        if ($request->is('api/*')) {
            return response()->json($vehicle);
        }

        return view('transporter.vehicles.show', compact('vehicle'));
    }

    public function edit(Request $request, TransportVehicule $vehicle)
    {
        $request->user()->can('update', $vehicle) || abort(403);
        return view('transporter.vehicles.edit', compact('vehicle'));
    }

    public function update(VehicleRequest $request, TransportVehicule $vehicle)
    {
        $request->user()->can('update', $vehicle) || abort(403);
        $vehicle->update($request->validated());

        if ($request->is('api/*')) {
            return response()->json([
                'message' => 'Véhicule modifié avec succès.',
                'data' => $vehicle->fresh(),
            ]);
        }

        return redirect()->route('transporter.vehicles.show', $vehicle)->with('success', 'Véhicule modifié avec succès.');
    }

    public function destroy(Request $request, TransportVehicule $vehicle)
    {
        $request->user()->can('delete', $vehicle) || abort(403);
        $vehicle->delete();

        if ($request->is('api/*')) {
            return response()->json(['message' => 'Véhicule supprimé avec succès.']);
        }

        return redirect()->route('transporter.vehicles.index')->with('success', 'Véhicule supprimé avec succès.');
    }

    private function transporterProfile(Request $request): TransporterProfile
    {
        return $request->user()->transporterProfile()->firstOrCreate(['user_id' => $request->user()->id]);
    }
}
