@extends('layouts.admin')

@section('content')
<style>
    .profile-page {
        background: radial-gradient(1200px 700px at 10% -10%, rgba(123, 47, 255, 0.2), transparent),
                    radial-gradient(900px 500px at 100% 0%, rgba(255, 45, 111, 0.12), transparent);
    }

    .profile-card {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 16px;
    }

    .profile-intro {
        color: #c5cad4;
    }

    @media (max-width: 767.98px) {
        .profile-card {
            border-radius: 12px;
        }
    }
</style>

<div class="profile-page py-4 py-md-5">
    <div class="container-fluid px-3 px-md-4">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="mb-4">
                    <h3 class="text-white fw-bold mb-2">Gestão da Conta</h3>
                    <p class="profile-intro mb-0">Atualize seus dados com seguranca e controle total.</p>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-lg-7">
                        <div class="profile-card p-3 p-md-4 h-100">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="profile-card p-3 p-md-4 mb-4">
                            @include('profile.partials.update-password-form')
                        </div>

                        <div class="profile-card p-3 p-md-4 border border-danger border-opacity-25">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
