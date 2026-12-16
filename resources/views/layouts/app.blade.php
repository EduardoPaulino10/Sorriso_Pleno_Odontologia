
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorriso Pleno Odontologia</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #176b70;
            color: white;
            padding: 20px 25px;
        }

        header h1 {
            margin: 0 0 12px;
            font-size: 24px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 22px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 3px 0;
            border-bottom: 2px solid transparent;
        }

        nav a:hover {
            border-bottom-color: rgba(255, 255, 255, 0.75);
        }

        nav form {
            margin: 0;
        }

        nav button {
            padding: 7px 14px;
            border: 1px solid white;
            border-radius: 5px;
            background: transparent;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        nav button:hover {
            background: white;
            color: #176b70;
        }

        main {
            padding: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e5eeee;
            color: #176b70;
        }

        tbody tr:nth-child(even) {
            background: #fafcfc;
        }

        tbody tr:hover {
            background: #f0f7f7;
        }

        a, button, input, select, textarea {
            font-family: inherit;
        }

        a, button {
            cursor: pointer;
        }

        main h2 {
            margin-top: 0;
            color: #176b70;
        }

        main > a {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #176b70;
            border-radius: 6px;
            background: #fff;
            color: #176b70;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        main > a:hover {
            background: #e5eeee;
            text-decoration: none;
        }

        main > a.btn-principal {
            background: #176b70;
            color: #fff;
        }

        main > a.btn-principal:hover {
            background: #125b5f;
            border-color: #125b5f;
        }

        button {
            padding: 9px 16px;
            border: 1px solid #176b70;
            border-radius: 6px;
            background: #176b70;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        button:hover {
            background: #125b5f;
            border-color: #125b5f;
        }

        form a {
            display: inline-block;
            padding: 9px 16px;
            border: 1px solid #176b70;
            border-radius: 6px;
            background: #fff;
            color: #176b70;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        form a:hover {
            background: #e5eeee;
            text-decoration: none;
        }

        input:not([type="checkbox"]):not([type="radio"]),
        select,
        textarea {
            padding: 8px 10px;
            border: 1px solid #cbd5d5;
            border-radius: 6px;
            background: #fff;
            color: #333;
            font-size: 14px;
        }

        input:not([type="checkbox"]):not([type="radio"]):focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #176b70;
            box-shadow: 0 0 0 2px rgba(23, 107, 112, 0.15);
        }

        table a,
        table button {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.2;
            text-decoration: none;
        }

        table a {
            border: 1px solid #176b70;
            background: #fff;
            color: #176b70;
        }

        table a:hover {
            background: #e5eeee;
            text-decoration: none;
        }

        table button {
            border: 1px solid #b00020;
            background: #fff;
            color: #b00020;
        }

        table button:hover {
            background: #fdecef;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination-info {
            margin: 0 0 10px;
            font-size: 14px;
            color: #555;
        }

        .pagination-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #fff;
            color: #176b70;
            text-decoration: none;
        }

        .pagination-links a:hover {
            background: #e5eeee;
        }

        .pagination-links .active {
            background: #176b70;
            border-color: #176b70;
            color: #fff;
        }

        .pagination-links .disabled {
            color: #999;
            background: #f4f6f9;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <header>
        <h1>Sorriso Pleno Odontologia</h1>

        <nav>
            <a href="{{ route('pacientes.index') }}">Pacientes</a>
            <a href="{{ route('produtos.index') }}">Produtos e serviços</a>
            <a href="{{ route('agendamentos.index') }}">Agendamentos</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Sair</button>
            </form>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
