<?php

namespace App\Providers;

use App\Models\Incidencia;
use App\Models\Asignacion;
use App\Models\Evidencia;
use App\Policies\IncidenciaPolicy;
use App\Policies\AsignacionPolicy;
use App\Policies\EvidenciaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Incidencia::class => IncidenciaPolicy::class,
        Asignacion::class => AsignacionPolicy::class,
        Evidencia::class => EvidenciaPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        //
    }
}