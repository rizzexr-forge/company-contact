const { test, expect } = require('@playwright/test');
const { execSync } = require('child_process');
const { getFormTokens, payload } = require('./helpers');

function resetLimit() {
  execSync('npx wp-env run cli wp transient delete --all', { stdio: 'ignore' });
}

// F-05
test.describe('F-05: rate-limit', () => {
  test.beforeAll(resetLimit);
  test.afterAll(resetLimit);

  test('шестой запрос подряд получает 429', async ({ page, request }) => {
    const { nonce, ts, url } = await getFormTokens(page);
    const send = () =>
      request.post(url, { headers: { 'X-WP-Nonce': nonce }, data: payload(ts) });

    for (let i = 1; i <= 5; i++) {
      const response = await send();
      expect(response.status(), `запрос ${i}`).toBe(200);
    }

    const sixth = await send();
    const body = await sixth.json();

    expect(sixth.status()).toBe(429);
    expect(body.code).toBe('cc_rate_limit');
    expect(body.message).toBe('Too many requests');
  });
});