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
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-white m-0 mb-1">Editar Tarefa</h2>
                    <p class="text-gray-500 m-0">Atualizar informações da tarefa.</p>
                </div>
                <a href="{{ route('notes.index') }}" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Voltar
                </a>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('notes.update', $note->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="title" class="form-label text-white">Título</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ $note->title }}">
                            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="image" class="form-label text-white">Imagem</label>
                            <input class="form-control" type="file" name="image" id="image"/>
                            @if ($note->image)
                                <div class="mt-3 p-2 border border-secondary rounded d-inline-block">
                                    <img src="{{ asset('storage/' . $note->image) }}" alt="Imagem da tarefa" style="max-width: 150px; border-radius: 5px;">
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="content" class="form-label text-white">Conteúdo</label>
                            <textarea id="content" name="content" class="form-control @error('content') is-invalid @enderror" rows="4">{{ $note->content }}</textarea>
                            @error('content') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label text-white">Categoria</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Sem categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $note->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('notes.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success" style="background-color: #198754; border:none;">Atualizar</button>
                        </div>
                    </form>
                </div>    
            </div>
        </div>
    </div>
</div>
@endsection
