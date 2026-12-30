@echo off
setlocal
cd /d "%~dp0"
title Student Details - Practical 12
set "PHP_BIN=C:\xampp\php\php.exe"
"%PHP_BIN%" -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);" >nul 2>&1
if errorlevel 1 (
    set "PHP_BIN=php"
    php -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);" >nul 2>&1
    if errorlevel 1 goto nophp
)
if not exist "vendor\autoload.php" goto novendor
if not exist ".env" copy /y ".env.example" ".env" >nul
if not exist ".env" goto failed
findstr /b /c:"APP_KEY=base64:" ".env" >nul
if errorlevel 1 (
    "%PHP_BIN%" artisan key:generate --no-interaction
    if errorlevel 1 goto failed
)
echo.
echo When the server starts, open the address shown below in your browser.
echo Keep this window open. Press Ctrl+C to stop.
echo.
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000 --no-reload
if errorlevel 1 goto failed
exit /b 0

:nophp
echo PHP 8.2 or newer is required.
echo Check C:\xampp\php\php.exe or add PHP to your Windows PATH.
pause
exit /b 1

:novendor
echo Extract the entire ZIP before opening START.bat.
echo If you used a Git clone, run composer install first.
pause
exit /b 1

:failed
echo Could not start the project. See the message above.
pause
exit /b 1
