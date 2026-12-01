<header class="flex justify-between items-center h-16 px-8">
    <div class='flex items-center'>
        <a href='/' class='flex items-center group text-zinc-900 dark:text-white'> 
            <img src='{{ asset('images/icons/icon.png') }}' alt='{{ config('app.name') }}' class='logo-img h-10 w-auto transition-transform group-hover:scale-110' loading='lazy' width='64' height='64'>
            <h1 class='ml-3 text-3xl font-black tracking-tighter'>{{ config('app.name') }}</h1>
        </a>
    </div>

    <div class="flex items-center gap-3">
        <x-ui.theme-toggle id="theme-toggle-auth" class="p-2" />

        @if(request()->routeIs('landingPage'))
            <x-ui.button
                href="{{ route('register.form') }}"
                variant="outline"
                size="sm">
                Entrar
            </x-ui.button>
        @elseif(request()->is('register'))
            <x-ui.button
                href="{{ route('landingPage') }}"
                variant="outline"
                size="sm">
                Faça seu login
            </x-ui.button>
        @endif
    </div>
</header>

<style>
    .logo-img {
        filter: invert(0);
        transition: filter 0.2s ease;
    }
    [data-theme="light"] .logo-img {
        filter: invert(1) grayscale(1) contrast(1.5);
    }
    [data-theme="dark"] .logo-img {
        filter: invert(1) grayscale(1) contrast(1.5);
    }
</style>

@push('scripts')
<script>
    if (!window.themeToggleAuthLoaded) {
        window.themeToggleAuthLoaded = true;

        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('theme-toggle-auth');
            if (!toggleBtn) return;

            const html = document.documentElement;
            const sunIcon = toggleBtn.querySelector('.sun-icon');
            const moonIcon = toggleBtn.querySelector('.moon-icon');

            function updateUI() {
                const isDark = html.getAttribute('data-theme') === 'dark';
                if (sunIcon) sunIcon.classList.toggle('hidden', !isDark);
                if (moonIcon) moonIcon.classList.toggle('hidden', isDark);
            }

            updateUI();

            toggleBtn.addEventListener('click', function () {
                const isDark = html.getAttribute('data-theme') === 'dark';
                const newTheme = isDark ? 'light' : 'dark';
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateUI();
            });
        });
    }
</script>
@endpush
