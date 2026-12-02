@props([
    'id' => 'modal',
    'title' => null,
    'closeLabel' => 'Fechar',
    'class' => '',
    'overlayClass' => '',
    'contentClass' => '',
    'showCloseButton' => true,
    'closable' => true,
])

<div id="{{ $id }}"
     class="fixed inset-0 z-100 hidden items-center justify-center bg-[var(--bg-overlay)] p-4 backdrop-blur-sm transition-opacity duration-200 {{ $overlayClass }}"
     {{ $closable ? 'data-modal' : '' }}>

    <div class="relative w-full max-w-lg transform overflow-hidden rounded-2xl border border-zinc-800 dark:border-zinc-700 bg-[var(--bg-card)] shadow-2xl transition-all duration-200 {{ $contentClass }}">

        @if ($title || $showCloseButton)
            <div class="flex items-center justify-between border-b border-zinc-800 dark:border-zinc-700 bg-[var(--bg-surface)] px-6 py-4">
                @if ($title)
                    <h2 class="text-xl font-bold tracking-tight text-[var(--text-primary)] dark:text-[var(--text-inverse)]">{{ $title }}</h2>
                @endif

                @if ($showCloseButton)
                    <button id="close-{{ $id }}"
                            class="cursor-pointer p-1 text-[var(--text-muted)] dark:text-[var(--text-secondary)] transition-colors hover:text-[var(--text-secondary)] dark:hover:text-[var(--text-primary)]"
                            aria-label="{{ $closeLabel }}">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>
        @endif

        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    if (!window.modalLoaded_{{ $id }}) {
        window.modalLoaded_{{ $id }} = true;

        const modal_{{ $id }} = document.getElementById('{{ $id }}');
        const closeBtn_{{ $id }} = document.getElementById('close-{{ $id }}');

        window.openModal_{{ $id }} = () => {
            modal_{{ $id }}.classList.remove('hidden');
            modal_{{ $id }}.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };

        const closeModal_{{ $id }} = () => {
            modal_{{ $id }}.classList.add('hidden');
            modal_{{ $id }}.classList.remove('flex');
            document.body.style.overflow = 'auto';
        };

        @if ($showCloseButton)
        <script>
            closeBtn_{{ $id }}.addEventListener('click', closeModal_{{ $id }});
        </script>
        @endif
        @if ($closable)
        <script>
            modal_{{ $id }}.addEventListener('click', function(e) {
                if (e.target === modal_{{ $id }}) closeModal_{{ $id }}();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal_{{ $id }}.classList.contains('hidden')) {
                    closeModal_{{ $id }}();
                }
            });
        </script>
        @endif
    }
</script>
@endpush
