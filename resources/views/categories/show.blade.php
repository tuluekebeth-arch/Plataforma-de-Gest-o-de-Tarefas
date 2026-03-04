@extends('layouts.admin')

@section('content')
<style>
    .card {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-white m-0 mb-1">Ver Categoria</h2>
                    <p class="text-gray-500 m-0">Detalhes e informações</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                    Voltar
                </a>
            </div>

            <div class="card">
                <div class="card-body p-4 p-md-3">
                    <div class="mb-4 pb-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                        <label class="text-uppercase small mb-2 fw-bold" style="color: #ff2d6f; letter-spacing: 1px;">Categoria</label>
                        <h1 class="text-white mb-0 h3 fw-bold">{{ $category->name }}</h1>
                    </div>

                    <div class="row g-3 pt-2">
                        <div class="col-12 col-md-6">
                            <small class="text-gray-500 d-block text-uppercase" style="font-size: 0.7rem;">Criado</small>
                            <span class="text-white">{{ $category->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="col-12 col-md-6 text-md-end">
                            <small class="text-gray-500 d-block text-uppercase" style="font-size: 0.7rem;">Última Atualização</small>
                            <span class="text-white">{{ $category->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

