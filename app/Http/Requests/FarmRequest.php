<?php

namespace App\Http\Requests;

use App\Models\Farm;
use Illuminate\Foundation\Http\FormRequest;

class FarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()?->role !== 'producer') {
            return false;
        }

        $farm = $this->route('farm');
        if (! $farm) {
            return true;
        }

        if (is_numeric($farm) || is_string($farm)) {
            $farm = Farm::find($farm);
        }

        return $farm ? $this->user()->can('update', $farm) : true;
    }

    public function rules(): array
    {
        $isPost = $this->isMethod('post');

        return [
            'name' => [$isPost ? 'required' : 'sometimes', 'string', 'max:255'],
            'province' => [$isPost ? 'required' : 'sometimes', 'string', 'max:100'],
            'commune' => [$isPost ? 'required' : 'sometimes', 'string', 'max:100'],
            'colline' => ['nullable', 'string', 'max:100'],
            'area_hectares' => ['nullable', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de l\'exploitation est obligatoire.',
            'province.required' => 'La province est obligatoire.',
            'commune.required' => 'La commune est obligatoire.',
            'area_hectares.min' => 'La superficie doit être supérieure à 0.',
        ];
    }
}
