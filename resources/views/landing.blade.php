<!DOCTYPE html>
<html lang="pt-br" data-type="software">

    @include('shared.head')

    <body class='flex flex-col bg-[var(--bg-body)] min-h-screen' data-motion>

        <x-ui.flash-message />

        <x-auth.header-auth />

        <main>
            <!-- Screen 1: Hero sozinho, data-enter, uma ação principal -->
            <section class="hero flex flex-col items-center justify-center min-h-screen w-full px-4 py-24 text-center" data-enter>
                <div class="max-w-2xl">
                    <h1 class="font-black text-6xl md:text-8xl leading-[0.95] tracking-tighter text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-6">
                        Acompanhe as<br>
                        <span class="text-[#6B2FA0] dark:text-[#8B5CF6] font-black">
                            expressões do mundo.
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl text-[var(--text-muted)] dark:text-[var(--text-secondary)] mb-10 max-w-lg mx-auto">
                        Uma rede social para criar, conectar e compartilhar o que importa de verdade, sem ruído.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center w-full">
                        <x-ui.button
                            href="{{ route('register.form') }}"
                            variant="primary"
                            size="lg"
                            class="w-full sm:w-auto">
                            Cadastre-se
                        </x-ui.button>
                        <x-ui.button
                            href="{{ route('login') }}"
                            variant="outline"
                            size="lg"
                            class="w-full sm:w-auto">
                            Entrar
                        </x-ui.button>
                    </div>
            </section>

            <!-- Screen 2: Uma seção, dealt moment (type-led) -->
            <section class="py-24 px-4 bg-[var(--bg-surface)]">
                <div class="max-w-4xl mx-auto">
                    <h2 class="text-3xl font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-8 text-center">
                        Sua expressão, seu espaço
                    </h2>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#6B2FA0] dark:text-[#8B5CF6]" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-3">Crie</h3>
                            <p class="text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-sm leading-relaxed">
                                Publique suas expressões e alcance quem realmente importa.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#6B2FA0] dark:text-[#8B5CF6]" viewBox="0 0 24 24" fill="none">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-3">Conecte</h3>
                            <p class="text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-sm leading-relaxed">
                                Siga pessoas que compartilham as mesmas expressões que você.
                            </p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 rounded-2xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-[#6B2FA0] dark:text-[#8B5CF6]" viewBox="0 0 24 24" fill="none">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="14 2 14 8 20 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-3">Compartilhe</h3>
                            <p class="text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-sm leading-relaxed">
                                Deixe sua marca no mundo com cada expressão publicada.
                            </p>
                        </div>
                    </div>
                    <p class="mt-6 text-sm text-[var(--text-muted)] dark:text-[var(--text-secondary)] text-center">
                        <a href="{{ route('login') }}" class="text-[#6B2FA0] dark:text-[#8B5CF6] font-bold hover:underline">Faça seu login</a>
                    </p>
                </div>
            </section>

            <!-- Screen 3: CTA secundária, dealt moment (photo-led placeholder) -->
            <section class="py-24 px-4 bg-[var(--bg-surface)]">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-6">
                        Pronto para começar?
                    </h2>
                    <x-ui.button
                        href="{{ route('register.form') }}"
                        variant="outline"
                        size="lg">
                        Criar minha conta
                    </x-ui.button>
                </div>
            </section>
        </main>

        @stack('scripts')
    </body>
</html>
<!-- CI re-run trigger -->
