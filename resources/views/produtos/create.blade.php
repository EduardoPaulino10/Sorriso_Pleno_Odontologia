<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto - Sorriso Pleno</title>
</head>
<body>
    <h1>Cadastrar produto ou serviço</h1>

    <form action="{{ route('produtos.store') }}" method="POST">
        @csrf

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="produto">Produto</option>
            <option value="servico">Serviço</option>
        </select>

        <label>Categoria:</label>
        <input type="text" name="categoria" required>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" min="0.01" required>

        <label>Status:</label>
        <select name="ativo" required>
            <option value="1">Ativo</option>
            <option value="0">Inativo</option>
        </select>

        <label>Duração (minutos):</label>
        <input type="number" name="duracao" min="1">

        <label>Quantidade em estoque:</label>
        <input type="number" name="quantidade_estoque" min="0">

        <button type="submit">Cadastrar</button>
    </form>

    <a href="{{ route('produtos.index') }}">Voltar</a>
</body>
</html>
