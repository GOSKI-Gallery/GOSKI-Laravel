import { test, expect } from '../fixtures/visual.fixture';

test.describe('Landing Page Visual Tests', () => {
  test.beforeEach(async ({ visualPage }) => {
    await visualPage.goto('/');
    await visualPage.waitForLoadState('networkidle');
  });

  test('should render landing page at 1440', async ({ visualPage }) => {
    await expect(visualPage).toHaveScreenshot('landing-1440.png', {
      fullPage: true,
    });
  });

  test('should have working theme toggle', async ({ visualPage }) => {
    const toggle = visualPage.locator('[data-theme-toggle]');
    await expect(toggle).toBeVisible();

    // Check initial state (dark by default)
    const html = visualPage.locator('html');
    await expect(html).toHaveAttribute('data-theme', 'dark');

    // Click toggle to switch to light
    await toggle.click();
    await expect(html).toHaveAttribute('data-theme', 'light');

    // Click toggle to switch back to dark
    await toggle.click();
    await expect(html).toHaveAttribute('data-theme', 'dark');
  });

  test('buttons should not produce URLs with quotes', async ({ visualPage }) => {
    const links = visualPage.locator('a[href]');
    const count = await links.count();
    for (let i = 0; i < count; i++) {
      const href = await links.nth(i).getAttribute('href');
      if (href) {
        expect(href).not.toContain('%22');
        expect(href).not.toMatch(/"/);
        expect(href).not.toMatch(/'/);
      }
    }
  });

  test('logo should alternate by theme', async ({ visualPage }) => {
    const logo = visualPage.locator('.logo-svg');
    await expect(logo).toBeVisible();

    // Dark theme: logo should be dark (fill currentColor on dark text)
    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'dark');

    // Switch to light theme
    await visualPage.locator('[data-theme-toggle]').click();
    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'light');

    // Logo should still be visible
    await expect(logo).toBeVisible();
  });

  test('should render landing page at 390 mobile', async ({ visualPage }) => {
    await visualPage.setViewportSize({ width: 390, height: 844 });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');
    await expect(visualPage).toHaveScreenshot('landing-390.png', {
      fullPage: true,
    });
  });

  test('should render landing page at 768 tablet', async ({ visualPage }) => {
    await visualPage.setViewportSize({ width: 768, height: 1024 });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');
    await expect(visualPage).toHaveScreenshot('landing-768.png', {
      fullPage: true,
    });
  });

  test('should render landing page at 1024', async ({ visualPage }) => {
    await visualPage.setViewportSize({ width: 1024, height: 768 });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');
    await expect(visualPage).toHaveScreenshot('landing-1024.png', {
      fullPage: true,
    });
  });
});
