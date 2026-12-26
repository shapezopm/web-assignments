import { spawn, spawnSync } from 'node:child_process';
import { existsSync, statSync } from 'node:fs';
import { resolve } from 'node:path';
import { chromium } from '@playwright/test';

const cli = resolve('node_modules/@playwright/test/cli.js');
const local = resolve('../restaurant-lab');
const root = process.env.QA_PROJECT || (existsSync(resolve(local, '.env')) ? local : 'C:/OSPanel/home/restaurant-lab');
const osp = 'C:/OSPanel/modules/PHP-8.3/php.exe';
const php = process.env.QA_PHP || (existsSync(osp) ? osp : 'php');
const env = { ...process.env, APP_ENV: 'testing', DB_DATABASE: 'restaurant_lab_qa_1224',
  APP_URL: 'http://127.0.0.1:8012', QA_VISIBLE: '1' };
env.QA_BASE_URL = env.APP_URL;
delete env.QA_CHROMIUM_PATH;

function run(file, args, cwd = process.cwd()) {
  const result = spawnSync(file, args, { cwd, env, stdio: 'inherit' });
  if (result.error) throw result.error;
  if (result.status !== 0) throw new Error('Не удалось выполнить ' + args[0]);
}

async function main() {
  if (!existsSync(resolve(root, 'vendor/autoload.php')) || !existsSync(resolve(root, '.env')))
    throw new Error('Настройте .env и выполните composer install в restaurant-lab.');
  console.log('Проверка MySQL и тестовой базы…');
  run(php, ['-r', String.raw`
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    if (!$app->environment('testing') || $app->configurationIsCached() ||
        $app['db']->connection()->getPdo()->query('SELECT DATABASE()')->fetchColumn() !== 'restaurant_lab_qa_1224')
        { echo "Нужна база restaurant_lab_qa_1224 без кеша конфигурации.\n"; exit(1); }
  `], root);
  if (!existsSync(chromium.executablePath())) run(process.execPath, [cli, 'install', 'chromium']);
  run(php, ['artisan', 'migrate', '--seed', '--no-interaction'], root);
  console.log('Запуск Chromium и тестов…');
  const started = Date.now();
  const result = spawnSync(process.execPath, [cli, 'test', '--headed'], {
    env: { ...env, QA_SERVER_ROOT: root, QA_SERVER_PHP: php }, stdio: 'inherit'
  });
  const report = 'reports/html/index.html';
  if (result.error || !existsSync(report) || statSync(report).mtimeMs < started)
    throw result.error || new Error('Новый отчёт не создан.');
  console.log('Открываю отчёт. Оставьте это окно открытым до конца просмотра.');
  run(process.execPath, [cli, 'show-report', 'reports/html', '--host', '127.0.0.1', '--port', '0']);
  process.exitCode = result.status ?? 1;
}
main().catch(error => { console.error(error.message); process.exitCode = 1; });
