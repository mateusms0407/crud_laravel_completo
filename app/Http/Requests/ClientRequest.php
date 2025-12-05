<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Permite que qualquer usuário autorizado faça a requisição
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:150',
            'telephone' => 'required|string|max:20',
            'address'   => 'required|string|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'O nome do cliente é obrigatório.',
            'name.string'        => 'O nome deve ser um texto.',
            'name.max'           => 'O nome não pode ultrapassar 150 caracteres.',

            'telephone.required' => 'O telefone é obrigatório.',
            'telephone.string'   => 'O telefone deve ser um texto.',
            'telephone.max'      => 'O telefone não pode ultrapassar 20 caracteres.',

            'address.required'   => 'O endereço é obrigatório.',
            'address.string'     => 'O endereço deve ser um texto.',
            'address.max'        => 'O endereço não pode ultrapassar 200 caracteres.',
        ];
    }
}