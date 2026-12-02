// Every page answers 200 (or the expected error status), renders without
// console errors, failed requests or broken images, and has no horizontal
// overflow (the mobile project runs this file at 360 px).
import { test, expect } from '@playwright/test';
import { ADMIN, MEMBER, login, watch, brokenImages } from './helpers.js';

const guestPages = [
  ['', 200], ['store', 200], ['store?page=2', 200], ['store?search=outlast&by=name', 200],
  ['store?by=genre&search=Adventure', 200], ['store?search=zzzz&by=name', 200],
  ['login', 200], ['register', 200], ['no-such-page', 404],
];
const memberPages = [
  ['home', 200], ['store', 200], ['detail/1', 200], ['cart', 200], ['myGame', 200], ['profile', 200],
  ['managegame', 403], ['detail/99999', 404],
];
const adminPages = [
  ['home', 200], ['managegame', 200], ['newgame', 200], ['updategameview/1', 200],
  ['managegenre', 200], ['newgenre', 200], ['updategenreview/1', 200],
  ['manageuser', 200], ['newuser', 200], ['editUser/2', 200],
  ['transaction', 200], ['transaction/detail/1', 200], ['profile', 200], ['cart', 200], ['myGame', 200],
];

async function check(page, path, status) {
  const problems = watch(page);
  const res = await page.goto(path);
  expect(res.status(), `status of /${path}`).toBe(status);
  await expect(page.locator('h1').first()).toBeVisible();
  expect(await brokenImages(page), `broken images on /${path}`).toEqual([]);
  const overflow = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
  expect(overflow, `horizontal overflow on /${path}`).toBeLessThanOrEqual(0);
  // An error page logs its own status as a console error; that one is expected.
  const own = `status of ${status} `;
  expect(problems.filter((m) => status < 400 || !m.includes(own)), `problems on /${path}`).toEqual([]);
}

test.describe('guest pages', () => {
  for (const [path, status] of guestPages) {
    test(`/${path}`, async ({ page }) => { await check(page, path, status); });
  }
});

test.describe('member pages', () => {
  test.beforeEach(async ({ page }) => { await login(page, MEMBER); });
  for (const [path, status] of memberPages) {
    test(`/${path}`, async ({ page }) => { await check(page, path, status); });
  }
});

test.describe('admin pages', () => {
  test.beforeEach(async ({ page }) => { await login(page, ADMIN); });
  for (const [path, status] of adminPages) {
    test(`/${path}`, async ({ page }) => { await check(page, path, status); });
  }
});

test('mobile menu opens and shows the main links', async ({ page }, info) => {
  test.skip(info.project.name !== 'mobile', 'mobile only');
  await page.goto('');
  const toggle = page.getByRole('button', { name: 'Menu' });
  const nav = page.locator('#site-nav');
  await expect(nav).toBeHidden();
  await toggle.click();
  await expect(toggle).toHaveAttribute('aria-expanded', 'true');
  await expect(nav.getByRole('link', { name: 'Store', exact: true })).toBeVisible();
  await expect(nav.getByRole('link', { name: 'Log in' })).toBeVisible();
});
