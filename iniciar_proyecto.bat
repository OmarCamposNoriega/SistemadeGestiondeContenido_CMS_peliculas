@echo off
color 0B
echo ========================================================
echo       INICIADOR AUTOMATICO - CATALOGO DE PELICULAS
echo ========================================================
echo.
echo Hola! Este script reparara cualquier error comun
echo y levantara el proyecto automaticamente.
echo.
echo [1/4] Instalando dependencias (si falta alguna)...
call composer install --no-interaction
call pnpm install

echo.
echo [2/4] Limpiando errores de cache y reparando carpetas...
call php artisan optimize:clear
rmdir /s /q public\storage 2>nul
call php artisan storage:link

echo.
echo [3/4] Asegurando llave de seguridad y base de datos...
call php artisan key:generate
call php artisan migrate --seed

echo.
echo ========================================================
echo                  TODO ESTA LISTO
echo ========================================================
echo Se van a abrir dos ventanas nuevas. DEBES DEJARLAS ABIERTAS
echo mientras uses el sistema.
echo.
echo Cuando terminen de cargar, entra en tu navegador a:
echo http://localhost:8000
echo.
pause

start "Servidor PHP (Backend)" cmd /k "php artisan serve"
start "Vite (Frontend)" cmd /k "pnpm run dev"
