<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Http\Requests\PacienteRequest;

class PacienteController extends Controller
{
    public function index()
    {
        $busca = request('busca');

        $pacientes = Paciente::where('nome', 'ILIKE', "%$busca%")
            ->orWhere('cpf', 'ILIKE', "%$busca%")
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('pacientes.index', compact('pacientes', 'busca'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(PacienteRequest $request)
    {
        Paciente::create($request->validated());

        return redirect()->route('pacientes.index')
            ->with('sucesso', 'Paciente cadastrado com sucesso!');
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(PacienteRequest $request, Paciente $paciente)
    {
        $paciente->update($request->validated());

        return redirect()->route('pacientes.index')
            ->with('sucesso', 'Paciente atualizado com sucesso!');
    }

    public function destroy(Paciente $paciente)
    {
        if ($paciente->agendamentos()->exists()) {
            return redirect()->route('pacientes.index')
                ->with('erro', 'Não é possível excluir este paciente, pois ele possui agendamentos vinculados.');
        }

        $paciente->delete();

        return redirect()->route('pacientes.index')
            ->with('sucesso', 'Paciente excluído com sucesso!');
    }
}
