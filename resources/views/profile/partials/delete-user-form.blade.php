<section class="profile-form">
    <header class="mb-4">
        <h2 class="h5 fw-bold text-white mb-2">{{ __('Excluir Conta') }}</h2>
        <p class="small text-secondary mb-0">{{ __('Ao excluir sua conta, todos os dados serão removidos permanentemente.') }}</p>
    </header>

    <button type="button" class="btn btn-outline-danger rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        {{ __('Excluir Conta') }}
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-light border border-secondary">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-secondary">
                        <h5 class="modal-title" id="confirmUserDeletionModalLabel">{{ __('Confirmar exclusão da conta') }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="small text-secondary mb-3">
                            {{ __('Esta ação não pode ser desfeita. Informe sua senha para confirmar.') }}
                        </p>

                        <label for="password" class="form-label">{{ __('Senha') }}</label>
                        <input id="password" name="password" type="password" class="form-control" placeholder="{{ __('Senha') }}">
                        @if($errors->userDeletion->get('password'))
                            <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>

                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-light rounded-pill px-4" data-bs-dismiss="modal">
                            {{ __('Cancelar') }}
                        </button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            {{ __('Excluir definitivamente') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($errors->userDeletion->isNotEmpty())
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var myModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
                myModal.show();
            });
        </script>
    @endif
</section>
