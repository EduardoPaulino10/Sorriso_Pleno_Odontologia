<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - Sorriso Pleno</title>
</head>
<body>
    <h1>Agendamentos</h1>

    <a href="{{ route('agendamentos.create') }}">Novo agendamento</a>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <table border="1">
        <tr>
            <th>Paciente</th>
            <th>Data</th>
            <th>Horário</th>
            <th>Cadeira</th>
            <th>Valor</th>
            <th>Status</th>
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
                <td>R$ {{ $agendamento->valor_total }}</td>
                <td>{{ $agendamento->status }}</td>
            </tr>
        @endforeach
    </table>

    {{ $agendamentos->links() }}
</body>
</html>