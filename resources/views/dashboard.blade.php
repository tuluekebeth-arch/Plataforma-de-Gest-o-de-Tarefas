@extends('layouts.admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #0b0b0f !important;
    }
    

    /* O segredo do layout lado a lado */
    .app-container {
        display: flex;
        min-height: 100vh;
        width: 100%;
    }

    .main-content {
        flex-grow: 1;
        padding: 3rem;
        color: #adb5bd;
        font-family: 'Merriweather', serif;
    }

    .card {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(10px);
        color: white !important;
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-10px);
        border-color: #7b2fff !important;
    }

    .btn-primary {
        background-color: #7b2fff !important;
        border: none !important;
    }
</style>


    <main class="main container">
        <div class="container">
            <header class="mb-5">
                <h1 class="display-5 fw-bold text-white">Bem-vindo, {{ Auth::user()->name }}!</h1>
                <p class="lead">Gerencie suas tarefas e categorias aqui.</p>
            </header>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <i class="bi bi-journal-text text-primary-custom fs-1 mb-3" style="color: #7b2fff;"></i>
                            <h5 class="card-title">Tarefas</h5>
                            <p class="card-text opacity-75">Organize seu dia a dia e não perca prazos.</p>
                            <a href="{{ route('notes.index') }}" class="btn btn-primary mt-auto">Acessar Notas</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <i class="bi bi-tags text-secondary-custom fs-1 mb-3" style="color: #ff2d6f;"></i>
                            <h5 class="card-title">Categorias</h5>
                            <p class="card-text opacity-75">Separe seus projetos por temas específicos.</p>
                            <a href="{{ route('categories.index') }}" class="btn btn-primary mt-auto">Ver Filtros</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 p-3">
                        <div class="card-body d-flex flex-column">
                            <i class="bi bi-person-circle fs-1 mb-3 text-info"></i>
                            <h5 class="card-title">Meu Perfil</h5>
                            <p class="card-text opacity-75">Altere sua senha e dados pessoais.</p>
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light mt-auto">Editar Conta</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
