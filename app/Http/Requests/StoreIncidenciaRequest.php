<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncidenciaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tipo_incidencia_id' => 'required|exists:tipos_incidencias,id',
            'descripcion' => 'required|string|max:1000',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
            'precision_gps' => 'nullable|string|max:20',
            'fotos' => 'nullable|array|max:5',
            'fotos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:10240', // Max 10MB
            'videos' => 'nullable|array|max:3',
            'videos.*' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200', // Max 50MB
        ];
    }

    /**
     * Get custom messages for validation errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'tipo_incidencia_id.required' => 'El tipo de incidencia es obligatorio.',
            'tipo_incidencia_id.exists' => 'El tipo de incidencia seleccionado no es válido.',
            'descripcion.required' => 'La descripción del incidente es obligatoria.',
            'descripcion.string' => 'La descripción debe ser un texto válido.',
            'descripcion.max' => 'La descripción no puede exceder los :max caracteres.',
            'latitud.required' => 'La latitud es obligatoria.',
            'latitud.numeric' => 'La latitud debe ser un valor numérico.',
            'latitud.between' => 'La latitud debe estar entre -90 y 90 grados.',
            'longitud.required' => 'La longitud es obligatoria.',
            'longitud.numeric' => 'La longitud debe ser un valor numérico.',
            'longitud.between' => 'La longitud debe estar entre -180 y 180 grados.',
            'precision_gps.string' => 'La precisión GPS debe ser un texto válido.',
            'precision_gps.max' => 'La precisión GPS no puede exceder los :max caracteres.',
            'fotos.array' => 'Las fotos deben ser un arreglo válido.',
            'fotos.max' => 'No puede subir más de :max fotos.',
            'fotos.*.file' => 'Cada foto debe ser un archivo válido.',
            'fotos.*.mimes' => 'Las fotos deben ser archivos de tipo: :values.',
            'fotos.*.max' => 'Cada foto no puede exceder los :max kilobytes.',
            'videos.array' => 'Los videos deben ser un arreglo válido.',
            'videos.max' => 'No puede subir más de :max videos.',
            'videos.*.file' => 'Cada video debe ser un archivo válido.',
            'videos.*.mimes' => 'Los videos deben ser archivos de tipo: :values.',
            'videos.*.max' => 'Cada video no puede exceder los :max kilobytes.',
        ];
    }

    /**
     * Get custom attributes for validation errors.
     *
     * @return array
     */
    public function attributes(): array
    {
        return [
            'tipo_incidencia_id' => 'tipo de incidencia',
            'descripcion' => 'detalles del incidente reportado',
            'latitud' => 'latitud',
            'longitud' => 'longitud',
            'precision_gps' => 'precisión GPS',
            'fotos' => 'fotos',
            'videos' => 'videos',
        ];
    }
}