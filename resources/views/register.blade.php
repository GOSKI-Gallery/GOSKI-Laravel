<!DOCTYPE html>
<html lang="pt-br">

@include('shared.head')

<body class='flex min-h-screen flex-col bg-[var(--bg-body)]'>

    <x-ui.flash-message />

    <x-auth.header-auth />

    <div class="flex justify-center">
        <div class="flex w-full max-w-fit flex-col items-start">
            <div class="flex flex-col items-start justify-center gap-3 py-24">
                <div class="pb-6 font-black text-6xl text-start leading-[0.9] tracking-tighter text-[var(--text-primary)]">
                    <h2>Crie sua conta e se</h2>
                    <p>
                        <span class="text-[var(--accent-text)] font-black">
                            expresse.
                        </span>
                    </p>
                </div>

                <h3 class="text-center text-xl font-bold text-[var(--text-secondary)]">
                    Crie sua conta.
                </h3>

                <x-auth.user-form 
                    action="/register" 
                    buttonText="Cadastrar" 
                    :show-password="true" 
                    :show-password-confirmation="true"
                    :show-avatar="false" 
                />
            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
