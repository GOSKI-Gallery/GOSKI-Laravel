#!/bin/sh
set -e

mkdir -p storage/framework/views storage/framework/cache storage/framework/sessions storage/logs bootstrap/cache

# Permite que o php-fpm (www-data) grave logs e caches criados pelo entrypoint (root)
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi

# Sincroniza os assets compilados no build da imagem com o volume de build.
#
# O volume `app_build` (docker-compose.yml) é nomeado e PERSISTE entre deploys.
# Sem esta sincronização ele continuaria servindo o bundle do primeiro deploy:
# o HTML vinha novo (imagem + git pull) mas o CSS antigo, quebrando tokens como
# --text-on-accent (texto preto no botão) e .bg-accent (botão sem fundo).
#
# A cópia é feita para um staging antes de substituir o conteúdo do volume:
# se o `cp` falhar, o site continua servindo o bundle anterior em vez de ficar
# sem CSS. Apenas o serviço `app` faz a sincronização: worker e nginx montam o
# mesmo volume e usam o que ele já sincronizou (evita race na substituição).
if [ "${SYNC_BUILD_ASSETS:-false}" = "true" ] && [ -d /opt/goski-build ]; then
    echo "→ Sincronizando assets de produção..."
    staging="/tmp/goski-assets.$$"
    rm -rf "$staging"
    mkdir -p "$staging"
    cp -a /opt/goski-build/. "$staging/"

    mkdir -p public/build
    # Remove os assets do build anterior (hashes antigos) antes de copiar.
    find public/build -mindepth 1 -maxdepth 1 -exec rm -rf {} +
    cp -a "$staging/." public/build/
    rm -rf "$staging"
    echo "✓ Assets sincronizados: $(ls public/build/assets | wc -l) arquivo(s)"
fi

if [ "${SKIP_DB_CHECK:-false}" != "true" ]; then
    echo "→ Aguardando banco de dados ficar pronto..."
    max_tries=30
    try=0
    until php -r "new PDO('pgsql:host=${DB_HOST};port=${DB_PORT:-5432};dbname=${DB_DATABASE};sslmode=${DB_SSLMODE:-require}', '${DB_USERNAME}', '${DB_PASSWORD}');" 2>/dev/null || [ $try -ge $max_tries ]; do
        try=$((try + 1))
        sleep 1
    done

    if [ $try -ge $max_tries ]; then
        echo "✗ Banco não respondeu após $max_tries segundos"
        exit 1
    fi
    echo "✓ Banco pronto"

    echo "→ Criando schema laravel..."
    php -r "new PDO('pgsql:host=${DB_HOST};port=${DB_PORT:-5432};dbname=${DB_DATABASE};sslmode=${DB_SSLMODE:-require}', '${DB_USERNAME}', '${DB_PASSWORD}')->exec('CREATE SCHEMA IF NOT EXISTS laravel');" 2>&1

    if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ] || [ ${#APP_KEY} -lt 20 ]; then
        echo "→ Gerando APP_KEY..."
        php artisan key:generate --force
    fi

    echo "→ Rodando migrations..."
    if ! php artisan migrate --force 2>&1; then
        echo "✗ Migrations falharam (o container sobe mesmo assim; revise laravel.log)"
    fi
fi

if [ "$APP_ENV" = "production" ]; then
    echo "→ Cache de produção..."
    php artisan config:cache
    if ! php artisan route:cache 2>&1; then
        echo "✗ Route cache falhou (o container sobe mesmo assim; revise laravel.log)"
        php artisan route:clear 2>/dev/null || true
    fi
    if ! php artisan view:cache 2>&1; then
        echo "✗ View cache falhou (o container sobe mesmo assim; revise laravel.log)"
    fi
fi

echo "✓ App pronto"
exec "$@"
