<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Convert common validation exceptions to Spanish messages
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, \Illuminate\Http\Request $request) {
            
            // Only return JSON if requested by the client
            if (!$request->expectsJson()) {
                return null;
            }

            // Create translated error messages
            $translatedErrors = [];
            foreach ($e->errors() as $field => $messages) {
                $translatedErrors[$field] = array_map(function ($message) {
                    // Replace common English validation messages with Spanish equivalents
                    $translations = [
                        'The given data was invalid.' => 'Los datos proporcionados no son válidos.',
                        'This field is required.' => 'Este campo es obligatorio.',
                        'The email must be a valid email address.' => 'El correo electrónico debe ser una dirección válida.',
                        'The password confirmation does not match.' => 'La confirmación de la contraseña no coincide.',
                        'The password must be at least 8 characters.' => 'La contraseña debe tener al menos 8 caracteres.',
                        'The selected :attribute is invalid.' => 'El :attribute seleccionado es inválido.',
                        'The :attribute field is required.' => 'El campo :attribute es obligatorio.',
                        'The :attribute must be a valid email address.' => 'El :attribute debe ser una dirección de correo válida.',
                        'The :attribute must be at least :min characters.' => 'El :attribute debe tener al menos :min caracteres.',
                        'The :attribute confirmation does not match.' => 'La confirmación de :attribute no coincide.',
                        'The :attribute must be :size characters.' => 'El :attribute debe tener :size caracteres.',
                        'The :attribute must be an integer.' => 'El :attribute debe ser un número entero.',
                        'The :attribute must be a number.' => 'El :attribute debe ser un número.',
                        'The :attribute must be a string.' => 'El :attribute debe ser una cadena de texto.',
                        'The :attribute must be a boolean.' => 'El :attribute debe ser verdadero o falso.',
                        'The :attribute has already been taken.' => 'El :attribute ya ha sido tomado.',
                        'The :attribute is not a valid UUID.' => 'El :attribute no es un UUID válido.',
                        'The :attribute must be a valid URL.' => 'El :attribute debe ser una URL válida.',
                        'The :attribute must be a valid date.' => 'El :attribute debe ser una fecha válida.',
                        'The :attribute field is required when :other is :value.' => 'El campo :attribute es obligatorio cuando :other es :value.',
                        'The :attribute field is required when :other is not :value.' => 'El campo :attribute es obligatorio cuando :other no es :value.',
                        'The :attribute field is required when :values is not present.' => 'El campo :attribute es obligatorio cuando :values no está presente.',
                        'The :attribute field is required when :values is present.' => 'El campo :attribute es obligatorio cuando :values está presente.',
                        'The :attribute field is required unless :other is in :values.' => 'El campo :attribute es obligatorio a menos que :other esté en :values.',
                        'The :attribute field is required with :values.' => 'El campo :attribute es obligatorio cuando :values está presente.',
                        'The :attribute field is required with all :values.' => 'El campo :attribute es obligatorio cuando todos :values están presentes.',
                        'The :attribute field is required without :values.' => 'El campo :attribute es obligatorio cuando :values no está presente.',
                        'The :attribute field is required without all :values.' => 'El campo :attribute es obligatorio cuando ninguno de :values están presentes.',
                        'The :attribute must be between :min and :max characters.' => 'El :attribute debe tener entre :min y :max caracteres.',
                        'The :attribute must be between :min and :max kilobytes.' => 'El :attribute debe tener entre :min y :max kilobytes.',
                        'The :attribute must be between :min and :max items.' => 'El :attribute debe tener entre :min y :max elementos.',
                        'The :attribute must be between :min and :max digits.' => 'El :attribute debe tener entre :min y :max dígitos.',
                        'The :attribute must be at least :min characters.' => 'El :attribute debe tener al menos :min caracteres.',
                        'The :attribute must be at least :min kilobytes.' => 'El :attribute debe tener al menos :min kilobytes.',
                        'The :attribute must be at least :min items.' => 'El :attribute debe tener al menos :min elementos.',
                        'The :attribute must be at least :min digits.' => 'El :attribute debe tener al menos :min dígitos.',
                        'The :attribute may not be greater than :max characters.' => 'El :attribute no debe tener más de :max caracteres.',
                        'The :attribute may not be greater than :max kilobytes.' => 'El :attribute no debe tener más de :max kilobytes.',
                        'The :attribute may not be greater than :max items.' => 'El :attribute no debe tener más de :max elementos.',
                        'The :attribute may not be greater than :max digits.' => 'El :attribute no debe tener más de :max dígitos.',
                        'The :attribute must be at least :min.' => 'El :attribute debe ser al menos :min.',
                        'The :attribute must be less than :value.' => 'El :attribute debe ser menor que :value.',
                        'The :attribute must be less than or equal :value.' => 'El :attribute debe ser menor o igual a :value.',
                        'The :attribute must be greater than :value.' => 'El :attribute debe ser mayor que :value.',
                        'The :attribute must be greater than or equal :value.' => 'El :attribute debe ser mayor o igual a :value.',
                        'The :attribute must be less than or equal to :max.' => 'El :attribute debe ser menor o igual a :max.',
                        'The :attribute must be greater than or equal to :min.' => 'El :attribute debe ser mayor o igual a :min.',
                        'The :attribute must contain :size items.' => 'El :attribute debe contener :size elementos.',
                        'The :attribute must be an array.' => 'El :attribute debe ser un arreglo.',
                        'The :attribute must be a file.' => 'El :attribute debe ser un archivo.',
                        'The :attribute must be an image.' => 'El :attribute debe ser una imagen.',
                        'The :attribute must be a number between :min and :max.' => 'El :attribute debe ser un número entre :min y :max.',
                        'The :attribute format is invalid.' => 'El formato de :attribute es inválido.',
                        'The :attribute field is required if :other is :value.' => 'El campo :attribute es obligatorio si :other es :value.',
                        'The :attribute field is required unless :other is :value.' => 'El campo :attribute es obligatorio a menos que :other sea :value.',
                    ];
                    
                    // Check if the message has a direct translation
                    if (isset($translations[$message])) {
                        return $translations[$message];
                    }
                    
                    return $message;
                }, $messages);
            }
            
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $translatedErrors
            ], $e->status);
        });
        
        // Handle other common exceptions and convert to Spanish ONLY for JSON requests
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Recurso no encontrado.'], 404);
            }
            return null;
        });
        
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Página no encontrada.'], 404);
            }
            return null;
        });
        
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Método no permitido.'], 405);
            }
            return null;
        });
        
        // Handle SQL exceptions
        $exceptions->render(function (\Illuminate\Database\QueryException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Error en la base de datos. Intente más tarde.'], 500);
            }
            return null;
        });
        
        // Handle general exceptions
        $exceptions->render(function (\Exception $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ha ocurrido un error inesperado. Intente nuevamente.'], 500);
            }
            return null;
        });
    })->create();