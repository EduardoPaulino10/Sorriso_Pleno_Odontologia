<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes - Sorriso Pleno</title>
</head>
<body>
    <h1>Pacientes cadastrados</h1>

    <a href="{{ route('pacientes.create') }}">Cadastrar paciente</a>

    <form action="{{ route('pacientes.index') }}" method="GET">
        <input type="text" name="busca"
            placeholder="Pesquisar por nome ou CPF"
            value="{{ $busca }}">

        <button type="submit">Pesquisar</button>
        <a href="{{ route('pacientes.index') }}">Limpar</a>
    </form>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <table border="1">
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Telefone</th>
            <th>Atendimento</th>
            <th>Ações</th>
        </tr>

        @foreach ($pacientes as $paciente)
            <tr>
                <td>{{ $paciente->nome }}</td>
                <td>{{ $paciente->cpf }}</td>
                <td>{{ $paciente->telefone }}</td>
                <td>{{ $paciente->tipo_atendimento }}</td>
                <td>
                    <a href="{{ route('pacientes.edit', $paciente->id) }}">Editar</a>

                    <form action="{{ route('pacientes.destroy', $paciente->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $pacientes->links() }}
</body>
</html>
