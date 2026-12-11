@extends('layouts.app')

@section('content')

    <h2>Agendamentos cadastrados</h2>

    <a href="{{ route('agendamentos.create') }}" class="btn-principal">Novo agendamento</a>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <table>
        <tr>
            <th>Paciente</th>
            <th>Data</th>
            <th>Horário</th>
            <th>Cadeira</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        @foreach ($agendamentos as $agendamento)
            <tr>
                <td>{{ $agendamento->paciente->nome }}</td>
                <td>{{ $agendamento->data }}</td>
                <td>
                    {{ $agendamento->horario_inicio }}
                    até
                    {{ $agendamento->horario_fim }}
                </td>
                <td>{{ $agendamento->cadeira }}</td>
                <td>R$ {{ number_format($agendamento->valor_total, 2, ',', '.') }}</td>
                <td>{{ $agendamento->status }}</td>
                <td>
                    <a href="{{ route('agendamentos.edit', $agendamento->id) }}">
                        Editar
                    </a>

                    @if ($agendamento->status != 'cancelado')
                        <form action="{{ route('agendamentos.destroy', $agendamento->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Cancelar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>

    {{ $agendamentos->links() }}

@endsection