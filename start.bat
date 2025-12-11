@echo off
echo 🖨️  Starting Laravel Printer Manager Application
echo ==================================================

REM Check if printer service executable exists
if not exist "printer-service.exe" (
    echo ❌ Printer service executable not found!
    echo.
    echo 📥 Please download the printer service:
    echo    https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe
    echo.
    echo 📖 See DOWNLOAD.md for detailed instructions
    pause
    exit /b 1
)

REM Start printer service
echo 🚀 Starting Printer Service on port 8081...
start /b printer-service.exe

REM Wait a moment for service to start
timeout /t 3 /nobreak >nul

REM Check if printer service started successfully
curl -s http://localhost:8081/health >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Failed to start Printer Service
    taskkill /im printer-service.exe /f >nul 2>&1
    pause
    exit /b 1
)

echo ✅ Printer Service started successfully

REM Check for Laravel installation
if exist "artisan" (
    echo 🚀 Starting Laravel Application...
    start /b php artisan serve
    echo ✅ Laravel Application: http://localhost:8000
) else (
    echo 🚀 Starting Standalone Web Server...
    start /b python -m http.server 8080
    echo ✅ Standalone Application: http://localhost:8080
)

echo.
echo 🎉 Application Ready!
echo =====================
echo 📱 Web Interface: http://localhost:8000 ^(Laravel^) or http://localhost:8080 ^(Standalone^)
echo 🖨️  Printer Service: http://localhost:8081/health
echo.
echo Press any key to stop all services...

pause >nul

echo 🛑 Stopping services...
taskkill /im printer-service.exe /f >nul 2>&1
taskkill /im php.exe /f >nul 2>&1
taskkill /im python.exe /f >nul 2>&1

echo Services stopped.
pause