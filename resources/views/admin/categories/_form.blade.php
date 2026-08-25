@csrf
@if($category->exists)@method('PUT')@endif
<div class="crud-form-grid">
    <label>Nom<input name="name" value="{{ old('name', $category->name) }}" required maxlength="255">@error('name')<small class="form-error">{{ $message }}</small>@enderror</label>
    <label>Description<textarea name="description" rows="5">{{ old('description', $category->description) }}</textarea></label>
    @if($category->exists)<label>Statut<select name="status"><option value="active" @selected(old('status', $category->status) === 'active')>Active</option><option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option></select></label>@endif
</div>
<div class="crud-form-actions"><a class="crud-button secondary" href="{{ $category->exists ? route('admin.categories.show', $category) : route('admin.categories.index') }}">Annuler</a><button class="crud-button primary" type="submit">{{ $category->exists ? 'Enregistrer les modifications' : 'Créer la catégorie' }}</button></div>
