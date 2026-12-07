const { test, expect } = require('@playwright/test');

const pages = ['/electricity/', '/renewable/'];

for (const path of pages) {
  test(`F-08: форма отображается на ${path}`, async ({ page }) => {
    const jsErrors = [];
    page.on('pageerror', (error) => jsErrors.push(error.message));

    await page.goto(path);

    const form = page.locator('.cc-form');
    await expect(form).toBeVisible();
    await expect(form.locator('input[name="first_name"]')).toBeVisible();
    await expect(form.locator('input[name="last_name"]')).toBeVisible();
    await expect(form.locator('input[name="subject"]')).toBeVisible();
    await expect(form.locator('input[name="email"]')).toBeVisible();
    await expect(form.locator('.cc-message')).toBeVisible();
    await expect(form.locator('[data-cmd="bold"]')).toBeVisible();
    await expect(form.locator('[data-cmd="italic"]')).toBeVisible();
    await expect(form.locator('button[type="submit"]')).toBeVisible();

    expect(jsErrors).toEqual([]);
  });
}