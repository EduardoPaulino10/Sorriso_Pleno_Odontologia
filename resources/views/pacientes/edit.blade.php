<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Paciente - Sorriso Pleno</title>
</head>
<body>
    <h1>Editar paciente</h1>

    <form action="{{ route('pacientes.update', $paciente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome completo:</label>
        <input type="text" name="nome" value="{{ old('nome', $paciente->nome) }}" required>

        <label>CPF:</label>
        <input type="text" name="cpf" value="{{ old('cpf', $paciente->cpf) }}" required>

        <label>Data de nascimento:</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento', $paciente->data_nascimento->format('Y-m-d')) }}" required>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="{{ old('telefone', $paciente->telefone) }}" required>

        <label>Tipo de atendimento:</label>
        <select name="tipo_atendimento" required>
            <option value="convenio" {{ $paciente->tipo_atendimento == 'convenio' ? 'selected' : '' }}>Convênio</option>
            <option value="particular" {{ $paciente->tipo_atendimento == 'particular' ? 'selected' : '' }}>Particular</option>
        </select>

        <button type="submit">Salvar alterações</button>
    </form>

    <a href="{{ route('pacientes.index') }}">Voltar</a>
</body>
</html>
