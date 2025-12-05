<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Permite que qualquer usuário autorizado faça a requisição
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:150',
            'description' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'O nome do pacote é obrigatório.',
            'name.string'          => 'O nome deve ser um texto.',
            'name.max'             => 'O nome não pode ultrapassar 150 caracteres.',

            'description.required' => 'A descrição é obrigatória.',
            'description.string'   => 'A descrição deve ser um texto.',
            'description.max'      => 'A descrição não pode ultrapassar 255 caracteres.',
        ];
    }
}
