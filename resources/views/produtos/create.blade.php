@extends('layouts.app')

@section('content')

    <h2>Cadastrar produto ou serviço</h2>

    <a href="{{ route('produtos.index') }}">Voltar</a>

    @if ($errors->any())
        @foreach ($errors->all() as $erro)
            <p>{{ $erro }}</p>
        @endforeach
    @endif

    <form action="{{ route('produtos.store') }}" method="POST">
        @csrf

        <label>Nome:</label>
        <input type="text" name="nome" value="{{ old('nome') }}" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao">{{ old('descricao') }}</textarea>

        <br><br>

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="produto" {{ old('tipo') == 'produto' ? 'selected' : '' }}>Produto</option>
            <option value="servico" {{ old('tipo') == 'servico' ? 'selected' : '' }}>Serviço</option>
        </select>

        <br><br>

        <label>Categoria:</label>
        <input type="text" name="categoria" value="{{ old('categoria') }}" required>

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" min="0.01"
            value="{{ old('preco') }}" required>

        <br><br>

        <label>Status:</label>
        <select name="ativo" required>
            <option value="1" {{ old('ativo', '1') == '1' ? 'selected' : '' }}>Ativo</option>
            <option value="0" {{ old('ativo') == '0' ? 'selected' : '' }}>Inativo</option>
        </select>

        <br><br>

        <label>Duração (minutos):</label>
        <input type="number" name="duracao" min="1" value="{{ old('duracao') }}">

        <br><br>

        <label>Quantidade em estoque:</label>
        <input type="number" name="quantidade_estoque" min="0"
            value="{{ old('quantidade_estoque') }}">

        <br><br>

        <button type="submit">Cadastrar</button>
    </form>

@endsection
