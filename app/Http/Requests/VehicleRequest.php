<?php

namespace App\Http\Requests;

use App\Models\TransportVehicule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()?->role !== 'transporter') {
            return false;
        }

        $vehicle = $this->route('vehicle');
        if (! $vehicle) {
            return true;
        }

        if (is_numeric($vehicle) || is_string($vehicle)) {
            $vehicle = TransportVehicule::find($vehicle);
        }

        return $vehicle ? $this->user()->can('update', $vehicle) : true;
    }

    public function rules(): array
    {
        $vehicleId = $this->route('vehicle')?->id ?? (is_numeric($this->route('vehicle')) ? $this->route('vehicle') : null);
        $isPost = $this->isMethod('post');

        return [
            'vehicle_type' => [$isPost ? 'required' : 'sometimes', 'string', 'max:50'],
            'registration_number' => [
                $isPost ? 'required' : 'sometimes',
                'string',
                'max:20',
                Rule::unique('transport_vehicules', 'registration_number')->ignore($vehicleId),
            ],
            'capacity' => [$isPost ? 'required' : 'sometimes', 'numeric', 'min:0.01'],
            'capacity_unit' => [$isPost ? 'required' : 'sometimes', 'string', 'max:20'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1970', 'max:' . (date('Y') + 1)],
            'status' => [$isPost ? 'required' : 'sometimes', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_type.required' => 'Le type de véhicule est obligatoire.',
            'registration_number.required' => 'Le numéro d\'immatriculation est obligatoire.',
            'registration_number.unique' => 'Ce numéro d\'immatriculation est déjà enregistré.',
            'capacity.required' => 'La capacité de chargement est obligatoire.',
            'capacity.min' => 'La capacité doit être supérieure à 0.',
            'capacity_unit.required' => 'L\'unité de capacité est obligatoire.',
            'status.required' => 'Le statut du véhicule est obligatoire.',
            'year.integer' => 'L\'année doit être une année valide.',
        ];
    }
}
