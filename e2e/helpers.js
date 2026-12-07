const { execSync } = require('child_process');
async function getFormTokens(page) {
  await page.goto('/electricity/');
  const form = page.locator('.cc-form');
  const nonce = await form.getAttribute('data-nonce');
  const url = await form.getAttribute('data-url');
  const ts = Number(await form.locator('input[name="ts"]').getAttribute('value'));
  return { nonce, ts, url };
}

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
