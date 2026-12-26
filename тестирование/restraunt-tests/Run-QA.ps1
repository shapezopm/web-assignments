param([string]$ProjectRoot = 'C:\OSPanel\home\restaurant-lab')
$ErrorActionPreference = 'Stop'
$php = 'C:\OSPanel\modules\PHP-8.3\php.exe'
if (!(Test-Path -LiteralPath "$ProjectRoot\artisan") -or !(Test-Path -LiteralPath $php)) { throw 'Проверьте путь проекта и PHP 8.3.' }
if (Get-NetTCPConnection -LocalPort 8011 -State Listen -ErrorAction SilentlyContinue) { throw 'Порт 8011 уже занят. Не запускайте тесты по неподтверждённому адресу.' }
if (!(Test-Path -LiteralPath "$PSScriptRoot\node_modules\@playwright\test\cli.js")) { throw 'Сначала выполните npm ci в папке тестов.' }
$env:DB_DATABASE='restaurant_lab_qa_1224'
$env:APP_URL='http://127.0.0.1:8011'
$env:APP_ENV='testing'
$env:QA_BASE_URL='http://127.0.0.1:8011'
if (!$env:QA_CHROMIUM_PATH) {
  $localBrowser = Join-Path $env:LOCALAPPDATA 'ms-playwright\chromium_headless_shell-1259\chrome-headless-shell-win64\chrome-headless-shell.exe'
  if (Test-Path -LiteralPath $localBrowser) { $env:QA_CHROMIUM_PATH = $localBrowser }
}
Push-Location $ProjectRoot
try {
  & $php artisan migrate --seed --force --no-interaction
  if ($LASTEXITCODE -ne 0) { throw 'Тестовая база недоступна.' }
} finally { Pop-Location }
$process = Start-Process -FilePath $php -ArgumentList '-S','127.0.0.1:8011','-t',"`"$ProjectRoot\public`"" -WorkingDirectory $ProjectRoot -WindowStyle Hidden -PassThru
try {
  $ready = $false
  for ($i=0; $i -lt 50; $i++) {
    try { if ((Invoke-WebRequest http://127.0.0.1:8011/orders -UseBasicParsing -TimeoutSec 3).StatusCode -eq 200) { $ready=$true;break } } catch {}
    if ($process.HasExited) { throw 'PHP-сервер остановился.' }
    Start-Sleep -Milliseconds 300
  }
  if (!$ready) { throw 'QA-сайт не отвечает.' }
  Push-Location $PSScriptRoot
  try { & node .\node_modules\@playwright\test\cli.js test; $result=$LASTEXITCODE } finally { Pop-Location }
} finally { if (!$process.HasExited) { $process.Kill(); $process.WaitForExit() } }
exit $result
