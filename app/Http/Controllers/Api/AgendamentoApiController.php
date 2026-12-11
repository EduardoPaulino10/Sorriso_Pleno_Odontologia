<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgendamentoRequest;
use App\Http\Resources\AgendamentoResource;
use App\Models\Agendamento;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AgendamentoApiController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with(['paciente', 'produtos'])
            ->orderBy('data')
            ->orderBy('horario_inicio')
            ->paginate(10);

        return AgendamentoResource::collection($agendamentos);
    }

    public function show(string $id)
    {
        $agendamento = Agendamento::with(['paciente', 'produtos'])
            ->findOrFail($id);

        return new AgendamentoResource($agendamento);
    }

    public function store(AgendamentoRequest $request)
    {
        $dados = $request->validated();

        if ($this->temConflito($dados)) {
            throw ValidationException::withMessages([
                'horario_inicio' => 'Horário ocupado para esta cadeira.',
            ]);
        }

        $itens = $this->prepararItens($dados['produtos']);
        $dados['valor_total'] = $this->calcularTotal($itens);
        $dados['status'] = $dados['status'] ?? 'pendente';
        unset($dados['produtos']);

        $agendamento = DB::transaction(function () use ($dados, $itens) {
            $novo = Agendamento::create($dados);
            $novo->produtos()->attach($itens);

            return $novo->load(['paciente', 'produtos']);
        });

        return (new AgendamentoResource($agendamento))
            ->response()->setStatusCode(201);
    }

    private function temConflito(array $dados): bool
    {
        return Agendamento::where('data', $dados['data'])
            ->where('cadeira', $dados['cadeira'])
            ->where('status', '!=', 'cancelado')
            ->where('horario_inicio', '<', $dados['horario_fim'])
            ->where('horario_fim', '>', $dados['horario_inicio'])
            ->exists();
    }

    private function prepararItens(array $produtos): array
    {
        $itens = [];

        foreach ($produtos as $produto) {
            $item = Produto::where('ativo', true)
                ->find($produto['id']);

            if (!$item) {
                throw ValidationException::withMessages([
                    'produtos' => 'Um dos produtos está inativo ou não existe.',
                ]);
            }

            $itens[$item->id] = [
                'quantidade' => $produto['quantidade'],
                'preco' => $item->preco,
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