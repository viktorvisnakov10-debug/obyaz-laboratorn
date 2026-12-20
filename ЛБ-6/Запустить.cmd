@echo off
chcp 65001 >nul
cd /d "%~dp0"
set "P=php.exe"
if exist "C:\xampp\php\php.exe" set "P=C:\xampp\php\php.exe"
if exist "..\..\..\Лабораторный\Обязательные лабы\ЛБ-6\.runtime\php.exe" set "P=..\..\..\Лабораторный\Обязательные лабы\ЛБ-6\.runtime\php.exe"
"%P%" -v >nul 2>nul
if errorlevel 1 (
 echo Установите PHP 8.2 или новее и добавьте php.exe в PATH.
 pause
 exit /b 1
)
start "" /b powershell.exe -NoProfile -Command "Start-Sleep -Seconds 1; Start-Process http://127.0.0.1:8276/"
"%P%" -S 127.0.0.1:8276 -t public
pause
