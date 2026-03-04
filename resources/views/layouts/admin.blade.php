<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Admin Dashboard') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet">
    
    <style>
        :root {
            --primary-custom: #7b2fff;    /* Roxo */
            --secondary-custom: #ff2d6f;  /* Rosa */
            --dark-bg: #0b0b0f;           /* Fundo Quase Preto */
            --card-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            background-color: var(--dark-bg) !important;
            color: #adb5bd !important;
            font-family: 'Merriweather Sans', sans-serif;
            margin: 0;
            display: flex;
            overflow-x: hidden;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 2rem;
            min-height: 100vh;
        }

        @media (max-width: 991.98px) {
            body { display: block; }
        }
    </style>
</head>
<body>

    @include('layouts.sidebar')

    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
