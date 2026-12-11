@extends('layouts.app')

@section('content')

    <h2>Produtos e serviços cadastrados</h2>

    <a href="{{ route('produtos.create') }}" class="btn-principal">Cadastrar produto ou serviço</a>

    <form action="{{ route('produtos.index') }}" method="GET">
        <label>Tipo:</label>
        <select name="tipo">
            <option value="">Todos</option>
            <option value="produto" {{ request('tipo') == 'produto' ? 'selected' : '' }}>Produto</option>
            <option value="servico" {{ request('tipo') == 'servico' ? 'selected' : '' }}>Serviço</option>
        </select>

        <label>Categoria:</label>
        <select name="categoria">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->categoria }}"
                    {{ request('categoria') == $categoria->categoria ? 'selected' : '' }}>
                    {{ $categoria->categoria }}
                </option>
            @endforeach
        </select>

        <label>Ordenar preço:</label>
        <select name="preco">
            <option value="">Nome</option>
            <option value="menor" {{ request('preco') == 'menor' ? 'selected' : '' }}>Menor preço</option>
            <option value="maior" {{ request('preco') == 'maior' ? 'selected' : '' }}>Maior preço</option>
        </select>

        <button type="submit">Filtrar</button>
        <a href="{{ route('produtos.index') }}">Limpar</a>
    </form>

    @if (session('sucesso'))
        <p>{{ session('sucesso') }}</p>
    @endif

    @if (session('erro'))
        <p>{{ session('erro') }}</p>
    @endif

    <table>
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
                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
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

@endsection