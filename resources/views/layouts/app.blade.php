<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
    --primary-custom: #7b2fff;    /* Roxo */
    --secondary-custom: #ff2d6f;  /* Rosa */
    --dark-bg: #0b0b0f;           /* Fundo Black */
    --card-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            background-color: var(--dark-bg) !important;
            color: #adb5bd !important;
            font-family: 'Merriweather Sans', sans-serif;
        }

        /* Estilo padrão para todos os Cards do sistema */
        .card {
            background-color: var(--card-bg) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: white !important;
        }

        /* Estilo padrão para todos os Inputs do sistema */
        .form-control {
            background-color: #1a1a1e !important;
            border: 1px solid #333 !important;
            color: white !important;
        }

        .form-control:focus {
            border-color: var(--primary-custom) !important;
            box-shadow: 0 0 0 0.25rem rgba(123, 47, 255, 0.25) !important;
        }
    </style>
</head>
<body class="font-sans antialiased">
    @include('layouts.navigation')

    @isset($header)
        <header class="py-4 border-bottom" style="background-color: rgba(0,0,0,0.2); border-color: rgba(255,255,255,0.05) !important;">
            <div class="container text-white">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>