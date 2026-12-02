import { test, expect } from '../fixtures/visual.fixture';

test.describe('Theme Visual Tests - Light and Dark', () => {
  test('should render landing page in light theme', async ({ visualPage }) => {
    await visualPage.goto('/', {
      extraHTTPHeaders: {},
    });
    await visualPage.addInitScript(() => {
      localStorage.setItem('theme', 'light');
      document.documentElement.setAttribute('data-theme', 'light');
    });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');

    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'light');
    await expect(visualPage).toHaveScreenshot('landing-light-theme.png', {
      fullPage: true,
    });
  });

  test('should render landing page in dark theme', async ({ visualPage }) => {
    await visualPage.goto('/', {
      extraHTTPHeaders: {},
    });
    await visualPage.addInitScript(() => {
      localStorage.setItem('theme', 'dark');
      document.documentElement.setAttribute('data-theme', 'dark');
    });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');

    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'dark');
    await expect(visualPage).toHaveScreenshot('landing-dark-theme.png', {
      fullPage: true,
    });
  });

  test('should render login page in light theme', async ({ visualPage }) => {
    await visualPage.goto('/login', {
      extraHTTPHeaders: {},
    });
    await visualPage.addInitScript(() => {
      localStorage.setItem('theme', 'light');
      document.documentElement.setAttribute('data-theme', 'light');
    });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');

    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'light');
    await expect(visualPage).toHaveScreenshot('login-light-theme.png', {
      fullPage: true,
    });
  });

  test('should render login page in dark theme', async ({ visualPage }) => {
    await visualPage.goto('/login', {
      extraHTTPHeaders: {},
    });
    await visualPage.addInitScript(() => {
      localStorage.setItem('theme', 'dark');
      document.documentElement.setAttribute('data-theme', 'dark');
    });
    await visualPage.reload();
    await visualPage.waitForLoadState('networkidle');

    await expect(visualPage.locator('html')).toHaveAttribute('data-theme', 'dark');
    await expect(visualPage).toHaveScreenshot('login-dark-theme.png', {
      fullPage: true,
    });
  });
});
