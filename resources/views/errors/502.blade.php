@extends('layouts.public', ['authHeader' => true])

@section('content')
<div class="flex flex-1 flex-col items-center justify-center px-4">
    <svg class="w-12 h-12 text-[var(--text-muted)] dark:text-[var(--text-secondary)]" viewBox="0 0 64 64" fill="currentColor">
        <path d="M20 34c0-6 4-10 10-10 2-6 8-10 14-8 4-4 10-3 12 3 4 0 6 3 6 7H20z" />
        <path d="M22 36h28v12H22zm4-2v-2a10 10 0 0 1 20 0v2" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        <path d="M32 38v6m0 2v-2" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
    </svg>
    <h1 class="mt-6 font-black text-7xl tracking-tighter text-[var(--text-primary)] dark:text-[var(--text-inverse)]">502</h1>
    <h2 class="mt-2 font-bold text-xl text-[var(--text-secondary)] dark:text-[var(--text-primary)]">Serviço temporariamente indisponível</h2>
    <p class="mt-2 text-sm text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-center max-w-md">
        O servidor está sobrecarregado ou passando por instabilidade. Tente novamente mais tarde.
    </p>
    @auth
        <a href="{{ route('feed') }}"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Tentar novamente
        </a>
    @else
        <a href="/"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Ir para o início
        </a>
    @endauth
</div>
@endsection
