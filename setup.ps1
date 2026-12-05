$ErrorActionPreference = 'Stop'
if (-not (Get-Command php -ErrorAction SilentlyContinue)) { throw 'Install PHP 8.2+ first.' }
if (-not (Get-Command composer -ErrorAction SilentlyContinue)) { throw 'Install Composer 2 first.' }
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
if ($LASTEXITCODE -ne 0) { throw 'Composer install failed.' }
if ((Get-Content .env | Select-String '^APP_KEY=$')) { php artisan key:generate; if ($LASTEXITCODE -ne 0) { throw 'App key generation failed.' } }
Write-Host 'Configure MySQL and API keys in .env, create the database, then run php artisan migrate and php artisan serve.'
