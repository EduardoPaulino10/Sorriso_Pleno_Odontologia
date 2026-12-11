@extends('layouts.app')

@section('content')

    <h2>Novo agendamento</h2>

    <a href="{{ route('agendamentos.index') }}">Voltar</a>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('agendamentos.store') }}" method="POST">
        @csrf

        <label>Paciente:</label>
        <select name="paciente_id" required>
            <option value="">Selecione um paciente</option>

            @foreach ($pacientes as $paciente)
                <option value="{{ $paciente->id }}">
                    {{ $paciente->nome }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Data:</label>
        <input type="date" name="data" required>

        <br><br>

        <label>Horário de início:</label>
        <input type="time" name="horario_inicio" required>

        <br><br>

        <label>Horário de término:</label>
        <input type="time" name="horario_fim" required>

        <br><br>

        <label>Cadeira:</label>
        <select name="cadeira" required>
            <option value="Cadeira 1">Cadeira 1</option>
            <option value="Cadeira 2">Cadeira 2</option>
        </select>

        <h3>Produtos e serviços</h3>

        @foreach ($produtos as $produto)
            <div>
                <input
                    type="checkbox"
                    id="produto{{ $produto->id }}"
                    name="produtos[{{ $produto->id }}][id]"
                    value="{{ $produto->id }}"
                    onchange="document.getElementById('qtd{{ $produto->id }}').disabled = !this.checked"
                >

                <label for="produto{{ $produto->id }}">
                    {{ $produto->nome }} - R$ {{ $produto->preco }}
                </label>

                <input
                    type="number"
                    id="qtd{{ $produto->id }}"
                    name="produtos[{{ $produto->id }}][quantidade]"
                    value="1"
                    min="1"
                    disabled
                >
            </div>
        @endforeach

        <br>

        <button type="submit">Cadastrar agendamento</button>
    </form>

@endsection