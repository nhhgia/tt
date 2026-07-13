$env:PATH = "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64;" + $env:PATH
Set-Location -LiteralPath (Split-Path -Parent $MyInvocation.MyCommand.Path)
php artisan serve
Read-Host "Nhan Enter de dong"
