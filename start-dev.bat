@echo off
title SIGO - Ambiente de desarrollo
cd /d "%~dp0"

echo ============================================
echo  Iniciando SIGO (Laravel)
echo ============================================
echo.
echo Iniciando servidor web...
start "SIGO - Servidor" cmd /k "php artisan serve"

timeout /t 2 /nobreak >nul

echo Iniciando Vite (estilos y scripts)...
start "SIGO - Vite" cmd /k "npm run dev"

echo Iniciando cola de trabajos (notificaciones por correo)...
start "SIGO - Cola" cmd /k "php artisan queue:listen --tries=1 --timeout=60"

echo.
echo ============================================
echo  Ambiente iniciado
echo ============================================
echo.
echo Servidor web: http://127.0.0.1:8000
echo.
echo Presiona cualquier tecla para cerrar esta ventana...
pause >nul
