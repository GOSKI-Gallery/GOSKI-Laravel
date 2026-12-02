<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module" integrity="sha384-E7dy6eN+cKffMM/2+QF5MMP1q8KS0AT4IlmT4v3mG2mNZ7ISeLRPdlHrlWJK/8yx" crossorigin="anonymous"></script>
<el-dropdown class="inline-block">
    <button id="user-menu-btn"
            class="flex items-center gap-2 hover:bg-zinc-50 dark:hover:bg-zinc-800 px-2 py-1 rounded-full transition cursor-pointer"
            aria-label="Menu do usuário"
            aria-haspopup="true"
            aria-expanded="false">
        <div class="w-8 h-8 rounded-full overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 flex items-center justify-center">
            @php
                $avatarUrl = Auth::user()->profile_photo_url ?? '';
            @endphp
            <img class="w-full h-full object-cover {{ $avatarUrl ? '' : 'hidden' }}"
                src="{{ $avatarUrl }}" alt="ProfilePicture"
                onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <svg class="w-4 h-4 text-[var(--text-muted)] dark:text-[var(--text-secondary)] hidden" viewBox="0 0 24 24" fill="none">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
            </svg>
        </div>
        <svg viewBox="0 0 20 20" class="w-4 h-4 text-[var(--text-primary)] dark:text-[var(--text-inverse)]">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" fill="currentColor"/>
        </svg>
    </button>

    <el-menu anchor="bottom end" popover class="bg-[var(--bg-card)] dark:bg-zinc-950 shadow-lg rounded-md border border-zinc-800 dark:border-zinc-700 w-56">
        <div class="py-1">
            @if(isset(Auth::user()->role) && Auth::user()->role === 'admin')
                <a href="/admin"
                    class="flex items-center justify-between focus:bg-zinc-100 dark:focus:bg-zinc-800 px-5 py-3 focus:outline-hidden text-[var(--text-secondary)] dark:text-[var(--text-primary)] focus:text-zinc-900 dark:focus:text-white">
                    <span class="text-sm font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)]">Dashboard</span>
                    <svg class="w-5 h-5 text-[var(--text-muted)] dark:text-[var(--text-secondary)]" viewBox="0 0 24 24" fill="none">
                        <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" fill="currentColor"/>
                    </svg>
                </a>
            @else
                <a href="/profile"
                    class="flex items-center justify-between focus:bg-zinc-100 dark:focus:bg-zinc-800 px-5 py-3 focus:outline-hidden text-[var(--text-secondary)] dark:text-[var(--text-primary)] focus:text-zinc-900 dark:focus:text-white">
                    <span class="text-sm font-bold text-[var(--text-primary)] dark:text-[var(--text-inverse)]">Meu perfil</span>
                    <svg class="w-5 h-5 text-[var(--text-muted)] dark:text-[var(--text-secondary)]" viewBox="0 0 24 24" fill="none">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" fill="currentColor"/>
                    </svg>
                </a>
            @endif

            <x-ui.theme-toggle id="theme-toggle-menu" class="w-full" />

            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center justify-between focus:bg-zinc-100 dark:focus:bg-zinc-800 px-5 py-3 focus:outline-hidden w-full cursor-pointer"
                    aria-label="Sair da conta">
                    <span class="text-sm font-bold text-red-600">Sair</span>
                    <svg class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="none">
                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" fill="currentColor"/>
                    </svg>
                </button>
            </form>
        </div>
    </el-menu>
</el-dropdown>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const userMenuBtn = document.getElementById('user-menu-btn');
        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', function () {
                const expanded = userMenuBtn.getAttribute('aria-expanded') === 'true';
                userMenuBtn.setAttribute('aria-expanded', String(!expanded));
            });
        }
    });
</script>
