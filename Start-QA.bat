@echo off
setlocal
chcp 65001 >nul
set "base=%~dp0"
set "rev=bd3d07c08853622906074b8b4a88722d6a4250f8"
if exist "%base%тестирование\restraunt-tests\run-visible.mjs" goto ready
set "base=%LOCALAPPDATA%\RestaurantQA\%rev%\"
if exist "%base%тестирование\restraunt-tests\run-visible.mjs" goto ready
echo Скачиваю проект с GitHub для первого запуска...
where git.exe >nul 2>nul || goto nogit
set "GIT_TERMINAL_PROMPT=0"
git.exe clone --no-checkout https://github.com/shapezopm/restaurant-tests.git "%LOCALAPPDATA%\RestaurantQA\%rev%" || goto fail
git.exe -C "%LOCALAPPDATA%\RestaurantQA\%rev%" checkout --detach "%rev%" || goto fail
:ready
pushd "%base%тестирование\restraunt-tests" || goto fail
where node.exe >nul 2>nul || goto nonode
if not exist "node_modules\@playwright\test\cli.js" (
  call npm.cmd ci --no-audit --no-fund
  if errorlevel 1 goto fail
)
node.exe run-visible.mjs
if errorlevel 1 goto fail
popd
exit /b 0
:nogit
echo Установите Git for Windows или скачайте и распакуйте весь проект через Code - Download ZIP.
goto fail
:nonode
echo Установите Node.js с npm.
:fail
echo Запуск остановлен. Проверьте сообщения выше.
pause
exit /b 1
