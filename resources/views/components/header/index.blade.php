<header class="top-0 z-50 sticky bg-white dark:bg-zinc-950 border-b border-zinc-200 dark:border-zinc-800">
    <div class="mx-auto px-4 max-w-6xl">
        <div class="flex justify-between items-center h-16"> 
            
            <div class="flex items-center hover:opacity-60 cursor-pointer">
                <a href="/feed" class="flex items-center group text-gray-900 dark:text-white">
                    <img src='{{ asset('images/icons/icon.png') }}' alt='{{ config('app.name') }}' class='logo-img h-10 w-auto transition-transform' loading='lazy' width='64' height='64'>
                    <h1 class="ml-2 font-black text-2xl tracking-tighter">
                        {{ config('app.name') }}
                    </h1>
                </a>
            </div>
            
            <div class="flex items-center gap-6">
                <button id="open-modal-btn" class="hover:opacity-60 transition-all cursor-pointer">
                    <svg class="w-7 h-7 text-[#18181b] dark:text-white" viewBox="0 0 24 24" fill="none">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" fill="currentColor"/>
                    </svg>
                </button>

                <button id="notification-btn" class="hover:opacity-60 transition-all cursor-pointer">
                    <svg class="w-7 h-7 text-[#18181b] dark:text-white" viewBox="0 0 24 24" fill="none">
                        <path d="M12 22c1.1 0 2-.9 2-2h-4a2 2 0 0 0 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z" fill="currentColor"/>
                    </svg>
                </button>

                <x-header.menu />
            </div>
        </div>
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
</style>