@extends('layouts.public', ['authHeader' => true])

@section('content')
<div class="flex flex-1 flex-col items-center justify-center px-4">
    <svg class="w-12 h-12 text-[var(--text-muted)] dark:text-[var(--text-secondary)]" viewBox="0 0 64 64" fill="currentColor">
        <circle cx="32" cy="32" r="18" fill="none" stroke="currentColor" stroke-width="4" />
        <path d="M32 14v12l4 4-4 4v16" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
        <path d="M24 24l12 12M36 24L24 36" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
    </svg>
    <h1 class="mt-6 font-black text-7xl tracking-tighter text-[var(--text-primary)] dark:text-[var(--text-inverse)]">500</h1>
    <h2 class="mt-2 font-bold text-xl text-[var(--text-secondary)] dark:text-[var(--text-primary)]">Erro interno do servidor</h2>
    <p class="mt-2 text-sm text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-center max-w-md">
        Algo deu errado do nosso lado. A equipe foi notificada.
    </p>
    @auth
        <a href="{{ route('feed') }}"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Ir para o feed
        </a>
    @else
        <a href="/"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Ir para o início
        </a>
    @endauth
</div>
@endsection
