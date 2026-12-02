import { test, expect } from '@playwright/test';

type ContrastViolation = {
  tag: string;
  text: string;
  color: string;
  background: string;
  ratio: number;
  required: number;
};

const PAGES = [
  { path: '/', name: 'landing' },
  { path: '/login', name: 'login' },
  { path: '/register', name: 'register' },
];

const THEMES = ['dark', 'light'] as const;

type Theme = (typeof THEMES)[number];

/**
 * Percorre todos os nós com texto visível e calcula o contraste real do texto
 * contra o fundo efetivo (composto na hierarquia de ancestrais).
 *
 * A conversão de cor passa por um canvas 2D porque o Tailwind v4 resolve a
 * paleta zinc para `oklch(...)`, que `getComputedStyle` devolve sem RGB.
 */
async function auditContrast(page: import('@playwright/test').Page): Promise<ContrastViolation[]> {
  return page.evaluate(() => {
    const canvas = document.createElement('canvas');
    canvas.width = 1;
    canvas.height = 1;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    if (!ctx) return [];

    const parseColor = (value: string): [number, number, number, number] => {
      ctx.clearRect(0, 0, 1, 1);
      ctx.fillStyle = '#000000';
      ctx.fillStyle = value;
      ctx.fillRect(0, 0, 1, 1);
      const data = ctx.getImageData(0, 0, 1, 1).data;
      return [data[0], data[1], data[2], data[3] / 255];
    };

    const luminance = ([r, g, b]: number[]): number => {
      const channel = (v: number) => {
        const s = v / 255;
        return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
      };
      return 0.2126 * channel(r) + 0.7152 * channel(g) + 0.0722 * channel(b);
    };

    const contrastRatio = (fg: number[], bg: number[]): number => {
      const l1 = luminance(fg);
      const l2 = luminance(bg);
      const lighter = Math.max(l1, l2);
      const darker = Math.min(l1, l2);
      return (lighter + 0.05) / (darker + 0.05);
    };

    /** Fundo efetivo: compõe as camadas semitransparentes até uma opaca. */
    const effectiveBackground = (element: Element): number[] => {
      const layers: number[][] = [];
      let node: Element | null = element;

      while (node) {
        const style = getComputedStyle(node);
        const parsed = parseColor(style.backgroundColor);
        if (parsed[3] > 0) {
          layers.push(parsed);
          if (parsed[3] >= 0.99) break;
        }
        node = node.parentElement;
      }

      let result: number[] = [255, 255, 255];
      for (let i = layers.length - 1; i >= 0; i--) {
        const [r, g, b, a] = layers[i];
        result = [
          r * a + result[0] * (1 - a),
          g * a + result[1] * (1 - a),
          b * a + result[2] * (1 - a),
        ];
      }
      return result;
    };

    const describe = (element: Element): string => {
      const id = element.id ? `#${element.id}` : '';
      const cls = element.className && typeof element.className === 'string'
        ? `.${element.className.trim().split(/\s+/).slice(0, 3).join('.')}`
        : '';
      return `${element.tagName.toLowerCase()}${id}${cls}`;
    };

    const violations: {
      tag: string;
      text: string;
      color: string;
      background: string;
      ratio: number;
      required: number;
    }[] = [];

    const candidates = Array.from(document.querySelectorAll('body *'));

    for (const element of candidates) {
      const hasDirectText = Array.from(element.childNodes).some(
        (node) => node.nodeType === Node.TEXT_NODE && node.textContent?.trim()
      );
      if (!hasDirectText) continue;

      const style = getComputedStyle(element);
      if (style.display === 'none' || style.visibility === 'hidden') continue;
      if (Number.parseFloat(style.opacity) === 0) continue;

      const rect = element.getBoundingClientRect();
      if (rect.width === 0 || rect.height === 0) continue;

      const textColor = parseColor(style.color);
      if (textColor[3] === 0) continue; // texto transparente (gradiente com bg-clip-text)

      const background = effectiveBackground(element);
      const compositedText: number[] = [
        textColor[0] * textColor[3] + background[0] * (1 - textColor[3]),
        textColor[1] * textColor[3] + background[1] * (1 - textColor[3]),
        textColor[2] * textColor[3] + background[2] * (1 - textColor[3]),
      ];

      const fontSize = Number.parseFloat(style.fontSize);
      const fontWeight = Number.parseInt(style.fontWeight, 10) || 400;
      const isLargeText = fontSize >= 24 || (fontSize >= 18.66 && fontWeight >= 700);
      const required = isLargeText ? 3 : 4.5;

      const ratio = contrastRatio(compositedText, background);
      if (ratio < required) {
        violations.push({
          tag: describe(element),
          text: (element.textContent ?? '').trim().slice(0, 40),
          color: style.color,
          background: `rgb(${background.map((v) => Math.round(v)).join(', ')})`,
          ratio: Number(ratio.toFixed(2)),
          required,
        });
      }
    }

    return violations;
  });
}

test.describe('Contraste por tema', () => {
  for (const target of PAGES) {
    for (const theme of THEMES) {
      test(`${target.name} deve ter contraste AA no tema ${theme}`, async ({ page }) => {
        await page.addInitScript((value) => {
          localStorage.setItem('theme', value);
        }, theme);

        await page.goto(target.path);
        await page.waitForLoadState('networkidle');

        // O <html> sempre precisa de data-theme: sem ele as CSS vars ficam no
        // estado escuro enquanto as variantes `dark:` ficam desligadas.
        await expect(page.locator('html')).toHaveAttribute('data-theme', theme);

        const violations = await auditContrast(page);
        expect(
          violations,
          `Contraste insuficiente em ${target.path} (${theme}):\n${JSON.stringify(violations, null, 2)}`
        ).toEqual([]);
      });
    }
  }

  test('botao primario precisa de fundo e de texto legivel', async ({ page }) => {
    await page.addInitScript(() => localStorage.setItem('theme', 'dark'));
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    const primary = page.locator('section.hero a[href*="register"]');
    await expect(primary).toBeVisible();

    const styles = await primary.evaluate((element) => {
      const style = getComputedStyle(element);
      return { color: style.color, background: style.backgroundColor };
    });

    // bg-accent precisa gerar CSS no Tailwind v4 (namespace --color-accent).
    expect(styles.background).not.toBe('rgba(0, 0, 0, 0)');
    expect(styles.color).toBe('rgb(255, 255, 255)');
  });

  test('o icone do toggle indica a acao, nao o estado', async ({ page }) => {
    await page.addInitScript(() => localStorage.setItem('theme', 'dark'));
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    const sun = page.locator('[data-theme-toggle] .sun-icon');
    const moon = page.locator('[data-theme-toggle] .moon-icon');

    // No tema escuro o botao deve oferecer o tema claro: icone de sol.
    await expect(sun).toBeVisible();
    await expect(moon).toBeHidden();

    await page.locator('[data-theme-toggle]').first().click();

    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');
    // No tema claro o botao deve oferecer o tema escuro: icone de lua.
    await expect(sun).toBeHidden();
    await expect(moon).toBeVisible();
  });

  test('o tema e persistido e reaplicado no proximo carregamento', async ({ page }) => {
    await page.goto('/');
    await page.evaluate(() => localStorage.setItem('theme', 'light'));
    await page.reload();
    await page.waitForLoadState('networkidle');

    await expect(page.locator('html')).toHaveAttribute('data-theme', 'light');

    await page.locator('[data-theme-toggle]').first().click();
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');

    await page.reload();
    await page.waitForLoadState('networkidle');
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'dark');
  });
});
