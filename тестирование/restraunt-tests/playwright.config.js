import { defineConfig, devices } from '@playwright/test';

// Тесты изменяют записи. Разрешён только выделенный локальный QA-сервер.
const baseURL = process.env.QA_BASE_URL || 'http://127.0.0.1:8011';
const visible = process.env.QA_VISIBLE === '1';
const expected = visible ? 'http://127.0.0.1:8012' : 'http://127.0.0.1:8011';
if (baseURL !== expected) {
  throw new Error('Используйте тестовый сервер ' + expected);
}
export default defineConfig({
  webServer: visible ? {
    command: '"' + process.env.QA_SERVER_PHP + '" -S 127.0.0.1:8012 -t public',
    cwd: process.env.QA_SERVER_ROOT,
    url: baseURL + '/orders',
    reuseExistingServer: false,
    timeout: 30000,
    stderr: 'ignore'
  } : undefined,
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
    launchOptions: visible ? { slowMo: 130 } : process.env.QA_CHROMIUM_PATH ? { executablePath: process.env.QA_CHROMIUM_PATH } : {},
    screenshot: 'only-on-failure',
    trace: 'retain-on-failure'
  }
});
