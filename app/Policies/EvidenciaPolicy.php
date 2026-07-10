<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Evidencia;
use Illuminate\Auth\Access\Response;

class EvidenciaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Only Serenazgo can view evidences
        return $user->rol === 'serenazgo';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Evidencia $evidencia): bool
    {
        // Only Serenazgo can view evidence related to their units
        if ($user->rol === 'serenazgo') {
            $unidadIds = $user->unidades()->pluck('id');
            return $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only Serenazgo can create evidence
        return $user->rol === 'serenazgo';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Evidencia $evidencia): bool
    {
        if ($user->rol === 'serenazgo') {
            $unidadIds = $user->unidades()->pluck('id');
            return $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        }

        if ($user->rol === 'ciudadano') {
            return $evidencia->incidencia->usuario_id === $user->id
                && $evidencia->ruta_archivo === null;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Evidencia $evidencia): bool
    {
        // Only Serenazgo can delete evidence related to their units
        if ($user->rol === 'serenazgo') {
            $unidadIds = $user->unidades()->pluck('id');
            return $evidencia->incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        }
        
        return false;
    }
}