<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncidenciaRequest;
use App\Models\Incidencia;
use App\Models\TipoIncidencia;
use App\Models\Unidad;
use App\Models\Evidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class IncidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Incidencia::class);
        $user = Auth::user();
        
        if ($user->rol === 'ciudadano') {
            // Ciudadanos can only see their own incidents
            $incidencias = Incidencia::where('usuario_id', $user->id)
                ->with(['tipoIncidencia', 'usuario', 'asignaciones.unidad'])
                ->latest()
                ->paginate(10);
            return view('paginas.incidencias.index', compact('incidencias'));
        } elseif ($user->rol === 'control_municipal') {
            // Control municipal can see all incidents with real-time data and management filters
            $query = Incidencia::with(['tipoIncidencia', 'usuario', 'asignaciones.unidad', 'evidencias']);
            
            // Apply Management Filters
            if ($request->filled('estado')) {
                if ($request->estado === 'cerradas') {
                    $query->whereIn('estado', ['atendido', 'no_procede']);
                } else if ($request->estado !== 'todas') {
                    $query->where('estado', $request->estado);
                }
            }
            
            if ($request->filled('tipo_incidencia_id')) {
                $query->where('tipo_incidencia_id', $request->tipo_incidencia_id);
            }
            
            if ($request->filled('prioridad')) {
                $query->where('prioridad', $request->prioridad);
            }
            
            if ($request->filled('zona')) {
                $query->where('zona', 'like', '%' . $request->zona . '%');
            }
            
            if ($request->filled('fecha')) {
                switch ($request->fecha) {
                    case 'hoy':
                        $query->whereDate('fecha_registro', today());
                        break;
                    case 'semana':
                        $query->whereBetween('fecha_registro', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'mes':
                        $query->whereMonth('fecha_registro', now()->month);
                        break;
                }
            }

            // For the map, we want more markers than the paginated table (top 50 filtered)
            $incidenciasMapa = (clone $query)->latest()->take(50)->get();

            $incidencias = $query->latest()->paginate(10)->withQueryString();
            
            // Get incident counts for statistics cards (ignoring filters for overall status)
            $counts = [
                'pendientes' => Incidencia::where('estado', 'pendiente')->count(),
                'asignados' => Incidencia::where('estado', 'asignado')->count(),
                'en_proceso' => Incidencia::where('estado', 'en_proceso')->count(),
                'atendidos' => Incidencia::where('estado', 'atendido')->count(),
            ];

            // Get unit statistics for real-time monitoring
            $unidadesDisponibles = Unidad::where('disponible', true)->count();
            $unidadesOcupadas = Unidad::where('disponible', false)->count();
            $unidadesFueraServicio = Unidad::where('estado_actual', 'fuera_servicio')->count();
            
            // Get statistics by incident type
            $estadisticasTipos = Incidencia::selectRaw('tipo_incidencia_id, count(*) as total')
                ->with('tipoIncidencia')
                ->groupBy('tipo_incidencia_id')
                ->orderByDesc('total')
                ->get();
                
            // Get statistics by geographic zone
            $estadisticasZonas = Incidencia::selectRaw('zona, count(*) as total')
                ->whereNotNull('zona')
                ->groupBy('zona')
                ->orderByDesc('total')
                ->get();

            // Get all units for assignment and map display
            $unidades = Unidad::all();
            
            // Get all incident types for filters
            $tiposIncidencia = TipoIncidencia::all();

            return view('paginas.control-municipal.index', compact(
                'incidencias', 
                'incidenciasMapa',
                'counts',
                'unidadesDisponibles', 
                'unidadesOcupadas', 
                'unidadesFueraServicio',
                'tiposIncidencia',
                'estadisticasTipos',
                'estadisticasZonas',
                'unidades'
            ));
        } elseif ($user->rol === 'serenazgo') {
            // Serenazgo can see incidents assigned to their units
            $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
            $incidencias = Incidencia::whereHas('asignaciones', function($query) use ($unidadIds) {
                $query->whereIn('unidad_id', $unidadIds);
            })
            ->with(['tipoIncidencia', 'usuario', 'asignaciones.unidad'])
            ->latest()
            ->paginate(10);
            return view('paginas.incidencias.index', compact('incidencias'));
        } else {
            $incidencias = Incidencia::with(['tipoIncidencia', 'usuario', 'asignaciones.unidad'])
                ->latest()
                ->paginate(10);
            return view('paginas.incidencias.index', compact('incidencias'));
        }
    }

    /**
     * Display incidents for the authenticated user (ciudadano)
     */
    public function misIncidencias()
    {
        // Redirect citizens to the unified dashboard view
        return redirect()->route('dashboard');
    }

    /**
     * Validate citizen evidence quality and content
     */
    private function validateCitizenEvidence($file, $type, $fail)
    {
        $user = Auth::user();
        
        // Only apply enhanced validation for citizens
        if ($user->rol !== 'ciudadano') {
            return;
        }

        try {
            if ($type === 'foto') {
                $this->validatePhotoQuality($file, $fail);
            } elseif ($type === 'video') {
                $this->validateVideoQuality($file, $fail);
            }
        } catch (Exception $e) {
            $fail('Error al validar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Validate photo quality and detect inappropriate content
     */
    private function validatePhotoQuality($file, $fail)
    {
        // Check if file exists and is readable
        if (!$file || !is_readable($file->getPathname())) {
            $fail('No se puede leer el archivo de imagen.');
            return;
        }

        try {
            // Get image information
            $imageInfo = getimagesize($file->getPathname());
            
            if (!$imageInfo) {
                $fail('El archivo no es una imagen válida.');
                return;
            }
            
            // Check image dimensions (minimum size)
            $width = $imageInfo[0];
            $height = $imageInfo[1];
            
            if ($width < 400 || $height < 300) {
                $fail('La imagen es demasiado pequeña. Debe tener al menos 400x300 píxeles.');
                return;
            }
            
            // Check if image is not corrupted by attempting to read it
            if ($file->getSize() == 0) {
                $fail('La imagen está corrupta o vacía.');
                return;
            }
            
            // Check file size (already validated by Laravel, but double-check)
            $fileSizeMB = $file->getSize() / (1024 * 1024);
            if ($fileSizeMB > 10) {
                $fail('La imagen excede el tamaño máximo permitido de 10MB.');
                return;
            }
            
            // Basic content moderation checks
            $this->basicContentModerationSimple($file, $fail);
            
        } catch (Exception $e) {
            $fail('Formato de imagen no válido o corrupto.');
        }
    }

    /**
     * Validate video quality
     */
    private function validateVideoQuality($file, $fail)
    {
        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = ['mp4', 'mov', 'avi', 'wmv', 'webm'];
        
        if (!in_array($extension, $allowedExtensions)) {
            $fail('Formato de video no permitido. Use MP4, MOV, AVI, WMV o WEBM.');
            return;
        }

        // Check if file is not empty
        if ($file->getSize() == 0) {
            $fail('El archivo de video está vacío.');
            return;
        }

        // Check duration (basic check - you might want to use FFmpeg for precise duration)
        // For now, we'll just check file size as a proxy
        $fileSizeMB = $file->getSize() / (1024 * 1024);
        if ($fileSizeMB > 50) {
            $fail('El video excede el tamaño máximo permitido de 50MB.');
            return;
        }

        // Check if filename suggests it's a valid recording (not renamed system files)
        $filename = strtolower($file->getClientOriginalName());
        $suspiciousPatterns = ['screenshot', 'screen shot', 'captura', 'copy', 'backup', 'old', 'temp'];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($filename, $pattern) !== false) {
                $fail('El video parece ser una captura de pantalla o archivo temporal. Por favor, suba un video de grabación real del incidente.');
                return;
            }
        }
    }

    /**
     * Simple content moderation checks without external libraries
     */
    private function basicContentModerationSimple($file, $fail)
    {
        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($extension, $allowedExtensions)) {
            $fail('Formato de imagen no permitido. Use JPG, JPEG, PNG o GIF.');
            return;
        }
        
        // Check if it's actually an image by reading the mime type
        $mimeType = $file->getMimeType();
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
        
        if (!in_array($mimeType, $allowedMimeTypes)) {
            $fail('El archivo no es una imagen válida.');
            return;
        }
        
        // Check for suspicious filenames
        $filename = strtolower($file->getClientOriginalName());
        $suspiciousPatterns = ['default', 'placeholder', 'sample', 'test', 'demo', 'icon', 'logo'];
        
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($filename, $pattern) !== false) {
                $fail('El nombre del archivo sugiere que no es una foto real del incidente. Por favor, suba una imagen auténtica.');
                return;
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Incidencia::class);
        $tiposIncidencia = TipoIncidencia::all();
        $unidades = Unidad::where('disponible', true)->get();
        return view('paginas.incidencias.create', compact('tiposIncidencia', 'unidades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIncidenciaRequest $request)
    {
        $this->authorize('create', Incidencia::class);
        
        // Validate that at least one file is uploaded
        if (!$request->hasFile('fotos') && !$request->hasFile('videos')) {
            return redirect()->back()
                ->withErrors(['archivos' => 'Debe subir al menos una foto o un video como evidencia'])
                ->withInput();
        }

        // Enhanced validation for citizen evidence
        if ($request->hasFile('fotos') || $request->hasFile('videos')) {
            // Validate photos
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $foto) {
                    try {
                        $this->validateCitizenEvidence($foto, 'foto', function($message) {
                            throw new Exception($message);
                        });
                    } catch (Exception $e) {
                        return redirect()->back()
                            ->withErrors(['fotos' => $e->getMessage()])
                            ->withInput();
                    }
                }
            }

            // Validate videos
            if ($request->hasFile('videos')) {
                foreach ($request->file('videos') as $video) {
                    try {
                        $this->validateCitizenEvidence($video, 'video', function($message) {
                            throw new Exception($message);
                        });
                    } catch (Exception $e) {
                        return redirect()->back()
                            ->withErrors(['videos' => $e->getMessage()])
                            ->withInput();
                    }
                }
            }
        }

        // Validate GPS coordinates
        if (!$request->latitud || !$request->longitud) {
            return redirect()->route('ciudadano.incidencias.create')
                ->withErrors(['general' => 'Debe obtener la ubicación GPS para reportar la incidencia'])
                ->withInput();
        }

        try {
            // Generate unique incident code - safe sequential (no breaks if records are deleted)
            $today = now()->format('Ymd');
            $prefix = 'INC-' . $today . '-';
            $lastCode = Incidencia::where('codigo_incidencia', 'like', $prefix . '%')
                ->max('codigo_incidencia');
            if ($lastCode) {
                $lastSeq = (int) substr($lastCode, -4);
                $nextSeq = $lastSeq + 1;
            } else {
                $nextSeq = 1;
            }
            $codigoIncidencia = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);

            // Determine intervention sector based on GPS coordinates
            $latitud  = (float) $request->latitud;
            $longitud = (float) $request->longitud;
            $areaIntervencion = $this->determinarSector($latitud, $longitud);

            // Create incident with automatic user data
            $incidencia = Incidencia::create([
                'codigo_incidencia'  => $codigoIncidencia,
                'tipo_incidencia_id' => $request->tipo_incidencia_id,
                'descripcion'        => $request->descripcion,
                'latitud'            => $request->latitud,
                'longitud'           => $request->longitud,
                'precision_gps'      => $request->precision_gps,
                'area_intervencion'  => $areaIntervencion,
                'tipo_usuario'       => 'ciudadano',
                'codigo_usuario'     => Auth::user()->email,
                'estado'             => 'pendiente',
                'fecha_registro'     => now(),
                'usuario_id'         => Auth::id(),
            ]);

            // Handle photos upload
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $foto) {
                    $path = $foto->store('incidencias/fotos', 'public');
                    
                    // Create evidence record
                    Evidencia::create([
                        'incidencia_id' => $incidencia->id,
                        'usuario_id' => Auth::id(),
                        'unidad_id' => null,
                        'tipo' => 'foto',
                        'ruta_archivo' => $path,
                        'descripcion' => "Foto de evidencia #" . ($index + 1),
                        'fecha_registro' => now(),
                    ]);
                }
            }

            // Handle videos upload
            if ($request->hasFile('videos')) {
                foreach ($request->file('videos') as $index => $video) {
                    $path = $video->store('incidencias/videos', 'public');
                    
                    // Create evidence record
                    Evidencia::create([
                        'incidencia_id' => $incidencia->id,
                        'usuario_id' => Auth::id(),
                        'unidad_id' => null,
                        'tipo' => 'video',
                        'ruta_archivo' => $path,
                        'descripcion' => "Video de evidencia #" . ($index + 1),
                        'fecha_registro' => now(),
                    ]);
                }
            }

            return redirect()->route('ciudadano.incidencias.create')->with('success', 'Tu reporte ha sido registrado con código ' . $codigoIncidencia . '. El equipo de serenazgo fue notificado y se pondrá en contacto pronto.');
            
        } catch (\Exception $e) {
            return redirect()->route('ciudadano.incidencias.create')
                ->withErrors(['general' => 'Ha ocurrido un error al registrar la incidencia. Por favor, inténtelo nuevamente.'])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Incidencia $incidencia)
    {
        $this->authorize('view', $incidencia);
        $user = Auth::user();
        
        // Ciudadano users can only see their own incidents
        if ($user->rol === 'ciudadano' && $incidencia->usuario_id != $user->id) {
            abort(403, 'Acceso no autorizado');
        }
        
        // Serenazgo users can only see incidents assigned to their units
        if ($user->rol === 'serenazgo') {
            $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
            $isAssignedToUserUnit = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
            if (!$isAssignedToUserUnit) {
                abort(403, 'Este incidente no está asignado a ninguna de sus unidades');
            }
        }
        
        $incidencia->load(['tipoIncidencia', 'usuario', 'asignaciones.usuarioRegistro', 'asignaciones.unidad', 'evidencias']);

        // Línea de tiempo y métricas de tiempo (zona America/Lima)
        $timelineEvents = $incidencia->getTimelineEvents();
        $tiempos = $incidencia->getTiemposResumen();

        // Use tracking view for citizens, detailed view for other roles
        if ($user->rol === 'ciudadano') {
            return view('paginas.incidencias.tracking', compact('incidencia', 'timelineEvents', 'tiempos'));
        }
        return view('paginas.incidencias.show', compact('incidencia', 'timelineEvents', 'tiempos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incidencia $incidencia)
    {
        $this->authorize('update', $incidencia);
        $user = Auth::user();
        
        // Ciudadano users are not allowed to edit their incidents after registration
        if ($user->rol === 'ciudadano') {
            abort(403, 'Los ciudadanos no pueden editar incidencias registradas. Si desea cancelar el reporte, utilice la opción Eliminar (solo disponible para incidencias pendientes).');
        }
        
        // Control municipal can edit incidents
        if ($user->rol === 'control_municipal') {
            // Allow editing
        }
        
        // Serenazgo users cannot edit incidents directly, only update status
        if ($user->rol === 'serenazgo') {
            abort(403, 'Los usuarios de serenazgo no pueden editar directamente los incidentes');
        }
        
        $tiposIncidencia = TipoIncidencia::all();
        $unidades = Unidad::where('disponible', true)->get();
        return view('paginas.incidencias.edit', compact('incidencia', 'tiposIncidencia', 'unidades'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incidencia $incidencia)
    {
        $this->authorize('update', $incidencia);
        $user = Auth::user();
        
        // Ciudadano users can only update their own incidents
        if ($user->rol === 'ciudadano' && $incidencia->usuario_id != $user->id) {
            abort(403, 'Acceso no autorizado');
        }
        
        // Control municipal can update incidents
        if ($user->rol === 'control_municipal') {
            $request->validate([
                'estado' => 'required|in:asignado',
            ]);

            if ($incidencia->estado !== 'pendiente') {
                return redirect()->back()->withErrors([
                    'estado' => 'Solo puede asignar incidencias en estado pendiente.',
                ]);
            }

            $incidencia->update([
                'estado' => $request->estado,
            ]);

            return redirect()
                ->route('control-municipal.incidencias.show', $incidencia->id)
                ->with('success', 'Estado del incidente actualizado correctamente.');
        }
        
        // Serenazgo users cannot update incidents directly, only update status
        if ($user->rol === 'serenazgo') {
            abort(403, 'Los usuarios de serenazgo no pueden actualizar directamente los incidentes');
        }
        
        $request->validate([
            'tipo_incidencia_id' => 'required|exists:tipos_incidencias,id',
            'descripcion' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
            'precision_gps' => 'required|in:alta,media,baja',
            'estado' => 'required|in:pendiente,asignado,en_proceso,atendido,no_procede,cerrado',
        ]);

        $incidencia->update([
            'tipo_incidencia_id' => $request->tipo_incidencia_id,
            'descripcion' => $request->descripcion,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'precision_gps' => $request->precision_gps,
            'estado' => $request->estado,
        ]);

        return redirect()->route('ciudadano.incidencias.show', $incidencia->id)->with('success', 'Incidente actualizado correctamente.');
    }

    /**
     * Update status of an incident (for serenazgo users)
     */
    public function actualizarEstado(Request $request, Incidencia $incidencia)
    {
        $user = Auth::user();
        
        // Check if user is serenazgo and incident is assigned to their unit
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Verify that incident is assigned to a unit that belongs to this user
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $isAssignedToUserUnit = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        
        if (!$isAssignedToUserUnit) {
            abort(403, 'Este incidente no está asignado a ninguna de sus unidades');
        }
        
        $request->validate([
            'estado' => 'required|in:en_proceso,atendido',
            'comentarios_actualizacion' => 'nullable|string',
        ]);
        
        // Validate state transitions according to new flow
        if ($incidencia->estado !== 'asignado' && $request->estado === 'en_proceso') {
            abort(403, 'Solo se puede iniciar el proceso de incidentes asignados');
        }
        
        if ($incidencia->estado !== 'en_proceso' && $request->estado === 'atendido') {
            abort(403, 'Solo se puede cerrar incidentes que están en proceso');
        }

        if ($request->estado === 'atendido' && !$incidencia->evidencias()->exists()) {
            return redirect()->back()->withErrors([
                'estado' => 'No puede cerrar la incidencia sin evidencia registrada.',
            ]);
        }
        
        $incidencia->estado = $request->estado;
        
        // Update appropriate timestamp based on status
        switch($request->estado) {
            case 'en_proceso':
                $incidencia->fecha_llegada = now(); // When serenazgo arrives at scene
                break;
            case 'atendido':
                $incidencia->fecha_cierre = now();
                break;
        }
        
        $incidencia->save();
        
        // Update unit availability when incident is closed
        if ($request->estado === 'atendido') {
            $asignacion = $incidencia->asignaciones()
                ->whereIn('unidad_id', $unidadIds)
                ->first();
            
            if ($asignacion) {
                // Mark unit as available again
                $unidad = $asignacion->unidad;
                $unidad->disponible = true;
                $unidad->save();
            }
        }
        
        return redirect()->back()->with('success', 'Estado del incidente actualizado correctamente.');
    }

    /**
     * Get incident data for AJAX requests
     */
    public function getDatosIncidencia(Incidencia $incidencia)
    {
        $user = Auth::user();
        
        // Only serenazgo users can access this endpoint
        if ($user->rol !== 'serenazgo') {
            return response()->json(['error' => 'Acceso no autorizado'], 403);
        }
        
        // Ensure the incident is assigned to the user's unit
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        $isAssignedToUserUnit = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->exists();
        
        if (!$isAssignedToUserUnit) {
            return response()->json(['error' => 'Incidente no asignado a sus unidades'], 403);
        }
        
        // Load incident with citizen data
        $incidencia->load(['usuario', 'tipoIncidencia']);
        
        return response()->json([
            'codigo_incidencia' => $incidencia->codigo_incidencia,
            'tipo_incidencia' => $incidencia->tipoIncidencia->nombre ?? 'N/A',
            'descripcion' => $incidencia->descripcion,
            'latitud' => $incidencia->latitud,
            'longitud' => $incidencia->longitud,
            'precision_gps' => $incidencia->precision_gps,
            'fecha_registro' => $incidencia->fecha_registro->format('d/m/Y H:i'),
            'ciudadano' => [
                'nombre' => $incidencia->usuario->name ?? 'N/A',
                'email' => $incidencia->usuario->email ?? 'N/A',
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incidencia $incidencia)
    {
        $this->authorize('delete', $incidencia);
        $user = Auth::user();
        
        // Ciudadano users can only delete their own incidents and only if they are not yet processed
        if ($user->rol === 'ciudadano') {
            if ($incidencia->usuario_id != $user->id) {
                abort(403, 'Acceso no autorizado');
            }
            
            // Security Rule: Only delete if not assigned or in process
            if (!in_array($incidencia->estado, ['pendiente', 'en_evaluacion'])) {
                return redirect()->back()->with('error_modal', 'No se puede eliminar una incidencia que ya está siendo procesada o ha sido resuelta.');
            }
        }
        
        // Control municipal can delete incidents
        if ($user->rol === 'control_municipal') {
            // Allow deletion
        }
        
        // Serenazgo users cannot delete incidents
        if ($user->rol === 'serenazgo') {
            abort(403, 'Los usuarios de serenazgo no pueden eliminar incidentes');
        }
        
        $incidencia->delete();
        
        // Redirect based on user role
        if ($user->rol === 'ciudadano') {
            return redirect()->route('ciudadano.incidencias.index')->with('success', 'Incidente eliminado correctamente.');
        } elseif ($user->rol === 'control_municipal') {
            return redirect()->route('control-municipal.incidencias.index')->with('success', 'Incidente eliminado correctamente.');
        } elseif ($user->rol === 'serenazgo') {
            return redirect()->route('serenazgo.incidencias.index')->with('success', 'Incidente eliminado correctamente.');
        } else {
            return redirect()->route('incidencias.index')->with('success', 'Incidente eliminado correctamente.');
        }
    }
    
    /**
     * Iniciar atención de una incidencia (Serenazgo - Operaciones de Campo)
     */
    public function iniciarAtencion(Incidencia $incidencia)
    {
        $user = Auth::user();
        
        // Verificar que sea serenazgo
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Verificar que la incidencia esté en estado 'asignado'
        if ($incidencia->estado !== 'asignado') {
            return redirect()->back()->with('error', 'Solo se puede iniciar la atención de incidencias en estado Asignado.');
        }

        // Buscar la asignación activa de esta incidencia
        // Primero intentamos por unidades del usuario, y si no, por cualquier asignación activa
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        
        if ($unidadIds->isNotEmpty()) {
            $asignacion = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->first();
        } else {
            // Si el usuario no tiene unidades asignadas en la tabla unidades,
            // buscamos cualquier asignación activa de la incidencia
            $asignacion = $incidencia->asignaciones()->latest()->first();
        }
        
        if (!$asignacion) {
            return redirect()->back()->with('error', 'Esta incidencia no tiene ninguna asignación activa.');
        }
        
        // Actualizar estado de la incidencia y registrar fecha de inicio de intervención
        $incidencia->update([
            'estado'        => 'en_proceso',
            'fecha_llegada' => now(),
        ]);

        // Actualizar estado de la asignación y línea de tiempo
        $lineaTiempo = $asignacion->linea_tiempo ?? [];
        if (is_string($lineaTiempo)) {
            $lineaTiempo = json_decode($lineaTiempo, true) ?? [];
        }
        $lineaTiempo['inicio_atencion'] = now()->toISOString();

        $asignacion->update([
            'estado_actual' => 'en_proceso',
            'linea_tiempo'  => json_encode($lineaTiempo),
        ]);

        return redirect()->back()->with('success', '✅ Atención iniciada correctamente. La incidencia ahora está en proceso.');
    }
    
    /**
     * Finalizar intervención de una incidencia (Serenazgo - Operaciones de Campo)
     */
    public function finalizarIntervencion(Incidencia $incidencia)
    {
        $user = Auth::user();
        
        // Verificar que sea serenazgo
        if ($user->rol !== 'serenazgo') {
            abort(403, 'Acceso no autorizado');
        }
        
        // Verificar que la incidencia esté en proceso
        if ($incidencia->estado !== 'en_proceso') {
            return redirect()->back()->with('error', 'La incidencia debe estar en proceso para finalizarse.');
        }
        
        // Buscar la asignación activa
        $unidadIds = Unidad::where('usuario_id', $user->id)->pluck('id');
        
        if ($unidadIds->isNotEmpty()) {
            $asignacion = $incidencia->asignaciones()->whereIn('unidad_id', $unidadIds)->first();
        } else {
            $asignacion = $incidencia->asignaciones()->latest()->first();
        }
        
        if (!$asignacion) {
            return redirect()->back()->with('error_modal', 'Esta incidencia no tiene ninguna asignación activa. Verifica que la incidencia haya sido asignada a tu unidad.');
        }
        
        // Actualizar estado de la incidencia y registrar fecha de cierre
        $incidencia->update([
            'estado'       => 'atendido',
            'fecha_cierre' => now(),
        ]);

        // Actualizar estado y línea de tiempo de la asignación
        $lineaTiempo = $asignacion->linea_tiempo ?? [];
        if (is_string($lineaTiempo)) {
            $lineaTiempo = json_decode($lineaTiempo, true) ?? [];
        }
        $lineaTiempo['cierre'] = now()->toISOString();

        $asignacion->update([
            'estado_actual' => 'atendido',
            'linea_tiempo'  => json_encode($lineaTiempo),
        ]);

        // Marcar unidad como disponible
        if ($asignacion->unidad) {
            $asignacion->unidad->update(['disponible' => true]);
        }

        return redirect()->back()->with('success', '✅ Intervención finalizada correctamente. La incidencia ha sido atendida.');
    }

    /**
     * Determina el sector de intervención basado en coordenadas GPS.
     * Usa distancia de Haversine al centroide de cada sector predefinido.
     */
    private function determinarSector(float $lat, float $lng): string
    {
        // Sectores con sus centroides aproximados (ajustar a la geografía real del distrito)
        $sectores = [
            'Sector 1 - Norte'          => [-6.7500, -79.8400],
            'Sector 2 - Sur'            => [-6.8000, -79.8400],
            'Sector 3 - Este'           => [-6.7700, -79.8200],
            'Sector 4 - Centro Histórico' => [-6.7700, -79.8400],
            'Sector 5 - Oeste'          => [-6.7700, -79.8600],
        ];

        $sectorMasCercano = 'Sector General';
        $distanciaMinima  = PHP_FLOAT_MAX;

        foreach ($sectores as $nombre => [$sLat, $sLng]) {
            // Haversine simplificado
            $dLat = deg2rad($lat - $sLat);
            $dLng = deg2rad($lng - $sLng);
            $a = sin($dLat / 2) ** 2 +
                 cos(deg2rad($sLat)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;
            $distancia = 2 * asin(sqrt($a)) * 6371; // km

            if ($distancia < $distanciaMinima) {
                $distanciaMinima  = $distancia;
                $sectorMasCercano = $nombre;
            }
        }

        return $sectorMasCercano;
    }
}