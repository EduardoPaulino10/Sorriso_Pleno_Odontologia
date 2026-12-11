
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Paciente - Sorriso Pleno</title>
</head>
<body>
    <h1>Cadastrar paciente</h1>

    <form action="{{ route('pacientes.store') }}" method="POST">
        @csrf

        <label>Nome completo:</label>
        <input type="text" name="nome" value="{{ old('nome') }}" required>

        <label>CPF:</label>
        <input type="text" name="cpf" value="{{ old('cpf') }}" required>

        <label>Data de nascimento:</label>
        <input type="date" name="data_nascimento" value="{{ old('data_nascimento') }}" required>

        <label>Telefone:</label>
        <input type="text" name="telefone" value="{{ old('telefone') }}" required>

        <label>Tipo de atendimento:</label>
        <select name="tipo_atendimento" required>
            <option value="">Selecione</option>
            <option value="convenio">Convênio</option>
            <option value="particular">Particular</option>
        </select>

        <button type="submit">Cadastrar</button>
    </form>

    <a href="{{ route('pacientes.index') }}">Voltar</a>
</body>
</html>
