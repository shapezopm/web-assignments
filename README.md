# Учебные задания по веб-разработке

| Проект | Задание | База MySQL |
| --- | --- | --- |
| [ReadRoom](оптимизация/readroom.local) | Каталог книг и авторов | practice_readroom |
| [TeaLab](оптимизация/tealab.local) | Управление чайными купажами | practice_tealab |
| [AutoData](оптимизация/autodata.local) | Аналитика автосалона | practice_autodata |
| [В ресторане](тестирование/restaurant-lab) | Клиенты, меню, заказы и Excel | restaurant_lab_demo |

В [разделе тестирования](тестирование) также лежат тест-кейсы Excel, диаграмма вариантов использования библиотеки и [автотесты Playwright](тестирование/restraunt-tests).

## Локальный запуск в PowerShell

Понадобятся PHP с pdo_mysql, Composer и MySQL. Откройте папку выбранного сайта с файлом artisan. Создайте пустую базу из таблицы.

~~~powershell
Copy-Item .env.example .env
composer install
php artisan key:generate
~~~

В .env укажите свои DB_HOST, DB_PORT, DB_USERNAME и DB_PASSWORD. По умолчанию используется 127.0.0.1 и порт 3306. Для OSPanel проверьте адрес сервера MySQL и замените APP_URL на адрес домена.

Для ReadRoom, TeaLab и AutoData выполните

~~~powershell
php artisan migrate
php artisan db:seed --class="Database\Seeders\PracticeSeeder"
~~~

Для ресторана выполните

~~~powershell
php artisan migrate --seed
~~~

Для TeaLab дополнительно выполните `php artisan storage:link`, чтобы открыть доступ к изображениям.

Запустите `php artisan serve` и откройте http://127.0.0.1:8000. При запуске через OSPanel укажите папку public как корень сайта.

## Автотесты

Тесты изменяют данные. Подготовьте отдельную пустую базу restaurant_lab_qa_1224 и предоставьте пользователю MySQL доступ к ней. Скрипт Run-QA.ps1 рассчитан на PHP 8.3 в OSPanel. Проверьте путь к php.exe в скрипте. Из папки тестирование/restraunt-tests выполните

~~~powershell
npm ci
npx playwright install chromium
.\Run-QA.ps1 -ProjectRoot (Resolve-Path ..\restaurant-lab).Path
~~~

Отчёты появляются после запуска тестов.
