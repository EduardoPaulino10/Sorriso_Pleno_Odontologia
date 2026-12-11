<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => 'required|exists:pacientes,id',
            'data' => 'required|date|after_or_equal:today',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_fim' => 'required|date_format:H:i|after:horario_inicio',
            'cadeira' => 'required|string|max:50',
            'produtos' => 'required|array|min:1',
            'produtos.*.id' => [
                'required',
                Rule::exists('produtos', 'id')->where('ativo', true),
            ],
            'produtos.*.quantidade' => 'required|integer|min:1',
            'status' => 'sometimes|in:pendente,confirmado,concluido,cancelado',
        ];
    }
}
