<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PacienteResource;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteApiController extends Controller
{
    public function index()
    {
        return PacienteResource::collection(
            Paciente::orderBy('nome')->paginate(10)
        );
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:pacientes,cpf',
            'data_nascimento' => 'required|date|before:today',
            'telefone' => 'required|string|max:20',
            'tipo_atendimento' => 'required|in:convenio,particular',
        ]);

        $paciente = Paciente::create($dados);

        return (new PacienteResource($paciente))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Paciente $paciente)
    {
        return new PacienteResource($paciente);
    }

    public function update(Request $request, Paciente $paciente)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:pacientes,cpf,' . $paciente->id,
            'data_nascimento' => 'required|date|before:today',
            'telefone' => 'required|string|max:20',
            'tipo_atendimento' => 'required|in:convenio,particular',
        ]);

        $paciente->update($dados);

        return new PacienteResource($paciente);
    }

    public function destroy(Paciente $paciente)
    {
        if ($paciente->agendamentos()->exists()) {
            return response()->json([
                'mensagem' => 'Não é possível excluir este paciente, pois ele possui agendamentos vinculados.'
            ], 409);
        }

        $paciente->delete();

        return response()->json([
            'mensagem' => 'Paciente excluído com sucesso.'
        ], 200);
    }
}
