const { execSync } = require('child_process');
// Открывает страницу и достаёт из формы данные, которые выдал сервер:
// nonce, временную метку ts и адрес API.
async function getFormTokens(page) {
  await page.goto('/electricity/');
  const form = page.locator('.cc-form');
  const nonce = await form.getAttribute('data-nonce');
  const url = await form.getAttribute('data-url');
  const ts = Number(await form.locator('input[name="ts"]').getAttribute('value'));
  return { nonce, ts, url };
}

// Корректное тело запроса. ts сдвинут на 10 секунд назад, чтобы пройти time-trap.
function payload(ts, overrides = {}) {
  return {
    first_name: 'Ivan',
    last_name: 'Petrov',
    subject: 'API test',
    message: '<p>Hello</p>',
    email: 'ivan@example.com',
    website: '',
    ts: ts - 10,
    ...overrides,
  };
}

// Возвращает количество записей в логе для указанного e-mail.
function getLogCount(email) {
  const sql = `SELECT COUNT(*) FROM wp_cc_logs WHERE email = '${email}'`;

  const output = execSync(
    `npx wp-env run cli wp db query "${sql}" --skip-column-names`,
    { encoding: 'utf8' }
  );

  const count = output
    .trim()
    .split(/\r?\n/)
    .find((line) => /^\d+$/.test(line.trim()));

  if (count === undefined) {
    throw new Error(`Не удалось получить количество записей: ${output}`);
  }

  return Number(count);
}

module.exports = { getFormTokens, payload, getLogCount };