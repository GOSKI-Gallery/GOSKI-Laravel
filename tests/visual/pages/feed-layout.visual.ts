import { test, expect } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../..');

const feedView = fs.readFileSync(path.join(repoRoot, 'resources/views/feed.blade.php'), 'utf8');
const publicLayout = fs.readFileSync(path.join(repoRoot, 'resources/views/layouts/public.blade.php'), 'utf8');

const manifest = JSON.parse(
  fs.readFileSync(path.join(repoRoot, 'public/build/manifest.json'), 'utf8')
) as Record<string, { file: string }>;

const cssPath = path.join(repoRoot, 'public/build', manifest['resources/css/app.css'].file);

/**
 * Extrai as classes reais da view para que o teste nao possa divergir do
 * markup: se o grid mudar no Blade, o teste usa a nova estrutura.
 */
function extractClasses(source: string, selector: string, fallback: string): string {
  const pattern = new RegExp(`<${selector}[^>]*class="([^"]*)"`);
  const match = source.match(pattern);
  return match ? match[1] : fallback;
}

function extractGridClasses(source: string): string {
  const match = source.match(/<div class="([^"]*\bgrid-cols-1\b[^"]*)"/);
  if (!match) throw new Error('Nao foi encontrado o container do grid em feed.blade.php');
  return match[1];
}

const layoutWrapper = extractClasses(
  publicLayout,
  'div class="mx-auto flex w-full max-w-7xl',
  'mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 py-4'
);

const feedWrapper = extractClasses(feedView, 'div class="w-full px-4', 'w-full px-4');
const gridClasses = extractGridClasses(feedView);
const mainClasses = extractClasses(feedView, 'main', '');
const asideClasses = Array.from(feedView.matchAll(/<aside class="([^"]*)"/g)).map((m) => m[1]);

if (asideClasses.length !== 2) {
  throw new Error(`Esperadas 2 <aside> no feed, encontradas ${asideClasses.length}`);
}

const markup = `
  <div class="${layoutWrapper}">
    <div class="${feedWrapper}">
      <div class="${gridClasses}">
        <main class="${mainClasses}" data-role="posts"><div style="height:600px;background:#333">posts</div></main>
        <aside class="${asideClasses[0]}" data-role="suggestions"><div style="height:220px;background:#555">sugestoes</div></aside>
        <aside class="${asideClasses[1]}" data-role="resume"><div style="height:220px;background:#777">resume</div></aside>
      </div>
    </div>
  </div>
`;

type Box = { x: number; y: number; width: number; height: number };

async function renderFeed(page: import('@playwright/test').Page): Promise<void> {
  await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="dark"><body>${markup}</body></html>`);
  await page.addStyleTag({ path: cssPath });
  await page.waitForTimeout(50);
}

async function boxes(page: import('@playwright/test').Page): Promise<Record<string, Box>> {
  return page.evaluate(() => {
    const result: Record<string, { x: number; y: number; width: number; height: number }> = {};
    for (const role of ['posts', 'suggestions', 'resume']) {
      const element = document.querySelector(`[data-role="${role}"]`);
      if (!element) continue;
      const rect = element.getBoundingClientRect();
      result[role] = { x: rect.x, y: rect.y, width: rect.width, height: rect.height };
    }
    return result;
  });
}

test.describe('Layout do feed', () => {
  test('desktop 1440px apresenta 3 colunas na mesma linha', async ({ page }) => {
    await page.setViewportSize({ width: 1440, height: 900 });
    await renderFeed(page);

    const { posts, suggestions, resume } = await boxes(page);

    expect(suggestions.y).toBeCloseTo(posts.y, 0);
    expect(resume.y).toBeCloseTo(posts.y, 0);

    expect(suggestions.x).toBeLessThan(posts.x);
    expect(posts.x).toBeLessThan(resume.x);
  });

  test('desktop 1024px apresenta 3 colunas na mesma linha', async ({ page }) => {
    await page.setViewportSize({ width: 1024, height: 900 });
    await renderFeed(page);

    const { posts, suggestions, resume } = await boxes(page);

    expect(suggestions.y).toBeCloseTo(posts.y, 0);
    expect(resume.y).toBeCloseTo(posts.y, 0);

    expect(suggestions.x).toBeLessThan(posts.x);
    expect(posts.x).toBeLessThan(resume.x);
  });

  test('tablet 768px apresenta 2 colunas com a sidebar empilhada', async ({ page }) => {
    await page.setViewportSize({ width: 768, height: 1024 });
    await renderFeed(page);

    const { posts, suggestions, resume } = await boxes(page);

    // Posts ocupa a coluna da esquerda.
    expect(posts.x).toBeLessThan(suggestions.x);

    // Sugestoes e resume ficam na coluna da direita, um abaixo do outro.
    expect(resume.x).toBeCloseTo(suggestions.x, 0);
    expect(resume.y).toBeGreaterThan(suggestions.y);
  });

  test('mobile 390px empilha em uma unica coluna', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await renderFeed(page);

    const { posts, suggestions, resume } = await boxes(page);

    expect(suggestions.x).toBeCloseTo(posts.x, 0);
    expect(resume.x).toBeCloseTo(posts.x, 0);

    expect(posts.y).toBeLessThan(suggestions.y);
    expect(suggestions.y).toBeLessThan(resume.y);
  });
});
