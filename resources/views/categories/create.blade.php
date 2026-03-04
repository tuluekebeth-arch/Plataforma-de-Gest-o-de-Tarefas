@extends('layouts.admin')

@section('content')
<style>
    .form-control, .form-select {
        background-color: #1a1a1e !important;
        border: 1px solid #333 !important;
        color: white !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #7b2fff !important;
        box-shadow: 0 0 0 0.25rem rgba(123, 47, 255, 0.25) !important;
    }

    .card {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-white m-0 mb-1">Criar Categoria</h2>
                    <p class="text-gray-500 m-0">Adicionar uma nova categoria a sua colecao.</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="name" class="form-label text-white">Nome da Categoria</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Ex: Pessoal, Trabalho, Urgente..."
                                value="{{ old('name') }}"
                                autofocus
                            >

                            @error('name')
                                <span class="text-danger small mt-1 d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary" style="background-color: #7b2fff; border: none;">
                                Criar Categoria
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

