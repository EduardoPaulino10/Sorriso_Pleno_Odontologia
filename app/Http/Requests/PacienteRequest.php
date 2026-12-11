<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $paciente = $this->route('paciente');

        return [
            'nome' => 'required|string|max:255',
            'cpf' => [
                'required',
                'string',
                'max:14',
                Rule::unique('pacientes', 'cpf')->ignore($paciente),
            ],
            'data_nascimento' => 'required|date|before:today',
            'telefone' => 'required|string|max:20',
            'tipo_atendimento' => 'required|in:convenio,particular'
        ];
    }
}
