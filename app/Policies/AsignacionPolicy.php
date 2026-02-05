<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Asignacion;
use Illuminate\Auth\Access\Response;

class AsignacionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Only Control Municipal can view assignments
        return $user->rol === 'control_municipal';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Asignacion $asignacion): bool
    {
        // Only Control Municipal can view assignments
        return $user->rol === 'control_municipal';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only Control Municipal can create assignments
        return $user->rol === 'control_municipal';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Asignacion $asignacion): bool
    {
        // Only Control Municipal can update assignments
        return $user->rol === 'control_municipal';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Asignacion $asignacion): bool
    {
        // Only Control Municipal can delete assignments
        return $user->rol === 'control_municipal';
    }
}