@extends('layouts.app')

@section('content')

    <h2>Editar produto ou serviço</h2>

    <a href="{{ route('produtos.index') }}">Voltar</a>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome:</label>
        <input type="text" name="nome"
            value="{{ old('nome', $produto->nome) }}" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao">{{ old('descricao', $produto->descricao) }}</textarea>

        <br><br>

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="produto" {{ old('tipo', $produto->tipo) == 'produto' ? 'selected' : '' }}>Produto</option>
            <option value="servico" {{ old('tipo', $produto->tipo) == 'servico' ? 'selected' : '' }}>Serviço</option>
        </select>

        <br><br>

        <label>Categoria:</label>
        <input type="text" name="categoria"
            value="{{ old('categoria', $produto->categoria) }}" required>

        <br><br>

        <label>Preço:</label>
        <input type="number" step="0.01" min="0.01" name="preco"
            value="{{ old('preco', $produto->preco) }}" required>

        <br><br>

        <label>Status:</label>
        <select name="ativo" required>
            <option value="1" {{ old('ativo', (string) $produto->ativo) == '1' ? 'selected' : '' }}>Ativo</option>
            <option value="0" {{ old('ativo', (string) $produto->ativo) == '0' ? 'selected' : '' }}>Inativo</option>
        </select>

        <br><br>

        <label>Duração (minutos):</label>
        <input type="number" name="duracao" min="1"
            value="{{ old('duracao', $produto->duracao) }}">

        <br><br>

        <label>Quantidade em estoque:</label>
        <input type="number" name="quantidade_estoque" min="0"
            value="{{ old('quantidade_estoque', $produto->quantidade_estoque) }}">

        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>

@endsection
