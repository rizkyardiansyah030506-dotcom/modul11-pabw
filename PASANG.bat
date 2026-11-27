@echo off
cd /d "%~dp0"
call composer install || goto gagal
if not exist .env copy .env.example .env
call php artisan key:generate || goto gagal
call php artisan migrate || goto gagal
call php artisan route:list --path=api
echo.
echo Pemasangan selesai. Server berjalan, biarkan jendela ini terbuka.
call php artisan serve
goto :eof
:gagal
echo.
echo Pemasangan gagal. Salin pesan error di atas.
pause
