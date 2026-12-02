import { test, expect } from '../fixtures/visual.fixture';

test.describe('Logo Visual Tests - Theme Alternation', () => {
  test.beforeEach(async ({ visualPage }) => {
    await visualPage.goto('/');
    await visualPage.waitForLoadState('networkidle');
  });

  test('logo should be visible in dark theme', async ({ visualPage }) => {
    const html = visualPage.locator('html');
    await expect(html).toHaveAttribute('data-theme', 'dark');

    const logo = visualPage.locator('.logo-svg');
    await expect(logo).toBeVisible();
  });

  test('logo should be visible in light theme', async ({ visualPage }) => {
    await visualPage.locator('[data-theme-toggle]').click();
    const html = visualPage.locator('html');
    await expect(html).toHaveAttribute('data-theme', 'light');

    const logo = visualPage.locator('.logo-svg');
    await expect(logo).toBeVisible();
  });

  test('logo should alternate between themes', async ({ visualPage }) => {
    // Start in dark
    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'dark');

    // Switch to light
    await visualPage.locator('[data-theme-toggle]').click();
    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'light');

    // Switch back to dark
    await visualPage.locator('[data-theme-toggle]').click();
    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'dark');
  });
});
