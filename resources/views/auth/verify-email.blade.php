<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Verificar Email</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #ff2d6f, #7b1fff, #0b0b0f);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, sans-serif;
        }

        .auth-card {
            background: #191919;
            padding: 40px;
            border-radius: 10px;
            width: 100%;
            max-width: 520px;
            color: #fff;
            text-align: center;
        }

        .auth-card h1 {
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .btn-auth {
            border-radius: 25px;
            border: 2px solid #2ecc71;
            background: transparent;
            color: #fff;
            transition: 0.3s;
        }

        .btn-auth:hover {
            background: #2ecc71;
            color: #000;
        }

        .btn-logout {
            border-radius: 25px;
            border: 2px solid #e74c3c;
            background: transparent;
            color: #fff;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #e74c3c;
            color: #000;
        }
    </style>
</head>
<body>

<div class="auth-card">

    <h1>Verificação de Email</h1>

    <p class="text-gray-500 mb-4">
        Obrigado por se registrar!  
        Antes de começar, confirme seu email clicando no link que enviámos.
        <br>
        Caso não tenha recebido, podemos reenviar outro.
    </p>

    {{-- STATUS --}}
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            Um novo link de verificação foi enviado para o seu email.
        </div>
    @endif

    <div class="d-flex justify-content-between gap-3 mt-4">

        {{-- RESEND --}}
        <form method="POST" action="{{ route('verification.send') }}" class="w-100">
            @csrf
            <button type="submit" class="btn btn-auth w-100">
                Reenviar Email
            </button>
        </form>

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}" class="w-100">
            @csrf
            <button type="submit" class="btn btn-logout w-100">
                Sair
            </button>
        </form>

    </div>

</div>

</body>
</html>
