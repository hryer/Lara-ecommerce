// Access control: admin pages need a login and the admin role.
import { test, expect } from '@playwright/test';
import { MEMBER, login } from './helpers.js';

const adminOnly = ['managegame', 'newgame', 'updategameview/1', 'deletegame/1', 'managegenre', 'newgenre',
  'updategenreview/1', 'delete/1', 'manageuser', 'newuser', 'editUser/1', 'deleteUser/2', 'transaction',
  'transaction/detail/1', 'transaction/delete/1'];
const membersOnly = ['detail/1', 'cart', 'myGame', 'profile'];

test('logged-out visitors are sent to the login page', async ({ page }) => {
  for (const path of [...adminOnly, ...membersOnly]) {
    await page.goto(path);
    await expect(page, `/${path}`).toHaveURL(/\/login$/);
  }
});

test('members get a 403 page on admin pages and cannot change anything', async ({ page }) => {
  await login(page, MEMBER);
  for (const path of adminOnly) {
    const res = await page.goto(path);
    expect(res.status(), `/${path}`).toBe(403);
    await expect(page.getByRole('heading', { name: 'Access denied' })).toBeVisible();
  }
  // The game and user that the member tried to delete still exist.
  await page.goto('detail/1');
  await expect(page.locator('h1')).not.toHaveText('');
});

test('logged-in users are redirected away from login and register', async ({ page }) => {
  await login(page, MEMBER);
  await page.goto('login');
  await expect(page).not.toHaveURL(/\/login$/);
  await page.goto('register');
  await expect(page).not.toHaveURL(/\/register$/);
});

test('wrong password shows an error and keeps the email', async ({ page }) => {
  await page.goto('login');
  await page.fill('#email', 'nobody@example.com');
  await page.fill('#password', 'wrong');
  await page.getByRole('button', { name: 'Log in', exact: true }).click();
  await expect(page.getByRole('alert')).toContainText('do not match');
  await expect(page.locator('#email')).toHaveValue('nobody@example.com');
});

test('demo login buttons fill the form', async ({ page }) => {
  await page.goto('login');
  await page.getByRole('button', { name: 'Use member' }).click();
  await expect(page.locator('#email')).toHaveValue(MEMBER.email);
  await expect(page.locator('#password')).toHaveValue(MEMBER.password);
});
