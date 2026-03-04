@extends('layouts.admin')

@section('content')
<style>
    /* Reutilizando estilos da tabela */
    .table-custom { color: #adb5bd; vertical-align: middle; }
    .table-custom thead th {
        border-bottom: 1px solid rgba(220, 53, 69, 0.3); /* Vermelho para lixeira */
        color: #ff6b6b;
        background-color: rgba(220, 53, 69, 0.1);
    }
    .table-custom td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        background-color: transparent; 
    }
    .modal-content { background-color: #1a1a1e; border: 1px solid #333; color: white; }
    .btn-close { filter: invert(1); }
</style>

<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        @include('partials.success-message')


        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
            <div>
                <h2 class="fw-bold mb-2 text-white">Lixeira</h2>
                <p class="text-gray-500 mb-0">Categorias apagadas ({{ $trashCount }})</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left"></i> Voltar às Categorias
            </a>
        </div>

        @if ($trashCount > 0)
            <div class="card p-0 overflow-hidden" style="background-color: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="text-center py-3" width="5%">#</th>
                                <th scope="col" class="text-center py-3">Título</th>
                                <th scope="col" class="text-center py-3" width="20%">Acções</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            @foreach ($categories as $category)
                            <tr>
                                <th scope="row" class="text-gray-500">{{ $category->id }}</th>
                                <td class="text-white opacity-75">{{ $category->name }}</td>
                                <td class="d-flex gap-2 justify-content-center">
                                    <form action="{{ route('categories.restore', $category->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-arrow-counterclockwise"></i> Restaurar
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#forceDeleteModal" data-form-action="{{ route('categories.forceDelete', $category->id) }}" data-category-title="{{ $category->title }}">
                                        <i class="bi bi-x-lg"></i> Apagar
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card p-5 text-center border-0" style="background: transparent;">
                <div class="text-gray-500">
                    <i class="bi bi-recycle display-1 mb-3 d-block"></i>
                    <h5>Lixeira vazia</h5>
                    <p>Nenhuma categoria foi apagada.</p>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="forceDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">Apagar Permanentemente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Tem a certeza? A categoria <strong id="categoryTitle" class="text-danger"></strong> será removida para sempre.
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="forceDeleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Confirmar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const forceDeleteModal = document.getElementById('forceDeleteModal');
    if(forceDeleteModal){
        forceDeleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('forceDeleteForm').action = button.getAttribute('data-form-action');
            document.getElementById('categoryTitle').textContent = button.getAttribute('data-category-title');
        });
    }
</script>
@endsection
