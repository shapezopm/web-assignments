import { defineConfig, devices } from '@playwright/test';

// Тесты изменяют записи. Разрешён только выделенный локальный QA-сервер.
const baseURL = process.env.QA_BASE_URL || 'http://127.0.0.1:8011';
if (baseURL !== 'http://127.0.0.1:8011') {
  throw new Error('Для этой лабораторной используйте выделенный QA-сервер 127.0.0.1:8011.');
}
export default defineConfig({
  testDir: './tests',
  fullyParallel: false,
  workers: 1,
  timeout: 45000,
  expect: { timeout: 7000 },
  retries: 0,
  reporter: [['list'], ['json', { outputFile: 'reports/run.json' }], ['html', { outputFolder: 'reports/html', open: 'never' }]],
  use: {
    baseURL,
    ...devices['Desktop Chrome'],
    launchOptions: process.env.QA_CHROMIUM_PATH ? { executablePath: process.env.QA_CHROMIUM_PATH } : {},
    screenshot: 'only-on-failure',
    trace: 'retain-on-failure'
  }
});