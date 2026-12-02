// Smoke test through a prefix-stripping proxy, as the app is served in
// production (https://madlabs.tech/demo/orizin-gamestores/). PREFIX_URL must
// point at the proxy and the container must have APP_URL/BASE_PATH set to it.
import { test, expect } from '@playwright/test';
import { MEMBER, ADMIN, watch, brokenImages } from './helpers.js';

const prefix = new URL(process.env.PREFIX_URL || 'http://x/').pathname.replace(/\/$/, '');

test('every link, asset, redirect and cookie keeps the prefix', async ({ page }) => {
  const problems = watch(page);
  const outside = [];
  page.on('request', (r) => {
    const u = new URL(r.url());
    if (u.hostname === '127.0.0.1' && !u.pathname.startsWith(prefix)) outside.push(r.url());
  });

  await page.goto('');
  await expect(page.locator('h1')).toBeVisible();
  expect(await brokenImages(page)).toEqual([]);
  const hrefs = await page.$$eval('a[href^="http"]', (as) => as.map((a) => a.href));
  for (const h of hrefs) expect(new URL(h).pathname.startsWith(prefix), h).toBe(true);

  // Redirect to login keeps the prefix.
  await page.goto('cart');
  await expect(page).toHaveURL(new RegExp(`${prefix}/login$`));

  await page.fill('#email', MEMBER.email);
  await page.fill('#password', MEMBER.password);
  await page.getByRole('button', { name: 'Log in', exact: true }).click();
  await expect(page).toHaveURL(new RegExp(`${prefix}/cart$`));
  const cookies = await page.context().cookies();
  expect(cookies.find((c) => c.name.endsWith('session')).path).toBe(prefix);

  await page.goto('store?page=2');
  const pageLinks = await page.$$eval('.pagination a', (as) => as.map((a) => a.href));
  for (const h of pageLinks) expect(h).toContain(`${prefix}/store`);

  await page.goto('detail/1');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await expect(page.locator('.badge-count')).toBeVisible();
  await page.goto('logout');
  await expect(page).toHaveURL(new RegExp(`${prefix}/?$`));

  await page.goto('login');
  await page.fill('#email', ADMIN.email);
  await page.fill('#password', ADMIN.password);
  await page.getByRole('button', { name: 'Log in', exact: true }).click();
  await page.goto('managegame');
  await expect(page.getByRole('heading', { name: 'Games' })).toBeVisible();
  expect(await brokenImages(page)).toEqual([]);

  expect(outside, 'requests outside the prefix').toEqual([]);
  expect(problems).toEqual([]);
});
