@props([
    'type' => 'button',
    'label' => null,
    'variant' => 'primary', // primary, secondary, danger, ghost, outline
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'loading' => false,
    'class' => '',
    'href' => null,
    'id' => null,
])

<?php
$base = 'rounded-xl font-bold transition-all active:scale-[0.96] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed';

$variants = [
    'primary'   => 'bg-accent dark:bg-accent text-[var(--text-inverse)] shadow-lg dark:shadow-none hover:bg-accent-hover dark:hover:bg-accent-hover',
    'secondary' => 'bg-zinc-100 dark:bg-zinc-950 text-[var(--text-primary)] dark:text-[var(--text-inverse)] hover:bg-zinc-200 dark:hover:bg-zinc-900',
    'danger'    => 'bg-red-50 dark:bg-red-900/30 border border-red-100 dark:border-red-900 text-red-600 hover:bg-red-100 dark:hover:bg-red-900/50',
    'ghost'     => 'text-[var(--text-muted)] dark:text-[var(--text-secondary)] hover:bg-zinc-100 dark:hover:bg-zinc-800',
    'outline'   => 'border border-zinc-200 dark:border-zinc-500 text-[var(--text-primary)] dark:text-[var(--text-inverse)] hover:bg-zinc-50 dark:hover:bg-zinc-900/50',
];

$sizes = [
    'sm' => 'px-3 py-1.5 text-xs',
    'md' => 'px-5 py-3 text-sm',
    'lg' => 'px-8 py-3 text-base',
];

$variantClasses = $variants[$variant] ?? $variants['primary'];
$sizeClasses = $sizes[$size] ?? $sizes['md'];

// Sanitize href: remove todas as variantes de aspas para evitar URLs quebradas com aspas.
$cleanHref = $href !== null ? str_replace(['"', "'", '&quot;', '&apos;', '&#39;', '&#34;', '&#x27;', '&#x22;'], '', $href) : null;

// Qualquer href não vazio após limpeza é tratado como link (<a>).
$isValidHref = $cleanHref !== null && $cleanHref !== '';

$tag = $isValidHref ? 'a' : 'button';

$hrefAttr = $isValidHref ? 'href="' . $cleanHref . '"' : '';
$typeAttr = !$isValidHref ? 'type="' . e($type, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5) . '"' : '';

$disabledAttr = $disabled ? 'disabled' : '';
$loadingAttr = $loading ? 'disabled' : '';
$idAttr = $id ? 'id="' . $id . '"' : '';
?>

<{{ $tag }}
    {!! $attributes !!}
    {!! $hrefAttr !!}
    {!! $typeAttr !!}
    {!! $disabledAttr !!}
    {!! $loadingAttr !!}
    {!! $idAttr !!}
    class="{{ $base }} {{ $variantClasses }} {{ $sizeClasses }} {{ $class }}">
    @if ($loading)
        <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @endif
    {{ $slot }}
</{{ $tag }}>
