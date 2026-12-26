@echo off
setlocal
chcp 65001 >nul
pushd "%~dp0тестирование\restraunt-tests" || goto fail
if not exist "node_modules\@playwright\test\cli.js" (
  call npm.cmd ci --no-audit --no-fund
  if errorlevel 1 goto fail
)
node run-visible.mjs
if errorlevel 1 goto fail
popd
exit /b 0
:fail
echo Проверьте сообщения выше. Нужны Node.js, PHP и запущенный MySQL.
pause
exit /b 1
