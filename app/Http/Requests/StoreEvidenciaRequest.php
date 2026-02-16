<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvidenciaRequest extends FormRequest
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
            'fotos' => 'nullable|array|max:5',
            'fotos.*' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:10240', // Max 10MB
            'videos' => 'nullable|array|max:3',
            'videos.*' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200', // Max 50MB
            'descripcion' => 'nullable|string|max:500',
            'incidencia_id' => 'required|exists:incidencias,id',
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
            'descripcion.string' => 'La descripción debe ser un texto válido.',
            'descripcion.max' => 'La descripción no puede exceder los :max caracteres.',
            'incidencia_id.required' => 'La incidencia es obligatoria.',
            'incidencia_id.exists' => 'La incidencia seleccionada no es válida.',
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
            'fotos' => 'fotos',
            'videos' => 'videos',
            'descripcion' => 'descripción',
            'incidencia_id' => 'incidencia',
        ];
    }
}