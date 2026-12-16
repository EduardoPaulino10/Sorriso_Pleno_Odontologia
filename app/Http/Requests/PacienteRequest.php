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
                'regex:/^\d{11}$/',
                Rule::unique('pacientes', 'cpf')->ignore($paciente),
            ],
            'data_nascimento' => 'required|date|before:today',
            'telefone' => 'required|regex:/^\d{10,11}$/',
            'tipo_atendimento' => 'required|in:convenio,particular',
        ];
    }

    public function messages(): array
    {
        return [
            'cpf.required' => 'Digite o CPF.',
            'cpf.regex' => 'Digite um CPF válido com 11 números.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'telefone.required' => 'Digite o telefone.',
            'telefone.regex' => 'Digite um telefone válido com 10 ou 11 números.',
        ];
    }
}