<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Redefinir Senha</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #ff2d6f, #7b1fff, #0b0b0f);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: arial, sans-serif;
        }

        .auth-card {
            background: #191919;
            padding: 40px;
            border-radius: 10px;
            width: 100%;
            max-width: 480px;
            color: #fff;
            text-align: center;
        }

        .auth-card h1 {
            text-transform: uppercase;
            font-weight: 500;
            margin-bottom: 15px;
        }

        .form-control {
            background: none;
            border-radius: 25px;
            border: 2px solid #3498db;
            color: #fff;
        }

        .form-control:focus {
            background: none;
            color: #fff;
            border-color: #2ecc71;
            box-shadow: none;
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
    </style>
</head>
<body>

<div class="auth-card">

    <h1>Redefinir Senha</h1>
    <p class="text-gray-500 mb-4">
        Defina uma nova senha para sua conta
    </p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- TOKEN --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- EMAIL --}}
        <div class="mb-3">
            <input
                type="email"
                name="email"
                class="form-control text-center @error('email') is-invalid @enderror"
                placeholder="Email"
                value="{{ old('email', $request->email) }}"
                required
                autofocus
            >

            @error('email')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
            <input
                type="password"
                name="password"
                class="form-control text-center @error('password') is-invalid @enderror"
                placeholder="Nova senha"
                required
            >

            @error('password')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- CONFIRM PASSWORD --}}
        <div class="mb-4">
            <input
                type="password"
                name="password_confirmation"
                class="form-control text-center"
                placeholder="Confirmar nova senha"
                required
            >

            @error('password_confirmation')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- SUBMIT --}}
        <button type="submit" class="btn btn-auth w-100">
            Redefinir senha
        </button>
    </form>

</div>

</body>
</html>
