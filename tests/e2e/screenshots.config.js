// Playwright config for the screenshot walker (screenshots.spec.js).
import { defineConfig } from '@playwright/test';

const base = (process.env.BASE_URL || 'http://127.0.0.1:19100').replace(/\/?$/, '/');

export default defineConfig({
  testDir: '.',
  testMatch: 'screenshots.spec.js',
  workers: 1,
  fullyParallel: false,
  timeout: 180_000,
  reporter: 'list',
  use: { baseURL: base, headless: true, reducedMotion: 'reduce' },
  projects: [
    { name: 'desktop', use: { viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 } },
    { name: 'mobile', use: { viewport: { width: 390, height: 844 }, deviceScaleFactor: 3, isMobile: true, hasTouch: true } },
  ],
});
