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
                    <h2 class="text-white m-0 mb-1">Ver Nota</h2>
                    <p class="text-gray-500 m-0">Detalhes e conteúdo</p>
                </div>
                <a href="{{ route('notes.index') }}" class="btn btn-outline-light">
                    Voltar
                </a>
             </div>

             <div class="card">
                <div class="card-body p-4 p-md-3">
                    <div class="mb-4 pb-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                        <label class="text-secondary small mb-2 text-uppercase fw-bold" style="color: #ff2d6f !important;">Título</label>
                        <h1 class="text-white mb-0 h3 fw-bold"> {{ $note->title }}</h1>
                    </div>
                    
                    @if ($note->image)
                    <div class="mb-4 text-center bg-black bg-opacity-25 p-3 rounded">
                        <img src="{{ asset('storage/' . $note->image) }}" class="img-fluid rounded shadow-lg" style="max-height: 400px;">
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="text-gray-500 text-uppercase small mb-2 fw-bold">Conteúdo</label>
                        <div class="text-white p-3 rounded" style="background: rgba(255,255,255,0.03); line-height: 1.8; white-space: pre-wrap;">{{ $note->content }}</div>
                    </div>

                    <div class="pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-gray-500 d-block text-uppercase" style="font-size: 0.7rem;">Criado</small>
                                <span class="text-white">{{ $note->created_at->diffForHumans()}}</span>
                            </div>

                            <div class="col-md-6 text-md-end">
                                <small class="text-gray-500 d-block text-uppercase" style="font-size: 0.7rem;">Última Atualização</small>
                                <span class="text-white">{{ $note->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

