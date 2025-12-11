# Project Structure

```
printer-manager/
│
├── 📁 Laravel Files (Framework Integration)
│   ├── app/
│   │   └── Http/
│   │       └── Controllers/
│   │           ├── Controller.php          # Base controller
│   │           └── PrinterController.php   # Main printer controller
│   ├── resources/
│   │   └── views/
│   │       ├── layouts/
│   │       │   └── app.blade.php          # Laravel layout template
│   │       └── printer-manager.blade.php  # Main Blade template
│   ├── routes/
│   │   └── web.php                        # Laravel routes
│   └── composer.json                      # PHP dependencies
│
├── 📁 Standalone Files (No Framework Required)
│   ├── index.html                         # Complete standalone application
│   └── printer-manager.js                # JavaScript functionality
│
├── 📁 Startup Scripts
│   ├── start.sh                          # Linux/Mac startup script
│   └── start.bat                         # Windows startup script
│
├── 📁 Documentation
│   ├── README.md                         # Main documentation
│   ├── DOWNLOAD.md                       # Download instructions
│   └── LARAVEL-SETUP.md                  # Laravel implementation guide
│
└── 📁 Printer Service (Download Required)
    └── printer-service.exe               # Windows executable (download from GitHub)
```

## Quick Start Guide

### 🚀 Option 1: Standalone (Fastest)
```bash
# 1. Download printer service
curl -L -o printer-service.exe https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

# 2. Start everything (Linux/Mac)
./start.sh

# 2. Start everything (Windows)
start.bat
```

### 🚀 Option 2: Laravel Integration
```bash
# 1. Create Laravel project
composer create-project laravel/laravel my-printer-app

# 2. Copy files from this project
cp -r app/ resources/ routes/ composer.json my-printer-app/

# 3. Download printer service
curl -L -o my-printer-app/printer-service.exe https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

# 4. Start services
cd my-printer-app
../start.sh
```

## File Descriptions

### Core Application Files

- **`index.html`** - Complete standalone web application with all features
- **`printer-manager.js`** - JavaScript WebSocket client and ESC/POS functionality
- **`printer-manager.blade.php`** - Laravel Blade template version
- **`PrinterController.php`** - Laravel controller for handling requests

### Configuration Files

- **`composer.json`** - PHP dependencies for Laravel
- **`web.php`** - Laravel routing configuration
- **`app.blade.php`** - Laravel layout template

### Documentation

- **`README.md`** - Complete setup and usage guide
- **`DOWNLOAD.md`** - Instructions for downloading printer service
- **`LARAVEL-SETUP.md`** - Detailed Laravel integration steps

### Utility Scripts

- **`start.sh`** - Automated startup for Linux/Mac
- **`start.bat`** - Automated startup for Windows

## Dependencies

### Required Downloads
- **Printer Service**: https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

### For Laravel Version
- PHP 8.1+
- Composer
- Laravel 10+

### For Standalone Version
- Any modern web browser
- Python 3 (for simple HTTP server)
- Or any web server (Apache, Nginx, etc.)

## Key Features

✅ **Thermal Receipt Printing** - ESC/POS commands for 80mm thermal printers  
✅ **Real-time WebSocket** - Instant printer communication  
✅ **Cross-platform** - Windows, Mac, Linux support  
✅ **Laravel Integration** - Full Blade template support  
✅ **Standalone Option** - No framework required  
✅ **Professional UI** - Clean, responsive interface  
✅ **Auto-discovery** - Automatic printer detection  
✅ **Error Handling** - User-friendly error messages