import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { test, expect } from '@playwright/test';

const repoRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../..');

const manifest = JSON.parse(
  fs.readFileSync(path.join(repoRoot, 'public/build/manifest.json'), 'utf8')
) as Record<string, { file: string }>;

const cssPath = path.join(repoRoot, 'public/build', manifest['resources/css/app.css'].file);

const metricCardSource = fs.readFileSync(
  path.join(repoRoot, 'resources/views/components/admin/metric-card.blade.php'),
  'utf8'
);

/** Extrai as classes reais do card do admin para o teste nao divergir do Blade. */
function extractCardClass(source: string): string {
  const match = source.match(/<div class="([^"]*bg-\[var\(--bg-card\)\][^"]*)"/);
  if (!match) {
    throw new Error('Nao foi encontrado o card do admin em metric-card.blade.php');
  }
  return match[1];
}

const cardClass = extractCardClass(metricCardSource);

const markup = `
  <div class="${cardClass}" data-role="admin-card">
    <p class="text-xs font-bold uppercase tracking-widest text-[var(--text-muted)]">Usuários</p>
    <p class="mt-3 text-3xl font-black text-[var(--text-primary)]">1.284</p>
  </div>
`;

type Rgb = { r: number; g: number; b: number };

/**
 * Converte uma cor computada (rgb/oklch/hex) em canais 0-255 via canvas.
 * O alpha é preservado para permitir a composição sobre o fundo.
 */
async function readColors(page: import('@playwright/test').Page): Promise<{
  border: Rgb;
  borderAlpha: number;
  card: Rgb;
  borderVar: string;
}> {
  return page.evaluate(() => {
    const canvas = document.createElement('canvas');
    canvas.width = 1;
    canvas.height = 1;
    const ctx = canvas.getContext('2d', { willReadFrequently: true })!;

    const parse = (value: string): { rgb: { r: number; g: number; b: number }; a: number } => {
      ctx.clearRect(0, 0, 1, 1);
      ctx.fillStyle = '#000000';
      ctx.fillStyle = value;
      ctx.fillRect(0, 0, 1, 1);
      const data = ctx.getImageData(0, 0, 1, 1).data;
      return { rgb: { r: data[0], g: data[1], b: data[2] }, a: data[3] / 255 };
    };

    const card = document.querySelector('[data-role="admin-card"]')!;
    const style = getComputedStyle(card);
    const root = getComputedStyle(document.documentElement);

    const cardParsed = parse(style.backgroundColor);
    const borderParsed = parse(style.borderTopColor);

    // A borda pode ser semitransparente: o que se ve e a composicao dela
    // sobre o fundo do proprio card.
    const alpha = borderParsed.a;
    const composite = {
      r: borderParsed.rgb.r * alpha + cardParsed.rgb.r * (1 - alpha),
      g: borderParsed.rgb.g * alpha + cardParsed.rgb.g * (1 - alpha),
      b: borderParsed.rgb.b * alpha + cardParsed.rgb.b * (1 - alpha),
    };

    return {
      border: composite,
      borderAlpha: alpha,
      card: cardParsed.rgb,
      borderVar: root.getPropertyValue('--border-card').trim(),
    };
  });
}

/** Distancia perceptual media entre a borda e o fundo do card (0-255). */
function distance(border: Rgb, card: Rgb): number {
  return (
    (Math.abs(border.r - card.r) + Math.abs(border.g - card.g) + Math.abs(border.b - card.b)) /
    3
  );
}

test.describe('Bordas dos cards do admin', () => {
  test('no tema escuro a borda e visivel', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="dark"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    const { border, card, borderVar } = await readColors(page);

    // A borda nao pode ser transparente nem igual ao fundo do card.
    expect(borderVar).not.toBe('');
    expect(distance(border, card)).toBeGreaterThan(10);

    // No escuro a borda precisa ser mais CLARA que o card (#18181b).
    expect(border.r).toBeGreaterThan(card.r);
  });

  test('no tema claro a borda e sutil, mas perceptivel', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="light"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    const { border, card, borderVar } = await readColors(page);

    expect(borderVar).not.toBe('');

    const delta = distance(border, card);

    // Perceptivel...
    expect(delta).toBeGreaterThan(5);
    // ...mas sutil: bem menos que a borda global de #e4e4e7 sobre branco (26).
    expect(delta).toBeLessThan(22);

    // No claro a borda precisa ser mais ESCURA que o card (#ffffff).
    expect(border.r).toBeLessThan(card.r);
  });

  test('a borda do card usa um token proprio, separado da borda global', async ({ page }) => {
    await page.setContent(`<!DOCTYPE html><html lang="pt-br" data-theme="dark"><body>${markup}</body></html>`);
    await page.addStyleTag({ path: cssPath });

    const values = await page.evaluate(() => {
      const root = getComputedStyle(document.documentElement);
      return {
        borderCard: root.getPropertyValue('--border-card').trim(),
        borderGlobal: root.getPropertyValue('--border-color').trim(),
      };
    });

    expect(values.borderCard).not.toBe('');
    expect(values.borderCard).not.toBe(values.borderGlobal);
  });
});
