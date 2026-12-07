<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Auth\Access\Response;

class VeterinarianPolicy
{

    public function viewAny(User $user): bool
    {
        return $user->can('manageVeterinarians')
            || $user->can('updateOwnVeterinarian');
    }

    public function create(User $user): bool
    {
        return $user->can('manageVeterinarians');
    }

    // Редагування картки і переліку послуг
    public function update(User $user, Veterinarian $veterinarian): Response
    {
        if ($user->can('updateVeterinarian')) {
            return Response::allow();
        }

        return $user->can('updateOwnVeterinarian')
        && (int) $veterinarian->user_id === (int) $user->id
            ? Response::allow()
            : Response::deny('Ви можете редагувати лише власну картку ветеринара.');
    }

    public function delete(User $user, Veterinarian $veterinarian): bool
    {
        return $user->can('manageVeterinarians');
    }
}
