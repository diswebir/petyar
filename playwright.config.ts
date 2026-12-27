import { defineConfig } from '@playwright/test';
// E2E smoke (run locally / in a dedicated browser CI job; not part of the PHPUnit gate).
export default defineConfig({
  testDir: './tests/e2e',
  use: { baseURL: process.env.APP_URL || 'http://127.0.0.1:8000' },
  projects: [{ name: 'chromium', use: { browserName: 'chromium' } }],
});
