@extends('layouts.admin')

@section('content')
<style>
    /* Estilos Locais (Idealmente, mova para app.css) */
    :root {
        --primary-custom: #7b2fff;
        --secondary-custom: #ff2d6f;
    }
    
    .table-custom { color: #adb5bd; vertical-align: middle; }
    .table-custom thead th {
        border-bottom: 1px solid rgba(123, 47, 255, 0.3);
        color: white;
        background-color: rgba(123, 47, 255, 0.1);
    }
    .table-custom td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        background-color: transparent; 
    }
    .table-custom tr:hover td { background-color: rgba(255, 255, 255, 0.02); }
    
    .modal-content { background-color: #1a1a1e; border: 1px solid #333; color: white; }
    .btn-close { filter: invert(1); }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            @include('partials.success-message')
            
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                <div>
                    <h2 class="fw-bold mb-2 text-white">Tarefas</h2>
                    <p class="text-gray-500 mb-0">Gerencie todas as suas Tarefas em um só lugar.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('notes.trash') }}" class="btn btn-outline-danger d-flex align-items-center gap-2">
                        <i class="bi bi-trash"></i> Lixeira ({{ $trashCount }})
                    </a>
                    <a href="{{ route('notes.create') }}" class="btn btn-primary" style="background-color: var(--primary-custom); border:none;">
                        <i class="bi bi-plus-lg"></i> Nova Tarefa
                    </a>
                </div>
            </div>

            <div class="card p-0 overflow-hidden" style="background-color: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center py-3">#</th>
                                <th scope="col" class="text-center py-3">Título</th>
                                <th scope="col" class="text-center py-3">Conteúdo</th>
                                <th scope="col" class="text-center py-3">Categoria</th>
                                <th scope="col" class="text-center py-3" width="10%">Imagem</th>
                                <th scope="col" class="text-center py-3" width="20%">Acções</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @forelse ($notes as $note)
                            <tr>
                                <th scope="row" class="text-gray-500">{{ $note->id }}</th>
                                <td class="fw-bold text-white">{{ $note->title }}</td>
                                <td>{{ Str::limit($note->content, 30) }}</td>
                                <td>
                                    <span class="badge text-gray-500" style="background-color: rgba(255, 45, 111, 0.2); color: #ff2d6f;">
                                        {{ $note->category ? $note->category->name : 'Sem categoria' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($note->image)
                                        <img src="{{ asset('storage/' . $note->image) }}" width="50" class="rounded border border-secondary">
                                    @else
                                        <span class="text-gray-500 small">-</span>
                                    @endif
                                </td>
                                <td class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('notes.show', $note->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>

                                    <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-form-action="{{ route('notes.destroy', $note->id) }}" data-note-title="{{ $note->title }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-white">Nenhuma tarefa encontrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-4">
                {{ $notes->links() }}
            </div>
        </div>   
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Confirmar Eliminação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Tem a certeza que pretende apagar a tarefa <strong id="noteTitle" style="color: var(--secondary-custom);"></strong>?
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <form id="deleteForm" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Apagar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const deleteModal = document.getElementById('deleteModal');
        if(deleteModal){
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('deleteForm').action = button.getAttribute('data-form-action');
                document.getElementById('noteTitle').textContent = button.getAttribute('data-note-title');
            });
        }
    </script>
</div>
@endsection