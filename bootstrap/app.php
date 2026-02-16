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
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e) {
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
                        'The :attribute field is required when :values is present.' => 'El campo :attribute es obligatorio cuando :values está presente.',
                        'The :attribute field is required when :values is not present.' => 'El campo :attribute es obligatorio cuando :values no está presente.',
                        'The :attribute field is required when :values are present.' => 'El campo :attribute es obligatorio cuando :values están presentes.',
                        'The :attribute field is required when :values are not present.' => 'El campo :attribute es obligatorio cuando :values no están presentes.',
                        'The :attribute may not be greater than :max.' => 'El :attribute no debe ser mayor que :max.',
                        'The :attribute may not have more than :max items.' => 'El :attribute no debe tener más de :max elementos.',
                        'The :attribute may not have more than :max characters.' => 'El :attribute no debe tener más de :max caracteres.',
                        'The :attribute may not have more than :max kilobytes.' => 'El :attribute no debe tener más de :max kilobytes.',
                        'The :attribute may not have more than :max digits.' => 'El :attribute no debe tener más de :max dígitos.',
                        'The :attribute must be less than or equal to :max.' => 'El :attribute debe ser menor o igual a :max.',
                        'The :attribute must be greater than or equal to :min.' => 'El :attribute debe ser mayor o igual a :min.',
                        'The :attribute must be an integer.' => 'El :attribute debe ser un número entero.',
                        'The :attribute must be a number.' => 'El :attribute debe ser un número.',
                        'The :attribute must be a string.' => 'El :attribute debe ser una cadena de texto.',
                        'The :attribute must be a boolean.' => 'El :attribute debe ser verdadero o falso.',
                        'The :attribute must be a valid UUID.' => 'El :attribute debe ser un UUID válido.',
                        'The :attribute must be a valid URL.' => 'El :attribute debe ser una URL válida.',
                        'The :attribute must be a valid date.' => 'El :attribute debe ser una fecha válida.',
                        'The :attribute must be a valid IP address.' => 'El :attribute debe ser una dirección IP válida.',
                        'The :attribute must be a valid IPv4 address.' => 'El :attribute debe ser una dirección IPv4 válida.',
                        'The :attribute must be a valid IPv6 address.' => 'El :attribute debe ser una dirección IPv6 válida.',
                        'The :attribute must be a valid MAC address.' => 'El :attribute debe ser una dirección MAC válida.',
                        'The :attribute must be a valid JSON string.' => 'El :attribute debe ser una cadena JSON válida.',
                        'The :attribute must be a valid credit card number.' => 'El :attribute debe ser un número de tarjeta de crédito válido.',
                        'The :attribute must be a valid ISBN number.' => 'El :attribute debe ser un número ISBN válido.',
                        'The :attribute must be a valid ISBN-10 number.' => 'El :attribute debe ser un número ISBN-10 válido.',
                        'The :attribute must be a valid ISBN-13 number.' => 'El :attribute debe ser un número ISBN-13 válido.',
                        'The :attribute must be a valid phone number.' => 'El :attribute debe ser un número de teléfono válido.',
                        'The :attribute must be a valid currency amount.' => 'El :attribute debe ser un monto de moneda válido.',
                        'The :attribute must be a valid latitude.' => 'El :attribute debe ser una latitud válida.',
                        'The :attribute must be a valid longitude.' => 'El :attribute debe ser una longitud válida.',
                        'The :attribute must be a valid geographic coordinate.' => 'El :attribute debe ser una coordenada geográfica válida.',
                        'The :attribute must be a valid geographic location.' => 'El :attribute debe ser una ubicación geográfica válida.',
                        'The :attribute must be a valid geographic point.' => 'El :attribute debe ser un punto geográfico válido.',
                        'The :attribute must be a valid geographic polygon.' => 'El :attribute debe ser un polígono geográfico válido.',
                        'The :attribute must be a valid geographic linestring.' => 'El :attribute debe ser una línea geográfica válida.',
                        'The :attribute must be a valid geographic multipoint.' => 'El :attribute debe ser un multipunto geográfico válido.',
                        'The :attribute must be a valid geographic multilinestring.' => 'El :attribute debe ser una multilinea geográfica válida.',
                        'The :attribute must be a valid geographic multipolygon.' => 'El :attribute debe ser un multipolígono geográfico válido.',
                        'The :attribute must be a valid geographic geometrycollection.' => 'El :attribute debe ser una colección de geometría geográfica válida.',
                        'The :attribute must be a valid geographic geometry.' => 'El :attribute debe ser una geometría geográfica válida.',
                        'The :attribute must be a valid geographic spatial.' => 'El :attribute debe ser un espacio geográfico válido.',
                        'The :attribute must be a valid geographic spatial reference.' => 'El :attribute debe ser una referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference system.' => 'El :attribute debe ser un sistema de referencia espacial geográfica válido.',
                        'The :attribute must be a valid geographic spatial reference identifier.' => 'El :attribute debe ser un identificador de referencia espacial geográfica válido.',
                        'The :attribute must be a valid geographic spatial reference code.' => 'El :attribute debe ser un código de referencia espacial geográfica válido.',
                        'The :attribute must be a valid geographic spatial reference name.' => 'El :attribute debe ser un nombre de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference description.' => 'El :attribute debe ser una descripción de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference authority.' => 'El :attribute debe ser una autoridad de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference organization.' => 'El :attribute debe ser una organización de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference contact.' => 'El :attribute debe ser un contacto de referencia espacial geográfica válido.',
                        'The :attribute must be a valid geographic spatial reference address.' => 'El :attribute debe ser una dirección de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference phone.' => 'El :attribute debe ser un teléfono de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference email.' => 'El :attribute debe ser un correo electrónico de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference website.' => 'El :attribute debe ser un sitio web de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference url.' => 'El :attribute debe ser una URL de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference uri.' => 'El :attribute debe ser una URI de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference identifier.' => 'El :attribute debe ser un identificador de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference code.' => 'El :attribute debe ser un código de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference name.' => 'El :attribute debe ser un nombre de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference description.' => 'El :attribute debe ser una descripción de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference authority.' => 'El :attribute debe ser una autoridad de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference organization.' => 'El :attribute debe ser una organización de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference contact.' => 'El :attribute debe ser un contacto de referencia espacial geográfica válido.',
                        'The :attribute must be a valid geographic spatial reference address.' => 'El :attribute debe ser una dirección de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference phone.' => 'El :attribute debe ser un teléfono de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference email.' => 'El :attribute debe ser un correo electrónico de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference website.' => 'El :attribute debe ser un sitio web de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference url.' => 'El :attribute debe ser una URL de referencia espacial geográfica válida.',
                        'The :attribute must be a valid geographic spatial reference uri.' => 'El :attribute debe ser una URI de referencia espacial geográfica válida.',
                    ];
                    
                    // Check if the message has a direct translation
                    if (isset($translations[$message])) {
                        return $translations[$message];
                    }
                    
                    // Return original message if no translation found
                    return $message;
                }, $messages);
            }
            
            // Return a JSON response with translated errors for API calls
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $translatedErrors
            ], $e->status);
        });
        
        // Handle other common exceptions and convert to Spanish
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Recurso no encontrado.'
            ], 404);
        });
        
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return response()->json([
                'message' => 'Página no encontrada.'
            ], 404);
        });
        
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e) {
            return response()->json([
                'message' => 'Método no permitido.'
            ], 405);
        });
        
        // Handle SQL exceptions
        $exceptions->render(function (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'message' => 'Error en la base de datos. Intente más tarde.'
            ], 500);
        });
        
        // Handle general exceptions
        $exceptions->render(function (\Exception $e) {
            return response()->json([
                'message' => 'Ha ocurrido un error inesperado. Intente nuevamente.'
            ], 500);
        });
    })->create();