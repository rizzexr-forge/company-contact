const { test, expect } = require('@playwright/test');
const { getFormTokens, payload, getLogCount } = require('./helpers');

// Отправляет запрос в API. Если headers не заданы, подставляется верный nonce.
async function post(request, url, nonce, data, headers) {
  return request.post(url, {
    headers: headers ?? { 'X-WP-Nonce': nonce },
    data,
  });
}

// F-02b
for (const [field, value] of [
  ['first_name', ''],
  ['message', '<p><br></p>'],
]) {
  test(`F-02b: пустое поле ${field} отклоняется сервером`, async ({ page, request }) => {
    const { nonce, ts, url } = await getFormTokens(page);

    const response = await post(request, url, nonce, payload(ts, { [field]: value }));
    const body = await response.json();

    expect(response.status()).toBe(400);
    expect(body.code).toBe('cc_missing_field');
    expect(body.message).toBe('Please fill in all fields');
  });
}

// F-03b
test('F-03b: e-mail без точки в домене отклоняется сервером', async ({ page, request }) => {
  const { nonce, ts, url } = await getFormTokens(page);

  const response = await post(request, url, nonce, payload(ts, { email: 'ivan@test' }));
  const body = await response.json();

  expect(response.status()).toBe(400);
  expect(body.code).toBe('cc_bad_email');
  expect(body.message).toBe('Invalid email');
});

// F-04: ts из будущего и ts без значения. Проверка «сразу после загрузки»
for (const [name, overrides] of [
  ['ts из будущего', (ts) => ({ ts: ts + 3600 })],
  ['ts не передан', () => ({ ts: undefined })],
]) {
  test(`F-04: time-trap (${name})`, async ({ page, request }) => {
    const { nonce, ts, url } = await getFormTokens(page);

    const response = await post(request, url, nonce, payload(ts, overrides(ts)));
    const body = await response.json();

    expect(response.status()).toBe(400);
    expect(body.code).toBe('cc_too_fast');
    expect(body.message).toBe('Form submitted too fast');
  });
}

// F-06
test('F-06: honeypot отклоняется', async ({ page, request }) => {
  const { nonce, ts, url } = await getFormTokens(page);

  const response = await post(request, url, nonce, payload(ts, { website: 'https://spam-bot.com' }));
  const body = await response.json();

  expect(response.status()).toBe(400);
  expect(body.code).toBe('cc_spam');
  expect(body.message).toBe('Spam detected');
});

// F-07:
for (const [name, headers, code] of [
  ['без заголовка', {}, 'cc_bad_nonce'],
  ['с неверным nonce', { 'X-WP-Nonce': 'abc123' }, 'rest_cookie_invalid_nonce'],
]) {
  test(`F-07: nonce ${name}`, async ({ page, request }) => {
    const { nonce, ts, url } = await getFormTokens(page);

    const response = await post(request, url, nonce, payload(ts), headers);
    const body = await response.json();

    expect(response.status()).toBe(403);
    expect(body.code).toBe(code);
  });
}


 // F-11: успешный запрос создаёт запись в логе
test('F-11: успешная отправка создаёт запись в cc_logs', async ({ page, request }) => {
  const { nonce, ts, url } = await getFormTokens(page);
  const email = `pw-f11-${Date.now()}@example.com`;

  const response = await post(
    request,
    url,
    nonce,
    payload(ts, { email })
  );

  expect(response.status()).toBe(200);
  expect(await getLogCount(email)).toBe(1);
});

// F-12: отклонённый запрос не создаёт запись в логе
test('F-12: отклонённый запрос не записывается в cc_logs', async ({ page, request }) => {
  const { nonce, ts, url } = await getFormTokens(page);
  const email = `pw-f12-${Date.now()}@example.com`;

  const response = await post(
    request,
    url,
    nonce,
    payload(ts, {
      email,
      first_name: '',
    })
  );

  const body = await response.json();

  expect(response.status()).toBe(400);
  expect(body.code).toBe('cc_missing_field');
  expect(await getLogCount(email)).toBe(0);
});
