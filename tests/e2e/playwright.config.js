// End-to-end suite for the Orizin store. Runs against a running container:
//   BASE_URL=http://127.0.0.1:8080 npx playwright test
// Add PREFIX_URL (e.g. http://127.0.0.1:8081/demo/orizin-gamestores) to also
// run the smoke test through a prefix-stripping proxy (see proxy.mjs / README).
import { defineConfig } from '@playwright/test';

const slash = (u) => u.replace(/\/?$/, '/');
const base = slash(process.env.BASE_URL || 'http://127.0.0.1:8080');

const projects = [
  { name: 'desktop', testIgnore: ['screenshots.spec.js', 'prefix.spec.js'],
    use: { viewport: { width: 1440, height: 900 } } },
  { name: 'mobile', testMatch: ['pages.spec.js'],
    use: { viewport: { width: 360, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 } },
];
if (process.env.PREFIX_URL) {
  projects.push({ name: 'prefix', testMatch: ['prefix.spec.js'], use: { baseURL: slash(process.env.PREFIX_URL) } });
}

export default defineConfig({
  testDir: '.',
  workers: 1,
  fullyParallel: false,
  retries: 0,
  timeout: 60_000,
  reporter: [['list'], ['html', { open: 'never' }]],
  use: { baseURL: base, headless: true, trace: 'retain-on-failure' },
  projects,
});
