<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Paciente;
use App\Models\Produto;

class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with(['paciente', 'produtos'])
            ->orderBy('data')
            ->orderBy('horario_inicio')
            ->paginate(10);

        return view('agendamentos.index', compact('agendamentos'));
    }

    public function create()
    {
        $pacientes = Paciente::orderBy('nome')->get();
        $produtos = Produto::where('ativo', true)
            ->orderBy('nome')->get();

        return view('agendamentos.create', compact('pacientes', 'produtos'));
    }

    public function store(AgendamentoRequest $request)
    {
        $dados = $request->validated();

        $conflito = Agendamento::where('data', $dados['data'])
            ->where('cadeira', $dados['cadeira'])
            ->where('status', '!=', 'cancelado')
            ->where('horario_inicio', '<', $dados['horario_fim'])
            ->where('horario_fim', '>', $dados['horario_inicio'])
            ->exists();

        if ($conflito) {
            return back()->withInput()->withErrors([
                'horario_inicio' => 'A cadeira já está ocupada nesse horário.'
            ]);
        }

        $total = 0;
        $itens = [];

        foreach ($dados['produtos'] as $produto) {
            $item = Produto::where('ativo', true)
                ->findOrFail($produto['id']);

            $quantidade = $produto['quantidade'];
            $total += $item->preco * $quantidade;

            $itens[$item->id] = [
                'quantidade' => $quantidade,
                'preco' => $item->preco
            ];
        }

        $agendamento = Agendamento::create([
            'paciente_id' => $dados['paciente_id'],
            'data' => $dados['data'],
            'horario_inicio' => $dados['horario_inicio'],
            'horario_fim' => $dados['horario_fim'],
            'cadeira' => $dados['cadeira'],
            'valor_total' => $total
        ]);

        $agendamento->produtos()->attach($itens);

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento cadastrado com sucesso!');
    }

    public function show(Agendamento $agendamento)
    {
        //
    }

    public function edit(Agendamento $agendamento)
    {
        //
    }

    public function update(Agendamento $agendamento)
    {
        //
    }

    public function destroy(Agendamento $agendamento)
    {
        //
    }
}
