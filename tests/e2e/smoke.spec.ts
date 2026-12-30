import { test, expect } from '@playwright/test';
test('guest sees login', async ({ page }) => {
  await page.goto('/login');
  await expect(page.getByRole('button', { name: /ورود/ })).toBeVisible();
});
