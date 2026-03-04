<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login | CDCI_Task</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
        }

        body {
            background: #0b0b0f;
            color: #fff;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }


        .login-wrapper {
            min-height: 100vh;
        }

        /* PAINEL ESQUERDO */
        .login-hero {
            background: radial-gradient(circle at top left, #ff2d6f, #7b1fff, #0b0b0f);
            padding: 80px;
        }

        .login-hero h1 {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .login-hero span {
            color: #ff2d6f;
        }

        /* PAINEL DIREITO */
        .login-card {
            max-width: 420px;
            width: 100%;
        }

        .form-control {
            background: #14141c;
            border: 1px solid #2a2a35;
            color: #fff;
        }

        .form-control:focus {
            background: #14141c;
            color: #fff;
            border-color: #ff2d6f;
            box-shadow: none;
        }

        .btn-login {
            background: #ff2d6f;
            border: none;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #e02661;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #888;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #333;
        }

        .divider::before {
            margin-right: .75em;
        }

        .divider::after {
            margin-left: .75em;
        }

        a {
            color: #ff2d6f;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>


    <div class="row h-100">

        <!-- HERO / LEFT -->
        <div class="col-lg-7 d-none d-lg-flex align-items-center login-hero">
            <div>
                <h1>
                    Gerencie as<br>
                    suas próprias<br>
                    <span>tarefas</span>
                </h1>
                <p class="mt-4 text-light opacity-75">
                    O CDCI_Task ajuda você a organizar, acompanhar e concluir
                    tarefas com eficiência e simplicidade.
                </p>
            </div>
        </div>

        <!-- LOGIN / RIGHT -->
        <div class="col-lg-5 d-flex align-items-center justify-content-center">
            <div class="login-card">

                <h3 class="mb-4">Increva-se</h3>
                <!-- LOGIN SOCIAL (PLACEHOLDER) -->
                <button class="btn btn-outline-light w-100 mb-3">
                    <i class="fab fa-github me-2"></i> Increva-se no GitHub
                </button>   
                <div class="divider mb-4">OU</div>
                <!-- STATUS -->
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif
                <!-- FORM -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <!-- NOME -->
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               required autofocus>  
                        @error('name')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               required autofocus>  
                        @error('email')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- PASSWORD -->
                    <div class="mb-3">  
                        <label class="form-label">Senha</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               required>
                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- CONFIRM PASSWORD -->
                    <div class="mb-3">  
                        <label class="form-label">Confirmar Senha</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control @error('password_confirmation') is-invalid @enderror"
                               required>
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- DATE OF BIRTH -->
                    <div class="mb-3">  
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date"
                               name="data_nasc"
                               class="form-control @error('data_nasc') is-invalid @enderror"
                               value="{{ old('data_nasc') }}"
                               required>
                        @error('data_nasc')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- GENDER -->
                    <div class="mb-4 text-start">
                        <label class="form-label">Sexo</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genero" id="feminino" value="feminino" {{ old('genero') == 'feminino' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="feminino">
                                Feminino
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="genero" id="masculino" value="masculino" {{ old('genero') == 'masculino' ? 'checked' : '' }} required>
                            <label class="form-check-label" for="masculino">
                                Masculino
                            </label>
                        </div>
                        @error('genero')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <!-- SUBMIT -->
                    <button type="submit" class="btn btn-login w-100 py-2 mb-3">
                        Increva-se
                    </button>
                    <!-- LINKS -->
                    <div class="d-flex justify-content-between small">
                        <a href="{{ route('login') }}">Já tem conta? Entrar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>


</body>
</html>

