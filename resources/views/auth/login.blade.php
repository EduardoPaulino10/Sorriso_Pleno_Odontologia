<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sorriso Pleno</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eaf3f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login {
            background: white;
            width: 100%;
            max-width: 380px;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 4px 15px #00000015;
        }

        h1 {
            color: #176b87;
            text-align: center;
            font-size: 25px;
        }

        p {
            text-align: center;
            color: #666;
        }

        label {
            display: block;
            margin-top: 18px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: #176b87;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #12566d;
        }

        .erro {
            color: #c62828;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="login">
        <h1>Sorriso Pleno</h1>
        <p>Acesso do administrador</p>

        @if ($errors->any())
            <p class="erro">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <label for="email">E-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >

            <label for="password">Senha</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >

            <button type="submit">Entrar</button>
        </form>
    </div>

</body>
</html>
