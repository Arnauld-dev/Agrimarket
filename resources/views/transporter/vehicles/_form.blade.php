@csrf
@if($vehicle->exists)
    @method('PUT')
@endif

<div class="crud-form-grid crud-form-grid--two">
    <label>Type de véhicule
        <input name="vehicle_type" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" required maxlength="50" placeholder="Ex: Camionnette, Camion 10T, Moto-cargo, Fourgonnette...">
        @error('vehicle_type')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Numéro d'immatriculation
        <input name="registration_number" value="{{ old('registration_number', $vehicle->registration_number) }}" required maxlength="20" placeholder="Ex: IT-1234-A">
        @error('registration_number')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid crud-form-grid--two">
    <label>Capacité de chargement
        <input name="capacity" type="number" step="0.01" min="0.01" value="{{ old('capacity', $vehicle->capacity) }}" required placeholder="Ex: 3.5">
        @error('capacity')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Unité de capacité
        <select name="capacity_unit" required>
            <option value="Tonnes" @selected(old('capacity_unit', $vehicle->capacity_unit ?: 'Tonnes') === 'Tonnes')>Tonnes</option>
            <option value="Kg" @selected(old('capacity_unit', $vehicle->capacity_unit) === 'Kg')>Kg</option>
            <option value="Sacs" @selected(old('capacity_unit', $vehicle->capacity_unit) === 'Sacs')>Sacs</option>
            <option value="Litres" @selected(old('capacity_unit', $vehicle->capacity_unit) === 'Litres')>Litres</option>
            <option value="Caisses" @selected(old('capacity_unit', $vehicle->capacity_unit) === 'Caisses')>Caisses</option>
        </select>
        @error('capacity_unit')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid crud-form-grid--three">
    <label>Marque
        <input name="brand" value="{{ old('brand', $vehicle->brand) }}" maxlength="100" placeholder="Ex: Toyota, Isuzu, Daihatsu...">
        @error('brand')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Modèle
        <input name="model" value="{{ old('model', $vehicle->model) }}" maxlength="100" placeholder="Ex: Dyna, Forward, Hilux...">
        @error('model')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Année
        <input name="year" type="number" min="1970" max="{{ date('Y') + 1 }}" value="{{ old('year', $vehicle->year) }}" placeholder="Ex: 2018">
        @error('year')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid">
    <label>Statut
        <select name="status" required>
            <option value="active" @selected(old('status', $vehicle->status ?: 'active') === 'active')>Actif (Disponible pour transport)</option>
            <option value="inactive" @selected(old('status', $vehicle->status) === 'inactive')>Inactif (En maintenance / Indisponible)</option>
        </select>
        @error('status')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-actions">
    <a class="crud-button secondary" href="{{ $vehicle->exists ? route('transporter.vehicles.show', $vehicle) : route('transporter.vehicles.index') }}">Annuler</a>
    <button class="crud-button primary" type="submit">{{ $vehicle->exists ? 'Enregistrer les modifications' : 'Ajouter le véhicule' }}</button>
</div>
