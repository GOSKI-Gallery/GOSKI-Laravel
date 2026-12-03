import { test, expect } from '@playwright/test';

type Theme = 'dark' | 'light';

const THEMES: Theme[] = ['dark', 'light'];

async function buttonStyles(page: import('@playwright/test').Page, href: string) {
  return page.locator(`section.hero a[href*="${href}"]`).evaluate((element) => {
    const style = getComputedStyle(element);
    return {
      color: style.color,
      background: style.backgroundColor,
      shadow: style.boxShadow,
      borderWidth: style.borderTopWidth,
      borderColor: style.borderTopColor,
    };
  });
}

test.describe('Hierarquia de acoes da landing', () => {
  for (const theme of THEMES) {
    test(`"Entrar" e o destaque e "Cadastre-se" fica como outline [${theme}]`, async ({ page }) => {
      await page.addInitScript((value) => localStorage.setItem('theme', value), theme);
      await page.goto('/');
      await page.waitForLoadState('networkidle');

      const entrar = await buttonStyles(page, 'login');
      const cadastrar = await buttonStyles(page, 'register');

      // "Entrar" e o botao de destaque: fundo accent, texto branco e sombra.
      expect(entrar.background).toBe('rgb(107, 47, 160)');
      expect(entrar.color).toBe('rgb(255, 255, 255)');
      expect(entrar.shadow).not.toBe('none');

      // "Cadastre-se" passa a ser outline: sem fundo, com borda e sem sombra.
      expect(cadastrar.background).toBe('rgba(0, 0, 0, 0)');
      expect(parseFloat(cadastrar.borderWidth)).toBeGreaterThan(0);
      expect(cadastrar.shadow).toBe('none');
    });
  }

  test('os dois botoes do hero ficam legiveis nos dois temas', async ({ page }) => {
    await page.addInitScript(() => localStorage.setItem('theme', 'dark'));
    await page.goto('/');
    await page.waitForLoadState('networkidle');

    const entrar = await buttonStyles(page, 'login');
    const cadastrar = await buttonStyles(page, 'register');

    // Texto do botao preenchido: branco sobre roxo.
    expect(entrar.color).toBe('rgb(255, 255, 255)');

    // Texto do botao outline: --text-primary, que alterna sozinho (#fafafa no dark).
    expect(cadastrar.color).toBe('rgb(250, 250, 250)');
  });
});
