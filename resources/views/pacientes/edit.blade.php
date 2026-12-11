@extends('layouts.app')

@section('content')

    <h2>Editar paciente</h2>

    <a href="{{ route('pacientes.index') }}">Voltar</a>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('pacientes.update', $paciente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome completo:</label>
        <input type="text" name="nome"
            value="{{ old('nome', $paciente->nome) }}" required>

        <br><br>

        <label>CPF:</label>
        <input type="text" name="cpf"
            value="{{ old('cpf', $paciente->cpf) }}" required>

        <br><br>

        <label>Data de nascimento:</label>
        <input type="date" name="data_nascimento"
            value="{{ old('data_nascimento', $paciente->data_nascimento->format('Y-m-d')) }}"
            required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone"
            value="{{ old('telefone', $paciente->telefone) }}" required>

        <br><br>

        <label>Tipo de atendimento:</label>
        <select name="tipo_atendimento" required>
            <option value="convenio"
                {{ old('tipo_atendimento', $paciente->tipo_atendimento) == 'convenio' ? 'selected' : '' }}>
                Convênio
            </option>

            <option value="particular"
                {{ old('tipo_atendimento', $paciente->tipo_atendimento) == 'particular' ? 'selected' : '' }}>
                Particular
            </option>
        </select>

        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>

@endsection
