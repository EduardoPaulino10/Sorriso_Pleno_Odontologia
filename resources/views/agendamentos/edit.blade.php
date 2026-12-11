@extends('layouts.app')

@section('content')

    <h2>Editar agendamento</h2>

    <a href="{{ route('agendamentos.index') }}">Voltar</a>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('agendamentos.update', $agendamento->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Paciente:</label>
        <select name="paciente_id" required>
            @foreach ($pacientes as $paciente)
                <option value="{{ $paciente->id }}"
                    {{ old('paciente_id', $agendamento->paciente_id) == $paciente->id ? 'selected' : '' }}>
                    {{ $paciente->nome }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Data:</label>
        <input type="date" name="data"
            value="{{ old('data', \Carbon\Carbon::parse($agendamento->data)->format('Y-m-d')) }}"
            required>

        <br><br>

        <label>Início:</label>
        <input type="time" name="horario_inicio"
            value="{{ old('horario_inicio', substr($agendamento->horario_inicio, 0, 5)) }}"
            required>

        <br><br>

        <label>Término:</label>
        <input type="time" name="horario_fim"
            value="{{ old('horario_fim', substr($agendamento->horario_fim, 0, 5)) }}"
            required>

        <br><br>

        <label>Cadeira:</label>
        <select name="cadeira">
            <option value="Cadeira 1" {{ $agendamento->cadeira == 'Cadeira 1' ? 'selected' : '' }}>Cadeira 1</option>
            <option value="Cadeira 2" {{ $agendamento->cadeira == 'Cadeira 2' ? 'selected' : '' }}>Cadeira 2</option>
        </select>

        <br><br>

        <label>Status:</label>
        <select name="status">
            <option value="pendente" {{ $agendamento->status == 'pendente' ? 'selected' : '' }}>Pendente</option>
            <option value="confirmado" {{ $agendamento->status == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
            <option value="concluido" {{ $agendamento->status == 'concluido' ? 'selected' : '' }}>Concluído</option>
            <option value="cancelado" {{ $agendamento->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
        </select>

        <h3>Produtos e serviços</h3>

        @foreach ($produtos as $produto)
            <div>
                <input type="checkbox"
                    id="produto{{ $produto->id }}"
                    name="produtos[{{ $produto->id }}][id]"
                    value="{{ $produto->id }}"
                    {{ $agendamento->produtos->contains('id', $produto->id) ? 'checked' : '' }}
                    onchange="document.getElementById('qtd{{ $produto->id }}').disabled = !this.checked">

                <label for="produto{{ $produto->id }}">
                    {{ $produto->nome }} - R$ {{ $produto->preco }}
                </label>

                <input type="number"
                    id="qtd{{ $produto->id }}"
                    name="produtos[{{ $produto->id }}][quantidade]"
                    value="{{ $agendamento->produtos->find($produto->id)?->pivot->quantidade ?? 1 }}"
                    min="1"
                    {{ $agendamento->produtos->contains('id', $produto->id) ? '' : 'disabled' }}>
            </div>
        @endforeach

        <br>

        <button type="submit">Salvar alterações</button>
    </form>

@endsection
