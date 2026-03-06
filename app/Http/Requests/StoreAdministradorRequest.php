<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdministradorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
    return [
        'nombres' => 'required|string|max:255',
        'correo' => 'required|email|unique:administradores,correo',
        'usuario' => 'required|unique:administradores,usuario',
        'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Validación de imagen
    ];
}

}
