@session('success')
    <div class="alert alert-success alert-dismissible fade show bg-green-500" role="alert">
        <strong>Sucesso!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif