<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RouteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Permite que qualquer usuário autorizado faça a requisição
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100',
            'origin'      => 'required|string|max:150',
            'destination' => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'O nome da rota é obrigatório.',
            'name.string'          => 'O nome da rota deve ser um texto.',
            'name.max'             => 'O nome da rota não pode ultrapassar 100 caracteres.',

            'origin.required'      => 'A origem é obrigatória.',
            'origin.string'        => 'A origem deve ser um texto.',
            'origin.max'           => 'A origem não pode ultrapassar 150 caracteres.',

            'destination.required' => 'O destino é obrigatório.',
            'destination.string'   => 'O destino deve ser um texto.',
            'destination.max'      => 'O destino não pode ultrapassar 150 caracteres.',
        ];
    }
}
