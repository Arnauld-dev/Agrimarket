@csrf
@if($farm->exists)
    @method('PUT')
@endif

<div class="crud-form-grid crud-form-grid--two">
    <div class="crud-form-full">
        <label>Nom de l'exploitation *
            <input name="name" value="{{ old('name', $farm->name) }}" required maxlength="255" placeholder="Ex: Ferme de Ngozi, Plantation Karusi...">
        </label>
        @error('name')<span class="crud-field-error">{{ $message }}</span>@enderror
    </div>

    <label>Superficie (hectares)
        <input type="number" step="0.01" min="0" name="area_hectares" value="{{ old('area_hectares', $farm->area_hectares) }}" placeholder="Ex: 2.50">
    </label>
    @error('area_hectares')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Province
        <input name="province" value="{{ old('province', $farm->province) }}" maxlength="100" placeholder="Ex: Ngozi, Gitega, Bujumbura...">
    </label>
    @error('province')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Commune
        <input name="commune" value="{{ old('commune', $farm->commune) }}" maxlength="100" placeholder="Ex: Ngozi, Mwumba...">
    </label>
    @error('commune')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Zone
        <input name="zone" value="{{ old('zone', $farm->zone) }}" maxlength="100" placeholder="Ex: Zone Centre, Buye...">
    </label>
    @error('zone')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Colline
        <input name="colline" value="{{ old('colline', $farm->colline) }}" maxlength="100" placeholder="Ex: Colline Muremera...">
    </label>
    @error('colline')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Latitude GPS
        <input type="number" step="0.00000001" min="-90" max="90" name="latitude" value="{{ old('latitude', $farm->latitude) }}" placeholder="Ex: -2.9075">
    </label>
    @error('latitude')<span class="crud-field-error">{{ $message }}</span>@enderror

    <label>Longitude GPS
        <input type="number" step="0.00000001" min="-180" max="180" name="longitude" value="{{ old('longitude', $farm->longitude) }}" placeholder="Ex: 29.8306">
    </label>
    @error('longitude')<span class="crud-field-error">{{ $message }}</span>@enderror
</div>

<div class="crud-form-actions">
    <a class="crud-button secondary" href="{{ route('producer.farms.index') }}">Annuler</a>
    <button class="crud-button primary" type="submit">{{ $farm->exists ? 'Enregistrer les modifications' : 'Créer l\'exploitation' }}</button>
</div>
