@csrf
@if($user->exists)
    @method('PUT')
@endif

<div class="crud-form-grid crud-form-grid--two">
    <label>Nom complet
        <input name="name" value="{{ old('name', $user->name) }}" required maxlength="255" placeholder="Ex: Jean Ndayizeye">
        @error('name')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Adresse email
        <input name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" placeholder="exemple@agrimarket.bi">
        @error('email')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid crud-form-grid--two">
    <label>Numéro de téléphone
        <input name="phone" type="tel" value="{{ old('phone', $user->phone) }}" maxlength="50" placeholder="+257 79 000 000">
        @error('phone')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Mot de passe {{ $user->exists ? '(Laisser vide pour conserver)' : '' }}
        <input name="password" type="password" {{ $user->exists ? '' : 'required' }} minlength="8" placeholder="••••••••">
        @error('password')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid crud-form-grid--two">
    <label>Rôle
        <select name="role" required>
            <option value="producer" @selected(old('role', $user->role ?: 'producer') === 'producer')>Producteur</option>
            <option value="buyer" @selected(old('role', $user->role) === 'buyer')>Acheteur</option>
            <option value="transporter" @selected(old('role', $user->role) === 'transporter')>Transporteur</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrateur</option>
        </select>
        @error('role')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Statut du compte
        <select name="status" required>
            <option value="active" @selected(old('status', $user->status ?: 'active') === 'active')>Actif</option>
            <option value="inactive" @selected(old('status', $user->status) === 'inactive')>Inactif</option>
        </select>
        @error('status')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-grid crud-form-grid--three">
    <label>Province
        <input name="province" value="{{ old('province', $user->province) }}" maxlength="100" placeholder="Ex: Ngozi">
        @error('province')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Commune
        <input name="commune" value="{{ old('commune', $user->commune) }}" maxlength="100" placeholder="Ex: Mwumba">
        @error('commune')<small class="form-error">{{ $message }}</small>@enderror
    </label>

    <label>Colline
        <input name="colline" value="{{ old('colline', $user->colline) }}" maxlength="100" placeholder="Ex: Buye">
        @error('colline')<small class="form-error">{{ $message }}</small>@enderror
    </label>
</div>

<div class="crud-form-actions">
    <a class="crud-button secondary" href="{{ $user->exists ? route('admin.users.show', $user) : route('admin.users.index') }}">Annuler</a>
    <button class="crud-button primary" type="submit">{{ $user->exists ? 'Enregistrer les modifications' : 'Créer l\'utilisateur' }}</button>
</div>
