<!DOCTYPE html>
<html lang="pt-br" data-type="software">

    @include('shared.head')

    <body class='flex flex-col bg-[var(--bg-body)] min-h-screen' data-motion>

        <x-ui.flash-message />

        <x-auth.header-auth />

        <main class="flex-1 flex items-center justify-center w-full px-4 py-24">
            <div class="w-full max-w-sm mx-auto space-y-6">
                <div class="text-center">
                    <h2 class="text-3xl font-black text-[var(--text-primary)] dark:text-[var(--text-inverse)] mb-2">Faça seu login</h2>
                    <p class="text-sm text-[var(--text-muted)] dark:text-[var(--text-secondary)]">
                        Bem-vindo de volta. Entre com seus dados abaixo.
                    </p>
                </div>

                <x-auth.login-form />
            </div>
        </main>

        @stack('scripts')
    </body>
</html>
