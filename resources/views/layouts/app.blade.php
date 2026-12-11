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
            padding: 20px;
        }

        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }

        main {
            padding: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e5eeee;
        }

        a, button {
            cursor: pointer;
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
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
