<?php

namespace App\Policies;

use App\Models\TransportVehicule;
use App\Models\User;

class TransportVehiculePolicy
{
    public function view(User $user, TransportVehicule $vehicle): bool
    {
        return $vehicle->transporter?->user_id === $user->id;
    }

    public function update(User $user, TransportVehicule $vehicle): bool
    {
        return $this->view($user, $vehicle);
    }

    public function delete(User $user, TransportVehicule $vehicle): bool
    {
        return $this->view($user, $vehicle);
    }
}
