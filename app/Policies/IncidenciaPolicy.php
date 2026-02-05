<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Incidencia;
use Illuminate\Auth\Access\Response;

class IncidenciaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Control Municipal can view all incidents
        if ($user->rol === 'control_municipal') {
            return true;
        }

        // Serenazgo can view incidents assigned to their units
        if ($user->rol === 'serenazgo') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Incidencia $incidencia): bool
    {
        // Ciudadano can view their own incidents
        if ($user->rol === 'ciudadano' && $incidencia->usuario_id === $user->id) {
            return true;
        }
        
        // Control Municipal can view any incident
        if ($user->rol === 'control_municipal') {
            return true;
        }
        
        // Serenazgo can view incidents assigned to their units
        if ($user->rol === 'serenazgo') {
            $unidadIds = $user->unidades()->pluck('id');
            return $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Ciudadano can create incidents
        return $user->rol === 'ciudadano';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Incidencia $incidencia): bool
    {
        // Ciudadano can update their own incidents
        if ($user->rol === 'ciudadano' && $incidencia->usuario_id === $user->id) {
            return true;
        }
        
        // Control Municipal can update any incident
        if ($user->rol === 'control_municipal') {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Incidencia $incidencia): bool
    {
        // Ciudadano can delete their own incidents
        if ($user->rol === 'ciudadano' && $incidencia->usuario_id === $user->id) {
            return true;
        }
        
        // Control Municipal can delete any incident
        if ($user->rol === 'control_municipal') {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can assign units to the incident.
     */
    public function assignUnit(User $user, Incidencia $incidencia): bool
    {
        // Only Control Municipal can assign units
        return $user->rol === 'control_municipal';
    }

    /**
     * Determine whether the user can add evidence to the incident.
     */
    public function addEvidence(User $user, Incidencia $incidencia): bool
    {
        // Only Serenazgo can add evidence (and only for assigned incidents)
        if ($user->rol === 'serenazgo') {
            $unidadIds = $user->unidades()->pluck('id');
            return $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        }
        
        return false;
    }
}