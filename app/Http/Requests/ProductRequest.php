<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()?->role !== 'producer') {
            return false;
        }

        $product = $this->route('product');
        if (! $product) {
            return true;
        }

        if (is_numeric($product) || is_string($product)) {
            $product = Product::find($product);
        }

        return $product ? $this->user()->can('update', $product) : true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'category_id' => [$required, 'exists:categories,id'],
            'name' => [$required, 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity_available' => [$required, 'numeric', 'min:0'],
            'unit' => [$required, 'in:kg,g,l,ml,pcs'],
            'price_per_unit' => [$required, 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'minimum_order_quantity' => [$required, 'numeric', 'min:0'],
            'quality_grade' => ['nullable', 'string', 'max:100'],
            'harvest_date' => ['nullable', 'date'],
            'available_from' => ['nullable', 'date'],
            'available_until' => ['nullable', 'date', 'after_or_equal:available_from'],
            'province' => [$required, 'string', 'max:100'],
            'commune' => [$required, 'string', 'max:100'],
            'status' => [$required, 'in:disponible,indisponible'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée est invalide.',
            'name.required' => 'Le nom du produit est obligatoire.',
            'quantity_available.required' => 'La quantité disponible est obligatoire.',
            'quantity_available.min' => 'La quantité doit être supérieure ou égale à 0.',
            'price_per_unit.required' => 'Le prix unitaire est obligatoire.',
            'price_per_unit.min' => 'Le prix doit être supérieur ou égal à 0.',
            'province.required' => 'La province est obligatoire.',
            'commune.required' => 'La commune est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'available_until.after_or_equal' => 'La date de fin de disponibilité doit être postérieure ou égale à la date de début.',
            'images.*.image' => 'Chaque fichier doit être une image valide.',
            'images.*.mimes' => 'Les images doivent être au format jpg, jpeg, png ou webp.',
            'images.*.max' => 'La taille maximale d\'une image est de 5 Mo.',
        ];
    }
}
