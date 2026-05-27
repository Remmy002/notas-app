<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NotaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;  // sin autenticación por ahora
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    

    public function rules(): array
    {
        return [
            'titulo'    => 'required|string|max:120',
            'contenido' => 'required|string',
            'categoria' => 'required|in:Personal,Trabajo,Estudio,Ideas',
            'fijada'    => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'    => 'El título es obligatorio.',
            'titulo.max'         => 'El título no puede superar los 120 caracteres.',
            'contenido.required' => 'El contenido es obligatorio.',
            'categoria.required' => 'Debes seleccionar una categoría.',
            'categoria.in'       => 'La categoría elegida no es válida.',
        ];
    }

    
}
