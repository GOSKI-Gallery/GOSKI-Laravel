@props(['title', 'value', 'href' => null, 'icon' => null])

@if ($href)
    <a href="{{ $href }}" class="bg-[var(--bg-card)] border border-[var(--border-color)] rounded-xl p-6 transition-all hover:shadow-md hover:border-zinc-300 dark:hover:border-zinc-600 cursor-pointer group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[var(--text-muted)] dark:text-[var(--text-secondary)]">{{ $title }}</p>
                <p class="mt-3 text-3xl font-black text-[var(--text-primary)]">{{ $value }}</p>
            </div>
            @if ($icon)
                <div class="text-[var(--text-secondary)] dark:text-[var(--text-primary)] group-hover:text-[var(--text-secondary)] dark:group-hover:text-[var(--text-muted)] transition-colors">
                    {{ $icon }}
                </div>
            @endif
        </div>
    </a>
@else
    <div class="bg-[var(--bg-card)] border border-[var(--border-color)] rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[var(--text-muted)] dark:text-[var(--text-secondary)]">{{ $title }}</p>
                <p class="mt-3 text-3xl font-black text-[var(--text-primary)]">{{ $value }}</p>
            </div>
            @if ($icon)
                <div class="text-[var(--text-secondary)] dark:text-[var(--text-primary)]">
                    {{ $icon }}
                </div>
            @endif
        </div>
    </div>
@endif