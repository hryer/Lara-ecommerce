// Main flows per role, end to end. Each test only deletes what it created,
// so the suite can run repeatedly against the same database.
import { test, expect } from '@playwright/test';
import { ADMIN, MEMBER, AVATAR, COVER, login, logout, uid } from './helpers.js';

test.describe.configure({ mode: 'serial' });

test('guest browses, filters and searches the store', async ({ page }) => {
  await page.goto('');
  await expect(page.getByRole('heading', { name: 'Lowest price games' })).toBeVisible();
  await page.getByRole('link', { name: 'Browse the store' }).first().click();
  await expect(page.getByRole('heading', { name: 'Browse games' })).toBeVisible();
  await expect(page.locator('.game-card')).toHaveCount(6);

  // Pagination keeps working.
  await page.getByRole('link', { name: 'Page 2' }).click();
  await expect(page).toHaveURL(/page=2/);
  await expect(page.locator('.game-card').first()).toBeVisible();

  // Genre filter.
  await page.locator('.genre-list').getByRole('link', { name: /Horror/ }).click();
  await expect(page.locator('.results-bar')).toContainText('Genre: Horror');
  await expect(page.locator('.game-card')).toHaveCount(2);

  // Header search.
  await page.fill('#nav-search', 'outlast');
  await page.press('#nav-search', 'Enter');
  await expect(page.locator('.game-card')).toHaveCount(1);
  await expect(page.locator('.game-card h3')).toHaveText('Outlast II');

  // Empty state.
  await page.goto('store?search=zzzz-nothing&by=name');
  await expect(page.getByRole('heading', { name: 'No games found' })).toBeVisible();

  // Opening a game asks a guest to log in first.
  await page.goto('store');
  await page.locator('.game-card h3 a').first().click();
  await expect(page).toHaveURL(/\/login$/);
});

test('visitor registers, logs out and logs back in', async ({ page }) => {
  const email = `e2e-${uid()}@example.com`;
  await page.goto('register');

  // Server-side validation messages.
  await page.$eval('form[action$="/register"]', (f) => { f.noValidate = true; });
  await page.fill('#name', 'Bob');
  await page.fill('#email', email);
  await page.fill('#password', 'abc');
  await page.fill('#password-confirm', 'xyz');
  await page.fill('#dob', '2020-01-01');
  await page.getByRole('button', { name: 'Create account' }).click();
  await expect(page.locator('#name-error')).toBeVisible();
  await expect(page.locator('#password-error')).toBeVisible();
  await expect(page.locator('#dob-error')).toBeVisible();
  await expect(page.locator('#email')).toHaveValue(email);

  await page.fill('#name', 'Playwright Tester');
  await page.fill('#password', 'secret123');
  await page.fill('#password-confirm', 'secret123');
  await page.fill('#dob', '1995-06-15');
  await page.setInputFiles('#pp', AVATAR);
  await page.getByRole('button', { name: 'Create account' }).click();
  await expect(page.locator('.menu summary')).toContainText('Playwright');

  await logout(page);
  await login(page, { email, password: 'secret123' });
  await page.goto('profile');
  await expect(page.getByRole('heading', { name: 'Playwright Tester' })).toBeVisible();
  await expect(page.locator('.profile-hero')).toContainText('Member');
});

test('member adds to cart, removes, checks out and sees the library', async ({ page }) => {
  await login(page, MEMBER);
  await page.goto('cart');
  // Start from an empty cart.
  while (await page.getByRole('button', { name: /^Remove / }).count()) {
    await page.getByRole('button', { name: /^Remove / }).first().click();
  }
  await expect(page.getByRole('heading', { name: 'Your cart is empty' })).toBeVisible();

  await page.goto('detail/3');
  const name = (await page.locator('h1').textContent()).trim();
  await page.fill('#quantity', '2');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await expect(page.getByRole('status')).toContainText('added to your cart');
  await expect(page.locator('.badge-count')).toHaveText('2');

  // Invalid quantity is rejected by the server.
  await page.$eval('form[action$="/cart"]', (f) => { f.noValidate = true; });
  await page.fill('#quantity', '0');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await expect(page.locator('#quantity-error')).toBeVisible();

  await page.goto('detail/8');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await expect(page.locator('.badge-count')).toHaveText('3');

  await page.goto('cart');
  await expect(page.locator('.cart-line')).toHaveCount(2);
  await page.getByRole('button', { name: /^Remove Balloon Drift/ }).click();
  await expect(page.locator('.cart-line')).toHaveCount(1);
  await expect(page.locator('.summary')).toContainText('Total quantity');

  await page.getByRole('button', { name: 'Check out' }).click();
  await expect(page).toHaveURL(/\/myGame$/);
  await expect(page.getByRole('status')).toContainText('Thanks for your order');
  await expect(page.locator('.game-card h3', { hasText: name })).toBeVisible();
  await expect(page.locator('.badge-count')).toHaveCount(0);
});

test('member edits the profile with and without a new picture', async ({ page }) => {
  await login(page, MEMBER);
  await page.goto('profile');
  await page.$eval('form[action$="/editprofile"]', (f) => { f.noValidate = true; });
  await page.fill('#name', 'Ann');
  await page.getByRole('button', { name: 'Save profile' }).click();
  await expect(page.locator('#name-error')).toBeVisible();

  await page.fill('#name', 'Andre Member');
  await page.getByRole('button', { name: 'Save profile' }).click();
  await expect(page.getByRole('status')).toContainText('profile was saved');
  await expect(page.getByRole('heading', { name: 'Andre Member' })).toBeVisible();

  await page.setInputFiles('#pp', AVATAR);
  await page.fill('#name', 'Andre');
  await page.getByRole('button', { name: 'Save profile' }).click();
  await expect(page.getByRole('status')).toContainText('profile was saved');
  const src = await page.locator('.profile-hero img').getAttribute('src');
  expect(src).toContain('/storage/users/');
  const res = await page.request.get(src);
  expect(res.status()).toBe(200);
});

test('admin creates, edits and deletes a game with an uploaded cover', async ({ page }) => {
  const name = `E2E Game ${uid()}`;
  await login(page, ADMIN);
  await page.goto('managegame');
  await page.getByRole('link', { name: 'Add game' }).first().click();

  await page.$eval('form[action$="/insertgame"]', (f) => { f.noValidate = true; });
  await page.fill('#name', 'X');
  await page.fill('#price', '0');
  await page.getByRole('button', { name: 'Add game' }).click();
  await expect(page.locator('#name-error')).toBeVisible();
  await expect(page.locator('#price-error')).toBeVisible();
  await expect(page.locator('#picture-error')).toBeVisible();

  await page.fill('#name', name);
  await page.fill('#price', '123000');
  await page.fill('#rdate', '2024-05-01');
  await page.selectOption('#genre', { label: 'RPG' });
  await page.setInputFiles('#picture', COVER);
  await page.getByRole('button', { name: 'Add game' }).click();
  await expect(page).toHaveURL(/\/managegame$/);
  await expect(page.getByRole('status')).toContainText(`"${name}" was added`);
  const row = page.locator('tr', { hasText: name });
  await expect(row).toContainText('Rp 123.000');
  const cover = await row.locator('img').getAttribute('src');
  expect((await page.request.get(cover)).status()).toBe(200);

  // Visible in the store under its genre.
  await page.goto('store?by=genre&search=RPG');
  await expect(page.locator('.game-card h3', { hasText: name })).toBeVisible();

  // Edit without a new picture keeps the cover.
  await page.goto('managegame');
  await row.getByRole('link', { name: 'Edit' }).click();
  await page.fill('#name', `${name} DX`);
  await page.fill('#price', '150000');
  await page.getByRole('button', { name: 'Save changes' }).click();
  const edited = page.locator('tr', { hasText: `${name} DX` });
  await expect(edited).toContainText('Rp 150.000');
  expect(await edited.locator('img').getAttribute('src')).toBe(cover);

  // Delete through the confirmation dialog.
  await edited.getByRole('link', { name: 'Delete' }).click();
  const dialog = page.locator('dialog[open]');
  await expect(dialog).toContainText(`${name} DX`);
  await dialog.getByRole('button', { name: 'Cancel' }).click();
  await expect(edited).toBeVisible();
  await edited.getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('status')).toContainText('was deleted');
  await expect(page.locator('tr', { hasText: name })).toHaveCount(0);
});

test('admin creates, renames and deletes a genre; a genre with games is protected', async ({ page }) => {
  const name = `Genre ${uid()}`;
  await login(page, ADMIN);
  await page.goto('managegenre');
  await page.getByRole('link', { name: 'Add genre' }).first().click();
  await page.$eval('form[action$="/insertgenre"]', (f) => { f.noValidate = true; });
  await page.fill('#name', 'ab');
  await page.getByRole('button', { name: 'Add genre' }).click();
  await expect(page.locator('#name-error')).toBeVisible();
  await page.fill('#name', name);
  await page.getByRole('button', { name: 'Add genre' }).click();
  await expect(page.getByRole('status')).toContainText('was added');

  const row = page.locator('tr', { hasText: name });
  await row.getByRole('link', { name: 'Edit' }).click();
  await page.fill('#name', `${name} 2`);
  await page.getByRole('button', { name: 'Save changes' }).click();
  await expect(page.locator('tr', { hasText: `${name} 2` })).toBeVisible();

  // The new genre appears in the store filters.
  await page.goto('store');
  await expect(page.locator('.genre-list')).toContainText(`${name} 2`);

  await page.goto('managegenre');
  await page.locator('tr', { hasText: `${name} 2` }).getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('status')).toContainText('was deleted');

  // Horror still has games: refused with a message, nothing deleted.
  await page.locator('tr', { hasText: 'Horror' }).getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('alert')).toContainText('still has games');
  await expect(page.locator('tr', { hasText: 'Horror' })).toBeVisible();
});

test('admin creates, edits, re-roles and deletes a user; demo accounts are protected', async ({ page }) => {
  const email = `e2e-user-${uid()}@example.com`;
  await login(page, ADMIN);
  await page.goto('manageuser');
  await page.getByRole('link', { name: 'Add user' }).click();
  await page.fill('#name', 'Created By Admin');
  await page.fill('#email', email);
  await page.fill('#password', 'pass12345');
  await page.fill('#password-confirm', 'pass12345');
  await page.fill('#dob', '1990-01-01');
  await page.setInputFiles('#pp', AVATAR);
  await page.getByRole('button', { name: 'Create user' }).click();
  await expect(page.getByRole('status')).toContainText(`${email} was created`);

  // Edit: rename, keep password and picture.
  let row = page.locator('tr', { hasText: email });
  await row.getByRole('link', { name: 'Edit' }).click();
  await page.fill('#name', 'Renamed By Admin');
  await page.getByRole('button', { name: 'Save changes' }).click();
  await expect(page.getByRole('status')).toContainText('was updated');
  row = page.locator('tr', { hasText: email });
  await expect(row).toContainText('Renamed By Admin');

  // Make them admin with the role checkboxes, then log in as them.
  await row.getByRole('checkbox', { name: /Admin role/ }).check();
  await row.getByRole('button', { name: 'Save roles' }).click();
  await expect(page.getByRole('status')).toContainText('Roles of');
  await expect(page.locator('tr', { hasText: email }).getByRole('checkbox', { name: /Admin role/ })).toBeChecked();
  // The other rows were not touched by this form.
  await expect(page.locator('tr', { hasText: MEMBER.email }).getByRole('checkbox', { name: /Admin role/ })).not.toBeChecked();

  await logout(page);
  await login(page, { email, password: 'pass12345' });
  expect((await page.goto('managegame')).status()).toBe(200);
  await logout(page);

  // Demo accounts: roles and deletion are refused.
  await login(page, ADMIN);
  await page.goto('manageuser');
  const demo = page.locator('tr', { hasText: MEMBER.email });
  await demo.getByRole('checkbox', { name: /Admin role/ }).check();
  await demo.getByRole('button', { name: 'Save roles' }).click();
  await expect(page.getByRole('alert')).toContainText('cannot be changed');
  await page.locator('tr', { hasText: MEMBER.email }).getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('alert')).toContainText('cannot be deleted');

  // Delete the created user.
  await page.locator('tr', { hasText: email }).getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('status')).toContainText(`${email} was deleted`);
  await expect(page.locator('tr', { hasText: email })).toHaveCount(0);
});

test('admin views and deletes a transaction', async ({ page }) => {
  // Place an order as admin so there is one to delete.
  await login(page, ADMIN);
  await page.goto('detail/2');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await page.goto('cart');
  await page.getByRole('button', { name: 'Check out' }).click();
  await expect(page).toHaveURL(/\/myGame$/);

  await page.goto('transaction');
  await expect(page.locator('.stat').first()).toBeVisible();
  const row = page.locator('tbody tr', { hasText: ADMIN.email }).first();
  const id = (await row.locator('td').first().textContent()).trim();
  await row.getByRole('link', { name: 'Details' }).click();
  await expect(page.getByRole('heading', { name: `Order ${id}` })).toBeVisible();
  await expect(page.locator('tbody tr')).toHaveCount(1);
  await page.getByRole('link', { name: 'All transactions' }).click();

  await page.locator('tbody tr', { hasText: id }).getByRole('link', { name: 'Delete' }).click();
  await page.locator('dialog[open]').getByRole('link', { name: 'Delete' }).click();
  await expect(page.getByRole('status')).toContainText(`Transaction ${id} was deleted`);
});
