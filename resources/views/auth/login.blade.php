<!DOCTYPE html>
<html lang="pt-br">

    @include('shared.head')
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="description" content="Faça seu login no GOSKI e acompanhe as expressões do mundo.">

    <body class='flex flex-col bg-[var(--bg-body)] min-h-screen' data-motion>

        <x-ui.flash-message />

        <x-auth.header-auth />

        <main>
            <!-- Hero sozinho, data-enter -->
            <section class="hero flex flex-col items-center justify-center min-h-screen w-full px-4 py-24 text-center" data-enter>
                <div class="max-w-2xl">
                    <h1 class="font-black text-5xl md:text-7xl leading-[0.95] tracking-tighter text-zinc-900 dark:text-white mb-6">
                        Acompanhe as<br>
                        <span class="text-[#6B2FA0] dark:text-[#8B5CF6] font-black">
                            expressões do mundo.
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl text-zinc-600 dark:text-zinc-400 mb-10 max-w-lg mx-auto">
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
                    </div>
                </div>
            </section>

            <!-- Formulário de login -->
            <section class="py-24 px-4">
                <div class="max-w-md mx-auto">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-zinc-900 dark:text-white mb-2">Faça seu login</h2>
                        <p class="text-zinc-600 dark:text-zinc-400 text-sm">
                            Bem-vindo de volta. Faça login para continuar.
                        </p>
                    </div>

                    <x-auth.login-form />
                </div>
            </section>
        </main>

        @stack('scripts')
    </body>
</html>
