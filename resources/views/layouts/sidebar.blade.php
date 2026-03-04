<style>
    :root {
        --primary-custom: #7b2fff;
        --secondary-custom: #ff2d6f;
        --dark-bg: #0b0b0f;
        --sidebar-bg: #060608;
    }

    .sidebar-wrapper {
        width: 280px;
        min-width: 280px; /* Garante que não encolha */
        height: 100vh;
        background-color: var(--sidebar-bg);
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        font-family: 'Merriweather Sans', sans-serif;
        position: sticky;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 1.5rem;
    }

    .brand-text {
        font-weight: 700;
        color: white;
        text-decoration: none;
        font-size: 1.5rem;
        margin-bottom: 2rem;
        display: block;
    }

    .nav-link {
        color: #adb5bd;
        padding: 0.8rem 1rem;
        border-radius: 8px;
        transition: all 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 0.5rem;
    }

    .nav-link:hover, .nav-link.active {
        background: rgba(123, 47, 255, 0.1);
        color: var(--primary-custom);
    }

    .btn-logout {
        margin-top: auto;
        background: transparent;
        border: 1px solid rgba(255, 45, 111, 0.3);
        color: var(--secondary-custom);
        width: 100%;
        padding: 0.8rem;
        border-radius: 8px;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background: var(--secondary-custom);
        color: white;
    }

    @media (max-width: 991.98px) {
        .sidebar-wrapper {
            width: 100%;
            min-width: 100%;
            height: auto;
            position: relative;
            top: auto;
        }
    }
</style>

<div class="sidebar-wrapper">
    <a href="{{ route('dashboard') }}" class="brand-text text-center" height="40">< CDCI Task ><hr></a>
    
    <nav class="nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('notes.index') }}" class="nav-link {{ request()->routeIs('notes.*') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i> Tarefas
        </a>
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Categorias
        </a>

        @if(auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin')
            <hr class="text-white opacity-25">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Usuários
            </a>
        @endif
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="btn-logout">
            <i class="bi bi-box-arrow-right">Sair</i> 
        </button>
    </form>
</div>
