@echo off
set PATH=C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64;%PATH%
pushd "%~dp0"
php artisan serve
pause
