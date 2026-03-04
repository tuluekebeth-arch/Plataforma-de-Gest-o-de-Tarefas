@if(auth()->check() && auth()->user()->role?->name === 'admin')
    {{ $slot }}
@endif
