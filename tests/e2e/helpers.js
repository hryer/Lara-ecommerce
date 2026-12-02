import { expect } from '@playwright/test';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const here = path.dirname(fileURLToPath(import.meta.url));
export const COVER = path.join(here, 'fixtures', 'cover.jpg');
export const AVATAR = path.join(here, 'fixtures', 'avatar.jpg');

export const ADMIN = { email: 'admin@gmail.com', password: 'admin123' };
export const MEMBER = { email: 'member@gmail.com', password: 'member123' };

export async function login(page, { email, password }) {
  await page.goto('login');
  await page.fill('#email', email);
  await page.fill('#password', password);
  await page.getByRole('button', { name: 'Log in', exact: true }).click();
  await expect(page).not.toHaveURL(/\/login$/);
}

export async function logout(page) {
  await page.goto('logout');
  await expect(page.getByRole('link', { name: 'Log in' }).first()).toBeAttached();
}

/** Records console errors, failed requests and HTTP errors (other than the page itself when allowed). */
export function watch(page) {
  const problems = [];
  page.on('console', (m) => { if (m.type() === 'error') problems.push(`console: ${m.text()}`); });
  page.on('pageerror', (e) => problems.push(`pageerror: ${e.message}`));
  page.on('requestfailed', (r) => problems.push(`failed: ${r.url()} ${r.failure()?.errorText}`));
  page.on('response', (r) => {
    if (r.status() >= 400 && r.request().resourceType() !== 'document') problems.push(`http ${r.status()}: ${r.url()}`);
  });
  return problems;
}

export async function brokenImages(page) {
  return page.evaluate(async () => {
    const imgs = Array.from(document.images);
    imgs.forEach((i) => { i.loading = 'eager'; });
    await Promise.all(imgs.filter((i) => !i.complete).map((i) => new Promise((r) => { i.onload = i.onerror = r; setTimeout(r, 5000); })));
    return imgs.filter((i) => !i.naturalWidth).map((i) => i.currentSrc || i.src);
  });
}

/** Unique suffix so repeated runs never collide. */
export const uid = () => `${Date.now().toString(36)}${Math.floor(Math.random() * 1e4)}`;
