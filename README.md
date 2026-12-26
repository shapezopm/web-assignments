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

## Запуск тестов в Windows

Если сайт уже настроен в OSPanel, можно скачать только [Start-QA.bat](https://raw.githubusercontent.com/shapezopm/restaurant-tests/main/Start-QA.bat). При первом запуске нужен Git for Windows. Батник скачивает фиксированную версию тестов из shapezopm/restaurant-tests в %LOCALAPPDATA%\RestaurantQA и повторно использует её. Для запуска без Git скачайте весь проект через Code → Download ZIP и распакуйте архив. На новом компьютере сначала настройте Laravel и MySQL по инструкции ниже.

Дважды щёлкните **Start-QA.bat** в корне репозитория. При первом запуске нужны интернет и Node.js с npm. Батник установит зависимости Playwright и Chromium, запустит PHP на 127.0.0.1:8012 и покажет все 10 сценариев в браузере. После остановки PHP откроется HTML-отчёт. Оставьте консоль открытой на время просмотра. Результаты последнего запуска находятся в тестирование/restraunt-tests/reports.

### Подготовка на новом компьютере

1. Установите PHP с pdo_mysql, Composer и Node.js. Запустите MySQL. Для PHP используется C:\OSPanel\modules\PHP-8.3\php.exe или php из PATH. Другой путь можно задать переменной QA_PHP.
2. В папке тестирование/restaurant-lab скопируйте .env.example в .env, выполните composer install и php artisan key:generate. Если локального .env нет, батник ищет готовый сайт в C:\OSPanel\home\restaurant-lab. Переменная QA_PROJECT позволяет указать другой путь.
3. Создайте отдельную базу MySQL restaurant_lab_qa_1224. Укажите в .env адрес MySQL и пользователя с доступом к этой базе. Если конфигурация Laravel закеширована, выполните php artisan config:clear.

Тесты изменяют записи в тестовой базе. Перед миграциями и загрузкой примеров батник проверяет фактическое имя базы. Существующие данные между запусками сохраняются.
