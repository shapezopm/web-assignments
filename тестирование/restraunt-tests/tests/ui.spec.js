import { test, expect } from '@playwright/test';
import { readFile } from 'node:fs/promises';
import { inflateRawSync } from 'node:zlib';
import path from 'node:path';

const seedClient = 'Анна Соколова';
const seedDish = 'Тыквенный суп';
const secondDish = 'Греческий салат';
const makeName = (label) => 'Я QA ' + label + ' ' + Date.now() + '-' + Math.floor(Math.random() * 9000);

const rowFor = (page, name) => page.locator('tbody tr').filter({ has: page.getByRole('cell', { name, exact: true }) });
const confirm = (page) => page.once('dialog', (dialog) => dialog.accept());

async function addClient(page, name, phone = '') {
  await page.goto('/clients/create');
  await page.getByLabel('Имя', { exact: true }).fill(name);
  if (phone) await page.locator('#phone').fill(phone);
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('status')).toContainText('Клиент добавлен.');
}

async function addDish(page, name, price = '275.50') {
  await page.goto('/dishes/create');
  await page.locator('#name').fill(name);
  await page.locator('#price').fill(price);
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('status')).toContainText('Блюдо добавлено.');
}

async function selectClient(page, name) {
  const options = page.locator('#client_id option');
  const found = options.filter({ hasText: name });
  await expect(found).toHaveCount(1);
  await page.locator('#client_id').selectOption(await found.getAttribute('value'));
}

async function selectDish(page, name) {
  const checkbox = page.locator('label.check').filter({ hasText: name }).getByRole('checkbox');
  await expect(checkbox).toBeVisible();
  await checkbox.check();
  return await checkbox.getAttribute('value');
}

async function newOrder(page, client, dishes) {
  await page.goto('/orders/create');
  await selectClient(page, client);
  const ids = [];
  for (const dish of dishes) ids.push(await selectDish(page, dish));
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('status')).toContainText('Заказ добавлен.');
  const orderRow = rowFor(page, client).first();
  await expect(orderRow).toBeVisible();
  return { orderRow, ids };
}

// Минимальное чтение ZIP/XLSX: получаем содержимое листа и общие строки,
// не устанавливая стороннюю библиотеку. Поддерживаются stored и deflate.
function unzipXlsx(buffer) {
  let eocd = -1;
  for (let i = buffer.length - 22; i >= Math.max(0, buffer.length - 65557); i--) {
    if (buffer.readUInt32LE(i) === 0x06054b50) { eocd = i; break; }
  }
  if (eocd < 0) throw new Error('В файле нет ZIP central directory.');
  const entries = buffer.readUInt16LE(eocd + 10);
  let offset = buffer.readUInt32LE(eocd + 16);
  const files = new Map();
  for (let i = 0; i < entries; i++) {
    if (buffer.readUInt32LE(offset) !== 0x02014b50) throw new Error('Повреждён XLSX.');
    const method = buffer.readUInt16LE(offset + 10);
    const size = buffer.readUInt32LE(offset + 20);
    const nameLen = buffer.readUInt16LE(offset + 28);
    const extraLen = buffer.readUInt16LE(offset + 30);
    const commentLen = buffer.readUInt16LE(offset + 32);
    const local = buffer.readUInt32LE(offset + 42);
    const name = buffer.toString('utf8', offset + 46, offset + 46 + nameLen);
    const dataStart = local + 30 + buffer.readUInt16LE(local + 26) + buffer.readUInt16LE(local + 28);
    const compressed = buffer.subarray(dataStart, dataStart + size);
    if (method === 0 || method === 8) files.set(name, (method === 8 ? inflateRawSync(compressed) : compressed).toString('utf8'));
    offset += 46 + nameLen + extraLen + commentLen;
  }
  return files;
}
function xlsxRows(files) {
  const content = files.get('xl/worksheets/sheet1.xml');
  if (!content) throw new Error('В выгрузке нет первого листа.');
  const shared = [...(files.get('xl/sharedStrings.xml') || '').matchAll(/<si(?:\s[^>]*)?>([\s\S]*?)<\/si>/g)].map(m =>
    [...m[1].matchAll(/<t(?:\s[^>]*)?>([\s\S]*?)<\/t>/g)].map(t => t[1]).join(''));
  return [...content.matchAll(/<row(?:\s[^>]*)?>([\s\S]*?)<\/row>/g)].map(r =>
    [...r[1].matchAll(/<c\b([^>]*)>([\s\S]*?)<\/c>/g)].map(c => {
      const v = c[2].match(/<v>([\s\S]*?)<\/v>/)?.[1];
      if (/\bt="s"/.test(c[1])) return shared[Number(v)];
      return v ?? [...c[2].matchAll(/<t(?:\s[^>]*)?>([\s\S]*?)<\/t>/g)].map(t => t[1]).join('');
    }));
}

test('P01 — создание клиента с телефоном', async ({ page }) => {
  const name = 'ААА QA клиент ' + Date.now();
  const phone = '+7 900 000-11-22';
  await addClient(page, name, phone);
  // Клиенты отсортированы по имени. После повторных прогонов запись может быть на следующей странице.
  const row = rowFor(page, name);
  const next = page.getByRole('link', { name: 'Далее →' });
  while (!(await row.count()) && await next.isVisible()) {
    const current = page.url();
    await next.click();
    await expect(page).not.toHaveURL(current);
  }
  await expect(row).toContainText(phone);
});

test('P02 — добавленное блюдо доступно в новом заказе', async ({ page }) => {
  const name = makeName('блюдо');
  await addDish(page, name, '275.50');
  await page.goto('/orders/create');
  await expect(page.locator('label.check').filter({ hasText: name })).toContainText('275.50 ₽');
});

test('P03 — изменение состава заказа', async ({ page }) => {
  const client = 'ААА QA заказ ' + Date.now();
  await addClient(page, client);
  const { orderRow } = await newOrder(page, client, [seedDish]);
  await orderRow.getByRole('link', { name: 'Изменить' }).click();
  await page.locator('label.check').filter({ hasText: seedDish }).getByRole('checkbox').uncheck();
  await selectDish(page, secondDish);
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('status')).toContainText('Изменения сохранены.');
  await expect(rowFor(page, client).first()).toContainText(secondDish);
  await expect(rowFor(page, client).first()).not.toContainText(seedDish);
});

test('P04 — удаление свободного блюда', async ({ page }) => {
  const name = makeName('без заказа');
  await addDish(page, name);
  const row = rowFor(page, name);
  await expect(row).toBeVisible();
  confirm(page);
  await row.getByRole('button', { name: 'Удалить' }).click();
  await expect(page.getByRole('status')).toContainText('Запись удалена.');
  await expect(rowFor(page, name)).toHaveCount(0);
});

test('P05 — пагинация при количестве заказов больше 15', async ({ page }) => {
  test.setTimeout(180000);
  await page.goto('/orders');
  // Создаём недостающее число заказов через UI. Работаем только с отдельной QA БД.
  if (!(await page.getByRole('link', { name: 'Далее →' }).isVisible())) {
    const current = await page.locator('tbody tr:not(:has(.empty))').count();
    for (let i = current; i < 16; i++) await newOrder(page, seedClient, [seedDish]);
  }
  await expect(page.locator('tbody tr')).toHaveCount(15);
  await page.getByRole('link', { name: 'Далее →' }).click();
  await expect(page).toHaveURL(/page=2/);
  await expect(page.locator('tbody tr').first()).toBeVisible();
  await expect(page.getByRole('link', { name: '← Назад' })).toBeVisible();
});

test('N01 — нулевая цена блюда отклоняется', async ({ page }) => {
  await page.goto('/dishes/create');
  await page.locator('#name').fill(makeName('нулевая цена'));
  await page.locator('#price').fill('0');
  // Нативный min блокирует отправку; отключаем только клиентский ограничитель,
  // чтобы дополнительно проверить серверную валидацию.
  expect(await page.locator('#price').evaluate(el => el.validity.rangeUnderflow)).toBe(true);
  await page.locator('#price').evaluate(el => el.removeAttribute('min'));
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('alert')).toBeVisible();
  await expect(page).toHaveURL(/dishes\/create$/);
});

test('N02 — нельзя создать заказ без блюд', async ({ page }) => {
  await page.goto('/orders/create');
  await selectClient(page, seedClient);
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('alert')).toBeVisible();
  await expect(page).toHaveURL(/orders\/create$/);
});

test('N03 — нельзя удалить блюдо, используемое в заказе', async ({ page }) => {
  const name = makeName('связано');
  await addDish(page, name);
  await newOrder(page, seedClient, [name]);
  await page.goto('/dishes');
  const row = rowFor(page, name);
  await expect(row).toBeVisible();
  confirm(page);
  await row.getByRole('button', { name: 'Удалить' }).click();
  await expect(page.getByRole('alert')).toContainText('Запись используется в заказах.');
  await expect(row).toBeVisible();
});

test('N04 — импорт клиента с пустым телефоном', async ({ page }) => {
  await page.goto('/excel');
  const form = page.locator('form[action$="/excel/clients/import"]');
  await form.locator('input[type=file]').setInputFiles(path.join(process.cwd(), 'tests', 'fixtures', 'client-no-phone.xlsx'));
  await form.getByRole('button', { name: 'Импортировать' }).click();
  await expect(page.getByRole('status')).toBeVisible();
  await page.goto('/clients');
  const row = rowFor(page, 'ААА QA Импорт без телефона').first();
  await expect(row).toBeVisible();
  // Nullable phone должен отображаться тем же символом, что у обычного клиента без номера.
  await expect(row.locator('td').nth(2)).toHaveText('—');
});

test('N05 — экспорт заказа с несколькими блюдами сохраняет все ID', async ({ page }, testInfo) => {
  const client = 'ААА QA экспорт ' + Date.now();
  await addClient(page, client);
  await page.goto('/orders/create');
  await selectClient(page, client);
  const clientId = await page.locator('#client_id').inputValue();
  const dishIds = [await selectDish(page, seedDish), await selectDish(page, secondDish)];
  await page.getByRole('button', { name: 'Сохранить' }).click();
  await expect(page.getByRole('status')).toContainText('Заказ добавлен.');
  const actualOrder = rowFor(page, client).first();
  await expect(actualOrder).toContainText(seedDish);
  await expect(actualOrder).toContainText(secondDish);
  await page.goto('/excel');
  const downloadPromise = page.waitForEvent('download');
  await page.locator('a[href$="/excel/orders/export"]').click();
  const download = await downloadPromise;
  const file = testInfo.outputPath('orders-export.xlsx');
  await download.saveAs(file);
  const rows = xlsxRows(unzipXlsx(await readFile(file)));
  const exported = rows.find(row => row[0] === clientId);
  expect(exported, 'Должна быть строка созданного заказа').toBeDefined();
  const actual = String(exported[1]).split(',').map(s => s.trim()).sort();
  expect(actual, 'Экспорт должен сохранить все блюда, а не только первое').toEqual(dishIds.sort());
});