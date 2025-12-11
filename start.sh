#!/bin/bash

# Laravel Printer Manager - Startup Script

echo "🖨️  Starting Laravel Printer Manager Application"
echo "=================================================="

# Check if printer service executable exists
if [ ! -f "printer-service.exe" ] && [ ! -f "printer-service" ]; then
    echo "❌ Printer service executable not found!"
    echo ""
    echo "📥 Please download the printer service:"
    echo "   Windows: https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe"
    echo "   Linux:   https://github.com/Premod1/printer-service/releases/latest/download/printer-service-linux"
    echo "   macOS:   https://github.com/Premod1/printer-service/releases/latest/download/printer-service-mac"
    echo ""
    echo "📖 See DOWNLOAD.md for detailed instructions"
    exit 1
fi

# Start printer service in background
echo "🚀 Starting Printer Service on port 8081..."
if [ -f "printer-service.exe" ]; then
    ./printer-service.exe &
elif [ -f "printer-service" ]; then
    ./printer-service &
fi

PRINTER_PID=$!
sleep 2

# Check if printer service started successfully
if curl -s http://localhost:8081/health > /dev/null; then
    echo "✅ Printer Service started successfully"
else
    echo "❌ Failed to start Printer Service"
    kill $PRINTER_PID 2>/dev/null
    exit 1
fi

# Check for Laravel installation
if [ -f "artisan" ]; then
    echo "🚀 Starting Laravel Application..."
    php artisan serve &
    LARAVEL_PID=$!
    echo "✅ Laravel Application: http://localhost:8000"
else
    echo "🚀 Starting Standalone Web Server..."
    python3 -m http.server 8080 &
    WEB_PID=$!
    echo "✅ Standalone Application: http://localhost:8080"
fi

echo ""
echo "🎉 Application Ready!"
echo "====================="
echo "📱 Web Interface: http://localhost:8000 (Laravel) or http://localhost:8080 (Standalone)"
echo "🖨️  Printer Service: http://localhost:8081/health"
echo ""
echo "Press Ctrl+C to stop all services"

# Wait for interrupt
trap 'echo ""; echo "🛑 Stopping services..."; kill $PRINTER_PID $LARAVEL_PID $WEB_PID 2>/dev/null; exit 0' INT

wait