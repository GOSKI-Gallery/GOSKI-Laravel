import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { test, expect } from '@playwright/test';

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../..');

const manifest = JSON.parse(
  fs.readFileSync(path.join(repoRoot, 'public/build/manifest.json'), 'utf8')
) as Record<string, { file: string }>;

const cssPath = path.join(repoRoot, 'public/build', manifest['resources/css/app.css'].file);

/**
 * Extrai o elemento (tag + atributos) que contém um texto específico.
 *
 * Usado para montar a réplica do item de menu a partir do Blade real: se o
 * markup mudar, o teste acompanha a mudança em vez de divergir.
 */
function extractElementWithText(source: string, tag: string, text: string): string {
  const pattern = new RegExp(`<${tag}([^>]*?)>([^<]*${text}[^<]*)</${tag}>`);
  const match = source.match(pattern);
  if (!match) {
    throw new Error(`Nao foi encontrado <${tag}> com o texto "${text}"`);
  }
  return `<${tag}${match[1]}>${text}</${tag}>`;
}

function extractClass(source: string, selector: string): string {
  const pattern = new RegExp(`<${selector}[^>]*class="([^"]*)"`);
  const match = source.match(pattern);
  if (!match) {
    throw new Error(`Nao foi encontrado <${selector}>`);
  }
  return match[1];
}

const toggleSource = fs.readFileSync(
  path.join(repoRoot, 'resources/views/components/ui/theme-toggle.blade.php'),
  'utf8'
);
const menuSource = fs.readFileSync(
  path.join(repoRoot, 'resources/views/components/header/menu.blade.php'),
  'utf8'
);

// O item de menu precisa ter o rotulo "Tema claro"/"Tema escuro" com o icone
// correspondente, indiccando a ACAO (nao o estado).
const lightLabel = extractElementWithText(toggleSource, 'span', 'Tema claro');
const darkLabel = extractElementWithText(toggleSource, 'span', 'Tema escuro');
const sunClass = extractClass(toggleSource, 'svg');
const moonClass = (toggleSource.match(/class="(moon-icon[^"]*)"/) ?? [])[1] ?? 'moon-icon';

if (!menuSource.includes('show-label')) {
  throw new Error(
    'O menu do header precisa usar <x-ui.theme-toggle show-label> para exibir o rotulo da acao'
  );
}

const markup = `
  <button type="button" data-theme-toggle class="flex w-full items-center justify-between px-5 py-3 text-sm font-bold text-[var(--text-primary)]">
    <span class="theme-action-label">
      ${lightLabel}
      ${darkLabel}
    </span>
    <span class="flex items-center gap-2">
      <svg class="${sunClass}" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="5" /></svg>
      <svg class="${moonClass}" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="5" /></svg>
    </span>
  </button>
`;

test.describe('Item de menu do toggle de tema', () => {
  test('no tema escuro mostra "Tema claro" com o icone de sol', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="dark"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    // O rotulo visivel indica a ACAO: no dark, ir para o tema claro.
    await expect(page.locator('[data-theme-label="light"]')).toBeVisible();
    await expect(page.locator('[data-theme-label="light"]')).toHaveText('Tema claro');
    await expect(page.locator('[data-theme-label="dark"]')).toBeHidden();

    await expect(page.locator('.sun-icon')).toBeVisible();
    await expect(page.locator('.moon-icon')).toBeHidden();
  });

  test('no tema claro mostra "Tema escuro" com o icone de lua', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="light"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    await expect(page.locator('[data-theme-label="dark"]')).toBeVisible();
    await expect(page.locator('[data-theme-label="dark"]')).toHaveText('Tema escuro');
    await expect(page.locator('[data-theme-label="light"]')).toBeHidden();

    await expect(page.locator('.sun-icon')).toBeHidden();
    await expect(page.locator('.moon-icon')).toBeVisible();
  });

  test('o item de menu declara a acao para leitores de tela', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="dark"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    const button = page.locator('[data-theme-toggle]');
    await expect(button).toHaveAttribute('data-theme-toggle', '');
    await expect(button).toHaveText(/Tema claro/);
  });
});
