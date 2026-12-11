<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos e Serviços - Sorriso Pleno</title>
</head>
<body>
    <h1>Produtos e serviços cadastrados</h1>

    <a href="{{ route('produtos.create') }}">Cadastrar novo</a>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    <table border="1">
        <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        @foreach ($produtos as $produto)
            <tr>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->tipo }}</td>
                <td>{{ $produto->categoria }}</td>
                <td>R$ {{ $produto->preco }}</td>
                <td>{{ $produto->ativo ? 'Ativo' : 'Inativo' }}</td>
                <td>
                    <a href="{{ route('produtos.edit', $produto->id) }}">Editar</a>

                    <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $produtos->links() }}
</body>
</html>