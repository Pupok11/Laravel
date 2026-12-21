@echo off
cd /d "%~dp0"
where php >nul 2>nul || goto nophp
if not exist ".env" copy ".env.example" ".env" >nul
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
if not exist "vendor\autoload.php" (
    call composer install --prefer-dist || goto fail
)
findstr /B /C:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
    findstr /X /C:"APP_KEY=" .env >nul || goto fail
    php artisan key:generate || goto fail
)
php artisan migrate --seed || goto fail
php artisan serve --host=127.0.0.1 --port=8000
goto fail
:nophp
echo Please run START.bat from Laragon Terminal with PHP 8.3 or newer.
:fail
pause
