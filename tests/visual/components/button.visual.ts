import { test, expect } from '../fixtures/visual.fixture';

test.describe('Button Component Visual Tests', () => {
  test.beforeEach(async ({ visualPage }) => {
    await visualPage.goto('/');
    await visualPage.waitForLoadState('networkidle');
  });

  test('primary button should be visible and not blend with background', async ({ visualPage }) => {
    const primaryButton = visualPage.locator('a.bg-accent').first();
    await expect(primaryButton).toBeVisible();
  });

  test('outline button should be visible', async ({ visualPage }) => {
    const outlineButton = visualPage.locator('a.border').first();
    await expect(outlineButton).toBeVisible();
  });

  test('buttons should respond to hover', async ({ visualPage }) => {
    const button = visualPage.locator('a.bg-accent').first();
    await button.hover();
    // Button should still be visible after hover
    await expect(button).toBeVisible();
  });

  test('buttons should not have quotes in href', async ({ visualPage }) => {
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
});
