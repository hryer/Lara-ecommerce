// Screenshot walker: visits every page of the store (logged out, as the demo
// member and as the demo admin) and saves a full-page JPEG of each one.
// The same script is used for the "before" and "after" sets so file names
// match page for page.
//
//   BASE_URL=http://127.0.0.1:19100 OUT_DIR=/path/to/out \
//     npx playwright test --config=screenshots.config.js
//
// Writes OUT_DIR/<project>/<page-id>.jpg where <project> is desktop or mobile.
// It only adds items to the cart and submits invalid forms, so it never
// changes the catalogue; run it against a throwaway container anyway.
import { test } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
const OUT_DIR = process.env.OUT_DIR || path.join(here, 'screenshots-out');
const COVER = path.join(here, 'fixtures', 'cover.jpg');
const AVATAR = path.join(here, 'fixtures', 'avatar.jpg');

test.describe.configure({ mode: 'serial' });

async function settle(page) {
  await page.waitForLoadState('load');
  await page.evaluate(async () => {
    // Full-page shots: load lazy images too.
    document.querySelectorAll('img[loading=lazy]').forEach((img) => { img.loading = 'eager'; });
    await document.fonts.ready;
    await Promise.all(
      Array.from(document.images)
        .filter((img) => !img.complete)
        .map((img) => new Promise((r) => { img.onload = img.onerror = r; setTimeout(r, 5000); })),
    );
  });
}

async function shot(page, testInfo, id) {
  await settle(page);
  const dir = path.join(OUT_DIR, testInfo.project.name);
  fs.mkdirSync(dir, { recursive: true });
  await page.screenshot({
    path: path.join(dir, `${id}.jpg`),
    fullPage: true,
    type: 'jpeg',
    quality: 90,
    animations: 'disabled',
    caret: 'hide',
  });
}

async function visit(page, testInfo, id, url) {
  await page.goto(url);
  await shot(page, testInfo, id);
}

async function login(page, email, password) {
  await page.goto('login');
  await page.fill('#email', email);
  await page.fill('#password', password);
  await page.locator('form[action$="/login"] button[type=submit]').click();
  await page.waitForLoadState('load');
}

// Skip the browser's own required/min checks so the server-side validation
// messages are what ends up on screen.
async function submitWithoutBrowserValidation(page, formSelector) {
  await page.$eval(formSelector, (f) => { f.noValidate = true; });
  await page.locator(`${formSelector} button[type=submit]`).click();
  await page.waitForLoadState('load');
}

test('guest pages', async ({ page }, testInfo) => {
  await visit(page, testInfo, 'home', './');
  await visit(page, testInfo, 'store', 'store');
  await visit(page, testInfo, 'store-page-2', 'store?page=2');
  await visit(page, testInfo, 'store-search', 'store?search=outlast&by=name');
  await visit(page, testInfo, 'store-genre', 'store?by=genre&search=Adventure');
  await visit(page, testInfo, 'store-empty', 'store?search=zzzz-no-such-game&by=name');
  await visit(page, testInfo, 'login', 'login');

  await page.fill('#email', 'nobody@example.com');
  await page.fill('#password', 'wrong-password');
  await page.locator('form[action$="/login"] button[type=submit]').click();
  await shot(page, testInfo, 'login-error');

  await visit(page, testInfo, 'register', 'register');
  await page.fill('#email', 'not-unique@example.com');
  await page.fill('#password', 'abc');
  await page.fill('#password-confirm', 'xyz');
  await page.fill('#name', 'Bob');
  await page.fill('#dob', '2020-01-01');
  await page.setInputFiles('#pp', AVATAR);
  await submitWithoutBrowserValidation(page, 'form[action$="/register"]');
  await shot(page, testInfo, 'register-errors');

  // Unknown URL: the 404 page.
  await visit(page, testInfo, 'not-found', 'no-such-page');
});

test('member pages', async ({ page }, testInfo) => {
  await login(page, 'member@gmail.com', 'member123');
  await visit(page, testInfo, 'member-home', 'home');
  await visit(page, testInfo, 'member-store', 'store');
  await visit(page, testInfo, 'member-cart-empty', 'cart');
  await visit(page, testInfo, 'game-detail', 'detail/1');

  await page.fill('#quantity', '2');
  await page.locator('form[action$="/cart"] button:not([type=button])').click();
  await page.waitForLoadState('load');
  await page.goto('detail/8');
  await page.fill('#quantity', '1');
  await page.locator('form[action$="/cart"] button:not([type=button])').click();
  await page.waitForLoadState('load');
  await visit(page, testInfo, 'member-cart', 'cart');

  await visit(page, testInfo, 'member-library', 'myGame');
  await visit(page, testInfo, 'member-profile', 'profile');
  await page.fill('#name', 'Ann');
  await submitWithoutBrowserValidation(page, 'form[action$="/editprofile"]');
  await shot(page, testInfo, 'member-profile-errors');

  await visit(page, testInfo, 'forbidden', 'managegame');
  await visit(page, testInfo, 'game-not-found', 'detail/99999');
});

test('admin pages', async ({ page }, testInfo) => {
  await login(page, 'admin@gmail.com', 'admin123');
  await visit(page, testInfo, 'admin-home', 'home');
  await visit(page, testInfo, 'admin-games', 'managegame');
  await visit(page, testInfo, 'admin-game-new', 'newgame');
  await page.fill('#name', 'X');
  await page.fill('#price', '0');
  await page.fill('#rdate', '2024-05-01');
  await page.setInputFiles('#picture', COVER);
  await submitWithoutBrowserValidation(page, 'form[action$="/insertgame"]');
  await shot(page, testInfo, 'admin-game-new-errors');
  await visit(page, testInfo, 'admin-game-edit', 'updategameview/1');

  await visit(page, testInfo, 'admin-genres', 'managegenre');
  await visit(page, testInfo, 'admin-genre-new', 'newgenre');
  await visit(page, testInfo, 'admin-genre-edit', 'updategenreview/1');
  // Deleting a genre that still has games is refused with a message.
  await page.goto('managegenre');
  await page.goto('delete/1');
  await shot(page, testInfo, 'admin-genre-delete-refused');

  await visit(page, testInfo, 'admin-users', 'manageuser');
  await visit(page, testInfo, 'admin-user-new', 'newuser');
  await visit(page, testInfo, 'admin-user-edit', 'editUser/2');

  await visit(page, testInfo, 'admin-transactions', 'transaction');
  await visit(page, testInfo, 'admin-transaction-detail', 'transaction/detail/1');
  await visit(page, testInfo, 'admin-profile', 'profile');

  // New UI only: delete links ask for confirmation in a dialog.
  await page.goto('managegame');
  const del = page.locator('a[href$="/deletegame/1"]');
  if (await del.getAttribute('data-confirm')) {
    await del.click();
    await page.locator('dialog[open]').waitFor();
    await shot(page, testInfo, 'admin-delete-confirm');
  }
});
