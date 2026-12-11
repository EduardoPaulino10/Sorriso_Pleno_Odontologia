<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:100',
            'preco' => 'required|numeric|gt:0',
            'ativo' => 'required|boolean',
            'duracao' => 'nullable|required_if:tipo,servico|integer|min:1',
            'quantidade_estoque' => 'nullable|required_if:tipo,produto|integer|min:0'
        ];
    }
}