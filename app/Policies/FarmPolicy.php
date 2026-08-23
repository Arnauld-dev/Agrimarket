<?php

namespace App\Policies;

use App\Models\Farm;
use App\Models\User;

class FarmPolicy
{
    public function view(User $user, Farm $farm): bool
    {
        return $farm->producer?->user_id === $user->id;
    }

    public function update(User $user, Farm $farm): bool
    {
        return $this->view($user, $farm);
    }

    public function delete(User $user, Farm $farm): bool
    {
        return $this->view($user, $farm);
    }
}
