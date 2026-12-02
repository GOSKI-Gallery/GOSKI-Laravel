@extends('layouts.public', ['authHeader' => true])

@section('content')
<div class="flex flex-1 flex-col items-center justify-center px-4">
    <svg class="w-12 h-12 text-[var(--text-muted)] dark:text-[var(--text-secondary)]" viewBox="0 0 64 64" fill="currentColor">
        <path d="M22 28h20v24H22zm4-10a6 6 0 0 1 12 0v10h-4V18a2 2 0 0 0-4 0v10h-4V18zm6 18v6m0-2l6-6m-6 6l-6-6" />
    </svg>
    <h1 class="mt-6 font-black text-7xl tracking-tighter text-[var(--text-primary)] dark:text-[var(--text-inverse)]">403</h1>
    <h2 class="mt-2 font-bold text-xl text-[var(--text-secondary)] dark:text-[var(--text-primary)]">Acesso negado</h2>
    <p class="mt-2 text-sm text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-center max-w-md">
        Você não tem permissão para acessar este recurso.
    </p>
    @auth
        <a href="{{ route('feed') }}"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Ir para o feed
        </a>
    @else
        <a href="/"
           class="mt-8 px-6 py-3 text-xs font-bold uppercase tracking-tight rounded-xl bg-accent text-[var(--text-inverse)] dark:bg-[var(--text-inverse)] dark:text-[var(--text-primary)] hover:opacity-80 transition-all">
            Fazer login
        </a>
    @endauth
</div>
@endsection
