@csrf
@if($category->exists)
    @method('PUT')
@endif
<div class="crud-form-grid">
    <label>Nom de la catégorie
        <input name="name" value="{{ old('name', $category->name) }}" required maxlength="255" placeholder="Ex: Céréales, Légumineuses, Fruits...">
        @error('name')<small class="form-error">{{ $message }}</small>@enderror
    </label>
    <label>Description
        <textarea name="description" rows="4" placeholder="Description de la catégorie...">{{ old('description', $category->description) }}</textarea>
        @error('description')<small class="form-error">{{ $message }}</small>@enderror
    </label>
    <label>Statut
        <select name="status">
            <option value="active" @selected(old('status', $category->status ?: 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option>
        </select>
        @error('status')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>
<div class="crud-form-actions">
    <a class="crud-button secondary" href="{{ $category->exists ? route('admin.categories.show', $category) : route('admin.categories.index') }}">Annuler</a>
    <button class="crud-button primary" type="submit">{{ $category->exists ? 'Enregistrer les modifications' : 'Créer la catégorie' }}</button>
</div>
