<?php
namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Paciente;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;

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
        $produtos = Produto::where('ativo', true)->get();

        return view('agendamentos.create', compact('pacientes', 'produtos'));
    }

    public function store(AgendamentoRequest $request)
    {
        $dados = $request->validated();

        if ($this->temConflito($dados)) {
            return back()->withInput()
                ->withErrors(['horario_inicio' => 'Horário ocupado.']);
        }

        $itens = $this->prepararItens($dados['produtos']);
        $dados['valor_total'] = $this->calcularTotal($itens);
        $dados['status'] = $dados['status'] ?? 'pendente';
        unset($dados['produtos']);

        DB::transaction(function () use ($dados, $itens) {
            $agendamento = Agendamento::create($dados);
            $agendamento->produtos()->attach($itens);
        });

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento cadastrado com sucesso!');
    }

    public function edit(Agendamento $agendamento)
    {
        $pacientes = Paciente::orderBy('nome')->get();
        $produtos = Produto::where('ativo', true)->get();
        $agendamento->load('produtos');

        return view('agendamentos.edit', compact(
            'agendamento', 'pacientes', 'produtos'
        ));
    }

    public function update(AgendamentoRequest $request, Agendamento $agendamento)
    {
        $dados = $request->validated();

        if ($this->temConflito($dados, $agendamento->id)) {
            return back()->withInput()
                ->withErrors(['horario_inicio' => 'Horário ocupado.']);
        }

        $itens = $this->prepararItens($dados['produtos']);
        $dados['valor_total'] = $this->calcularTotal($itens);
        unset($dados['produtos']);

        DB::transaction(function () use ($agendamento, $dados, $itens) {
            $agendamento->update($dados);
            $agendamento->produtos()->sync($itens);
        });

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Agendamento $agendamento)
    {
        $agendamento->update(['status' => 'cancelado']);

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento cancelado com sucesso!');
    }

    private function temConflito(array $dados, $id = null): bool
    {
        return Agendamento::where('data', $dados['data'])
            ->where('cadeira', $dados['cadeira'])
            ->where('status', '!=', 'cancelado')
            ->where('horario_inicio', '<', $dados['horario_fim'])
            ->where('horario_fim', '>', $dados['horario_inicio'])
            ->when($id, fn($query) => $query->where('id', '!=', $id))
            ->exists();
    }

    private function prepararItens(array $produtos): array
    {
        $itens = [];

        foreach ($produtos as $produto) {
            $item = Produto::where('ativo', true)
                ->findOrFail($produto['id']);

            $itens[$item->id] = [
                'quantidade' => $produto['quantidade'],
                'preco' => $item->preco
            ];
        }

        return $itens;
    }

    private function calcularTotal(array $itens): float
    {
        $total = 0;

        foreach ($itens as $item) {
            $total += $item['preco'] * $item['quantidade'];
        }

        return $total;
    }
}
