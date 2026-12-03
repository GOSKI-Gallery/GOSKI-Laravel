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

/*
 * Tokens de cor vêm de resources/css/app.css.
 * - `bg-accent` exige o namespace `--color-accent` do Tailwind v4 (sem isso a
 *   utilitária não é gerada e o botão fica sem fundo).
 * - `text-[color:var(--text-on-accent,#ffffff)]` é branco nos dois temas:
 *   #ffffff sobre #6B2FA0 = 7:1. O fallback `#ffffff` é uma rede de
 *   segurança: se o bundle CSS em produção estiver desatualizado e a
 *   variável não existir, o `color` cai no valor herdado (preto) e o botão
 *   fica invisível sobre o fundo escuro.
 * - `--text-primary` já alterna entre claro/escuro sozinho; nunca combinar com
 *   `--text-inverse`, que no tema escuro vale #09090b (preto sobre preto).
 * - `shadow-button` usa o token `--shadow-button`: no tema escuro a sombra
 *   preta sobre #09090b seria invisível, então usamos um halo claro.
 */
$variants = [
    'primary'   => 'bg-accent text-[color:var(--text-on-accent,#ffffff)] shadow-button hover:bg-accent-hover active:bg-accent-active',
    'secondary' => 'bg-zinc-100 dark:bg-zinc-900 text-[var(--text-primary)] hover:bg-zinc-200 dark:hover:bg-zinc-800',
    'danger'    => 'bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-300 hover:bg-red-100 dark:hover:bg-red-950/60',
    'ghost'     => 'text-[var(--text-secondary)] hover:bg-zinc-100 dark:hover:bg-zinc-800',
    'outline'   => 'border border-zinc-200 dark:border-zinc-500 bg-transparent text-[var(--text-primary)] hover:bg-zinc-50 dark:hover:bg-zinc-800/50',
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
