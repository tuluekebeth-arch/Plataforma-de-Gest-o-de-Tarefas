<style>
    .profile-form .form-control {
        background-color: #1a1a1e !important;
        border: 1px solid #333 !important;
        color: #fff !important;
        border-radius: 10px;
        min-height: 46px;
    }

    .profile-form .form-control:focus {
        border-color: #7b2fff !important;
        box-shadow: 0 0 0 0.25rem rgba(123, 47, 255, 0.2) !important;
    }

    .profile-form .form-label {
        color: #d5d9e0;
        font-weight: 600;
        margin-bottom: 0.4rem;
    }

    .btn-brand {
        background-color: #7b2fff;
        border: none;
        color: #fff;
        border-radius: 999px;
        padding: 0.6rem 1.25rem;
        font-weight: 700;
    }

    .btn-brand:hover {
        background-color: #ff2d6f;
        color: #fff;
    }
</style>

<section class="profile-form">
    <header class="mb-4">
        <h2 class="h5 fw-bold text-white mb-2">{{ __('Informações do Perfil') }}</h2>
        <p class="small text-secondary mb-0">{{ __('Atualize seu nome e email.') }}</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Nome') }}</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @if($errors->get('name'))
                <div class="text-danger small mt-1">{{ $errors->first('name') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @if($errors->get('email'))
                <div class="text-danger small mt-1">{{ $errors->first('email') }}</div>
            @endif
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mb-3">
                <p class="small text-light mb-1">{{ __('Seu email ainda não foi verificado.') }}</p>
                <button form="send-verification" class="btn btn-link p-0 text-decoration-none">
                    {{ __('Reenviar email de verificação') }}
                </button>

                @if (session('status') === 'verification-link-sent')
                    <p class="small text-success mt-2 mb-0">{{ __('Link de verificação enviado novamente.') }}</p>
                @endif
            </div>
        @endif

        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2">
            <button type="submit" class="btn btn-brand">{{ __('Guardar') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="small text-secondary mb-0"
                >{{ __('Guardado.') }}</p>
            @endif
        </div>
    </form>
</section>
