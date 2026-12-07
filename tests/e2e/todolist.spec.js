const { test, expect } = require('@playwright/test');

test('deve acessar a aplicação ToDoList', async ({ page }) => {
  const response = await page.goto('/');

  expect(response.ok()).toBeTruthy();

  await expect(page.locator('body')).toBeVisible();
});