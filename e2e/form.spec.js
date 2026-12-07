const { execSync } = require('child_process');
const { test, expect } = require('@playwright/test');

const API_URL = /company(\/|%2F)v1(\/|%2F)contact/;

// Заполняет форму. Любое поле можно переопределить через data.
async function fillForm(page, data = {}) {
  const form = page.locator('.cc-form');
  const values = {
    first_name: 'Ivan',
    last_name: 'Petrov',
    subject: 'Test subject',
    email: 'ivan@example.com',
    ...data,
  };
  for (const [name, value] of Object.entries(values)) {
    await form.locator(`input[name="${name}"]`).fill(value);
  }
  await form.locator('.cc-message').click();
  await page.keyboard.type('Hello from Playwright');
  return form;
}

// F-08
for (const path of ['/electricity/', '/renewable/']) {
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

// F-01
test('F-01: успешная отправка', async ({ page }) => {
  await page.goto('/electricity/');
  const form = await fillForm(page);

  // Time-trap: форма принимается только через 3 секунды после загрузки страницы.
  await page.waitForTimeout(3500);

  const [response] = await Promise.all([
    page.waitForResponse((r) => API_URL.test(r.url())),
    form.locator('button[type="submit"]').click(),
  ]);

  expect(response.status()).toBe(200);
  // Локально нет почтового сервера, поэтому допустимы оба текста.
  await expect(form.locator('p').last()).toHaveText(/Sent!|Mail was not sent/);
});

// F-02a
test('F-02a: пустое обязательное поле останавливает браузер', async ({ page }) => {
  let requestSent = false;
  page.on('request', (r) => {
    if (r.method() === 'POST' && API_URL.test(r.url())) requestSent = true;
  });

  await page.goto('/electricity/');
  const form = await fillForm(page, { first_name: '' });
  await form.locator('button[type="submit"]').click();
  await page.waitForTimeout(500);

  const missing = await form
    .locator('input[name="first_name"]')
    .evaluate((el) => el.validity.valueMissing);
  expect(missing).toBe(true);
  expect(requestSent).toBe(false);
});

// F-03a
test('F-03a: явно неверный e-mail останавливает браузер', async ({ page }) => {
  let requestSent = false;
  page.on('request', (r) => {
    if (r.method() === 'POST' && API_URL.test(r.url())) requestSent = true;
  });

  await page.goto('/electricity/');
  const form = await fillForm(page, { email: 'qwertyasdfg' });
  await form.locator('button[type="submit"]').click();
  await page.waitForTimeout(500);

  const mismatch = await form
    .locator('input[name="email"]')
    .evaluate((el) => el.validity.typeMismatch);
  expect(mismatch).toBe(true);
  expect(requestSent).toBe(false);
});

// F-09
test('F-09: форматирование сообщения доходит до сервера', async ({ page }) => {
  execSync(
  'npx wp-env run cli wp transient delete --all',
  { stdio: 'ignore' }
  );
  await page.goto('/electricity/');
  const form = await fillForm(page);

  // Выделяем весь текст в редакторе и делаем жирным.
  await form.locator('.cc-message').click();
  await page.keyboard.press('Control+A');
  await form.locator('[data-cmd="bold"]').click();

  await page.waitForTimeout(3500);

  const [request] = await Promise.all([
    page.waitForRequest((r) => r.method() === 'POST' && API_URL.test(r.url())),
    form.locator('button[type="submit"]').click(),
  ]);

  expect(request.postDataJSON().message).toContain('<b>');
  const response = await request.response();
  expect(response.status()).toBe(200);
});


// F-10: отображение серверной ошибки под формой
test('F-10: серверная ошибка отображается под формой', async ({ page }) => {
  // Подменяем ответ REST API на ошибку 400.
  await page.route(API_URL, async (route) => {
    await route.fulfill({
      status: 400,
      contentType: 'application/json',
      body: JSON.stringify({
        code: 'cc_missing_field',
        message: 'Please fill in all fields',
      }),
    });
  });

  await page.goto('/electricity/');

  const form = await fillForm(page);

  await form.locator('button[type="submit"]').click();

  await expect(form.locator('p').last())
    .toHaveText('Please fill in all fields');
});
