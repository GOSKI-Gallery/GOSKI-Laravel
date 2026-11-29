<header class="flex justify-between items-center h-16 px-8">
    <div class='flex items-center'>
        <a href='/' class='flex items-center group text-zinc-900 dark:text-white'> 
            <svg class="w-auto h-10 transition-transform group-hover:scale-110" viewBox="0 0 64 64" fill="currentColor">
                <path d="M32 7c-8.284 0-15 6.716-15 15s6.716 15 15 15 15-6.716 15-15-6.716-15-15-15zm0 4c6.075 0 11 4.925 11 11s-4.925 11-11 11-11-4.925-11-11 4.925-11 11-11zm0-6c-8.822 0-16 7.178-16 16s7.178 16 16 16 16-7.178 16-16-7.178-16-16-16zm0 2c7.732 0 14 6.268 14 14s-6.268 14-14 14-14-6.268-14-14 6.268-14 14-14zm0-4c-6.617 0-12 5.383-12 12s5.383 12 12 12 12-5.383 12-12-5.383-12-12-12zm0-4c-5.514 0-10 4.486-10 10s4.486 10 10 10 10-4.486 10-10-4.486-10-10-10zm0-4c-4.411 0-8 3.589-8 8s3.589 8 8 8 8-3.589 8-8-3.589-8-8-8z" fill="currentColor"/> ... (line truncated to 2000 chars)
            </svg>
            <h1 class='ml-3 text-3xl font-black tracking-tighter'>{{ config('app.name') }}</h1>
        </a>
    </div>

    <div class="flex items-center gap-3">
        <x-ui.theme-toggle id="theme-toggle-auth" class="p-2" />

        @if(request()->routeIs('landingPage'))
            <x-ui.button
                href="/register"
                variant="outline"
                size="sm">
                Entrar
            </x-ui.button>
        @elseif(request()->is('register'))
            <x-ui.button
                href="/"
                variant="outline"
                size="sm">
                Faça seu login
            </x-ui.button>
        @endif
    </div>
</header>

@push('scripts')
<script>
    if (!window.themeToggleAuthLoaded) {
        window.themeToggleAuthLoaded = true;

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
    }
</script>
@endpush
