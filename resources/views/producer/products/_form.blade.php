@csrf
@if($product->exists)
    @method('PUT')
@endif
<div class="crud-form-grid">
    <label>Nom du produit<input name="name" value="{{ old('name', $product->name) }}" required maxlength="255">@error('name')<small class="form-error">{{ $message }}</small>@enderror</label>
    <label>Catégorie<select name="category_id" required><option value="">Sélectionner une catégorie</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<small class="form-error">{{ $message }}</small>@enderror</label>
    <label>Description<textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>@error('description')<small class="form-error">{{ $message }}</small>@enderror</label>
    <div class="crud-form-grid crud-form-grid--three">
        <label>Quantité disponible<input name="quantity_available" type="number" min="0" step="0.01" value="{{ old('quantity_available', $product->quantity_available) }}" required>@error('quantity_available')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label>Unité<select name="unit" required>@foreach(['kg', 'g', 'l', 'ml', 'pcs'] as $unit)<option value="{{ $unit }}" @selected(old('unit', $product->unit ?: 'kg') === $unit)>{{ strtoupper($unit) }}</option>@endforeach</select></label>
        <label>Prix par unité<input name="price_per_unit" type="number" min="0" step="0.01" value="{{ old('price_per_unit', $product->price_per_unit) }}" required>@error('price_per_unit')<small class="form-error">{{ $message }}</small>@enderror</label>
    </div>
    <div class="crud-form-grid crud-form-grid--three">
        <label>Quantité minimale<input name="minimum_order_quantity" type="number" min="0" step="0.01" value="{{ old('minimum_order_quantity', $product->minimum_order_quantity ?: 1) }}" required></label>
        <label>Qualité<input name="quality_grade" value="{{ old('quality_grade', $product->quality_grade) }}" maxlength="100" placeholder="Ex. Premium"></label>
        <label>Statut<select name="status" required><option value="disponible" @selected(old('status', $product->status ?: 'disponible') === 'disponible')>Disponible</option><option value="indisponible" @selected(old('status', $product->status) === 'indisponible')>Indisponible</option></select></label>
    </div>
    <div class="crud-form-grid crud-form-grid--three">
        <label>Date de récolte<input name="harvest_date" type="date" value="{{ old('harvest_date', optional($product->harvest_date)->format('Y-m-d')) }}"></label>
        <label>Province<input name="province" value="{{ old('province', $product->province) }}" maxlength="100" required>@error('province')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label>Commune<input name="commune" value="{{ old('commune', $product->commune) }}" maxlength="100" required>@error('commune')<small class="form-error">{{ $message }}</small>@enderror</label>
    </div>
    <div class="crud-form-grid crud-form-grid--two">
        <label>Disponible à partir du<input name="available_from" type="date" value="{{ old('available_from', optional($product->available_from)->format('Y-m-d')) }}"></label>
        <label>Disponible jusqu’au<input name="available_until" type="date" value="{{ old('available_until', optional($product->available_until)->format('Y-m-d')) }}">@error('available_until')<small class="form-error">{{ $message }}</small>@enderror</label>
    </div>
    <label>Images <input name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple><small class="field-hint">JPG, PNG ou WebP, 5 Mo maximum par image.</small>@error('images.*')<small class="form-error">{{ $message }}</small>@enderror</label>
</div>
<div class="crud-form-actions"><a class="crud-button secondary" href="{{ $product->exists ? route('producer.products.show', $product) : route('producer.products.index') }}">Annuler</a><button class="crud-button primary" type="submit">{{ $product->exists ? 'Enregistrer les modifications' : 'Créer le produit' }}</button></div>
