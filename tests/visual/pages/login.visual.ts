import { test, expect } from '../fixtures/visual.fixture';

test.describe('Login Page Visual Tests', () => {
  test.beforeEach(async ({ visualPage }) => {
    await visualPage.goto('/login');
    await visualPage.waitForLoadState('networkidle');
  });

  test('should render login page at 1440', async ({ visualPage }) => {
    await expect(visualPage).toHaveScreenshot('login-1440.png', {
      fullPage: true,
    });
  });

  test('theme toggle should work on login page', async ({ visualPage }) => {
    const toggle = visualPage.locator('[data-theme-toggle]');
    await expect(toggle).toBeVisible();

    const html = visualPage.locator('html');
    await expect(html).toHaveAttribute('data-theme', 'dark');

    await toggle.click();
    await expect(html).toHaveAttribute('data-theme', 'light');

    await toggle.click();
    await expect(html).toHaveAttribute('data-theme', 'dark');
  });

  test('login form should be visible', async ({ visualPage }) => {
    await expect(visualPage.locator('input[name="email"]')).toBeVisible();
    await expect(visualPage.locator('input[name="password"]')).toBeVisible();
    await expect(visualPage.locator('button[type="submit"], input[type="submit"]').first()).toBeVisible();
  });

  test('should render login page at 390 mobile', async ({ visualPage }) => {
    await visualPage.setViewportSize({ width: 390, height: 844 });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');
    await expect(visualPage).toHaveScreenshot('login-390.png', {
      fullPage: true,
    });
  });
});
