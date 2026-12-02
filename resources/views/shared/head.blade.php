<head>
    <title>GOSKI</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="page-type" content="{{ $pageType ?? 'software' }}">
    <meta name="site-kind" content="{{ $siteKind ?? 'software' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://a.basemaps.cartocdn.com" crossorigin>
    <link rel="preconnect" href="https://b.basemaps.cartocdn.com" crossorigin>
    <link rel="preconnect" href="https://c.basemaps.cartocdn.com" crossorigin>
    <link rel="preconnect" href="https://d.basemaps.cartocdn.com" crossorigin>
    <link rel="preconnect" href="https://nominatim.openstreetmap.org" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Krona+One&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script>
        (function() {
            var root = document.documentElement;
            var STORAGE_KEY = 'theme';

            function getStoredTheme() {
                try {
                    var value = localStorage.getItem(STORAGE_KEY);
                    return value === 'light' || value === 'dark' ? value : null;
                } catch (e) {
                    return null;
                }
            }

            function storeTheme(theme) {
                try {
                    localStorage.setItem(STORAGE_KEY, theme);
                } catch (e) {
                    /* Modo privado / storage bloqueado: o tema continua funcionando na sessão. */
                }
            }

            function syncToggles(theme) {
                var isDark = theme === 'dark';
                var label = isDark ? 'Ativar tema claro' : 'Ativar tema escuro';
                document.querySelectorAll('[data-theme-toggle]').forEach(function(btn) {
                    btn.setAttribute('aria-label', label);
                    btn.setAttribute('title', label);
                });
            }

            function applyTheme(theme) {
                // data-theme precisa existir sempre: sem ele o CSS fica híbrido
                // (variáveis escuras com as variantes dark: desligadas).
                root.setAttribute('data-theme', theme);
                syncToggles(theme);
            }

            // Dark é o padrão quando não há preferência armazenada.
            applyTheme(getStoredTheme() || 'dark');

            // Acompanha a preferência do sistema apenas enquanto o usuário não escolher um tema.
            window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', function(e) {
                if (!getStoredTheme()) {
                    applyTheme(e.matches ? 'light' : 'dark');
                }
            });

            // Toggle único e global: qualquer elemento com data-theme-toggle alterna o tema.
            document.addEventListener('click', function(e) {
                var btn = e.target.closest ? e.target.closest('[data-theme-toggle]') : null;
                if (!btn) return;

                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                storeTheme(next);
                applyTheme(next);
            });

            document.addEventListener('DOMContentLoaded', function() {
                syncToggles(root.getAttribute('data-theme') || 'dark');
            });
        })();
    </script>
</head>
