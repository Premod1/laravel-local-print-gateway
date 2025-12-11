# 🖨️ Laravel Printer Manager Application

A Laravel application for managing printers and printing receipts through a WebSocket service. This application provides a clean web interface for printing receipts directly to thermal printers without browser print dialogs.

## 🚀 Features

- **Web-based Printer Management**: List and manage available printers through a clean web interface
- **Receipt Printing**: Generate and print professional thermal receipts (80mm optimized)
- **Real-time Connection**: WebSocket connection to printer service for instant printer communication
- **ESC/POS Support**: Full support for ESC/POS thermal printer commands
- **Responsive Design**: Clean, mobile-friendly interface
- **Laravel Integration**: Built with Laravel Blade templates for easy customization

## 📋 Table of Contents

1. [Quick Start](#quick-start)
2. [Installation](#installation)
3. [Printer Service Setup](#printer-service-setup)
4. [Laravel Implementation](#laravel-implementation)
5. [Usage](#usage)
6. [API Documentation](#api-documentation)
7. [Troubleshooting](#troubleshooting)

## ⚡ Quick Start

### 1. Download and Run the Printer Service

**For Windows Users:**
```bash
# Download the printer service executable
curl -L -o printer-service.exe https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

# Or manually download from:
# https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

# Run the service
./printer-service.exe
```

**For Linux/Mac Users:**
```bash
# Clone and build from source
git clone https://github.com/Premod1/printer-service.git
cd printer-service
go mod download
go run main.go

# Or download pre-built binaries from:
# https://github.com/Premod1/printer-service/releases/latest
```

### 2. Start the Laravel Application

```bash
# Install dependencies (if using full Laravel)
composer install

# Start the development server
php artisan serve

# Or use the standalone HTML version
python3 -m http.server 8080
```

### 3. Access the Application

- **Laravel Version**: `http://localhost:8000`
- **Standalone Version**: `http://localhost:8080`
- **Printer Service**: `http://localhost:8081` (for health check)

## 📦 Installation

### Prerequisites

- **PHP 8.1+** (for Laravel version)
- **Composer** (for Laravel dependencies)
- **Go 1.21+** (for building printer service from source)
- **System printer drivers** installed
- **CUPS** (Linux/macOS) or **Windows Print Spooler**

### Laravel Installation

1. **Clone this repository:**
   ```bash
   git clone <your-repo-url>
   cd printer-manager
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Set up environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Start the Laravel application:**
   ```bash
   php artisan serve
   ```

### Standalone Installation

If you prefer the standalone HTML version:

1. **Use the provided HTML files:**
   ```bash
   # Files are ready to use
   python3 -m http.server 8080
   # Or use any web server to serve index.html
   ```

## 🖨️ Printer Service Setup

### Download Printer Service

**Option 1: Download Pre-built Executable (Windows)**
```bash
# Download directly
curl -L -o printer-service.exe https://github.com/Premod1/printer-service/releases/latest/download/printer-service.exe

# Run the service
./printer-service.exe
```

**Option 2: Build from Source (All Platforms)**
```bash
# Clone the printer service repository
git clone https://github.com/Premod1/printer-service.git
cd printer-service

# Install Go dependencies
go mod download

# Run the service
go run main.go

# Or build executable
go build -o printer-service
```

### Service Configuration

The printer service runs on `ws://localhost:8081/ws` by default.

**To verify it's running:**
```bash
curl http://localhost:8081/health
# Should return: {"status":"ok","message":"Printer service is running"}
```

## 🔧 Laravel Implementation

### File Structure

```
printer-manager/
├── app/
│   └── Http/
│       └── Controllers/
│           └── PrinterController.php
├── resources/
│   └── views/
│       └── printer-manager.blade.php
├── routes/
│   └── web.php
├── public/
│   ├── index.html              # Standalone version
│   └── printer-manager.js      # JavaScript functionality
└── composer.json
```

### Controller Implementation

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrinterController extends Controller
{
    /**
     * Show the printer manager interface
     */
    public function index()
    {
        return view('printer-manager');
    }
    
    /**
     * Handle receipt printing via AJAX
     */
    public function printReceipt(Request $request)
    {
        // You can add server-side validation here
        $validated = $request->validate([
            'businessName' => 'required|string',
            'invoiceCode' => 'required|string',
            'items' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);
        
        // Return success - actual printing is handled by JavaScript
        return response()->json(['status' => 'success']);
    }
}
```

### Routes Configuration

```php
<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrinterController;

Route::get('/', [PrinterController::class, 'index'])->name('printer.index');
Route::post('/print-receipt', [PrinterController::class, 'printReceipt'])->name('printer.print');
```

### Blade Template Features

The Blade template (`printer-manager.blade.php`) includes:

- **CSRF Protection**: `{{ csrf_token() }}` for Laravel security
- **Blade Syntax**: Compatible with Laravel templating
- **Component Structure**: Easy to extend with Laravel components
- **Asset Integration**: Can use Laravel Mix for asset compilation

## 🎯 Usage

### Basic Printing Workflow

1. **Start the Printer Service**: Ensure `printer-service.exe` is running
2. **Open the Web Application**: Navigate to your Laravel app
3. **Refresh Printers**: Click "Refresh Printers" to detect available printers
4. **Configure Receipt**: Fill in business details and add items
5. **Print**: Select a printer and click "Print Receipt"

### Supported Print Types

1. **Test Print**: Simple text output for testing printer connectivity
2. **Sample Receipt**: Pre-configured receipt for demonstration
3. **Custom Receipt**: User-defined receipt with items, taxes, and totals

### ESC/POS Receipt Format

The application generates professional thermal receipts with:
- **Header**: Business name and details (bold, centered)
- **Invoice Info**: Invoice number, table, date/time
- **Items List**: Name, quantity, price (formatted table)
- **Totals**: Subtotal, tax, total (right-aligned)
- **Payment**: Cash paid, change (if applicable)
- **Footer**: Thank you message and paper cut command

## 📡 API Documentation

### WebSocket Messages

**Connect to**: `ws://localhost:8081/ws`

#### Get Printers
```json
// Send
{"type": "get_printers"}

// Receive
{
  "type": "printers_list",
  "payload": [
    {
      "name": "HP LaserJet Pro",
      "status": "Ready",
      "default": true
    }
  ]
}
```

#### Print Text
```json
// Send
{
  "type": "print",
  "payload": {
    "printerName": "HP LaserJet Pro",
    "content": "Hello World!\nTest print",
    "jobId": "job_123456"
  }
}

// Receive
{
  "type": "print_success",
  "payload": {"jobId": "job_123456"}
}
```

#### Print ESC/POS Receipt
```json
// Send
{
  "type": "print_raw_escpos",
  "payload": {
    "printerName": "Receipt Printer",
    "jobId": "escpos_001",
    "rawData": "\x1b@\x1ba\x01RECEIPT\n\x1dV\x41\x00"
  }
}

// Receive
{
  "type": "raw_escpos_print_success",
  "payload": {"jobId": "escpos_001"}
}
```

#### Error Response
```json
{
  "type": "error",
  "payload": {
    "message": "Printer not found: Invalid Printer"
  }
}
```

## 🛠️ Troubleshooting

### Common Issues

#### 1. Printer Service Not Connecting
```bash
# Check if service is running
curl http://localhost:8081/health

# Verify port is available
netstat -an | grep 8081

# Check firewall settings (Windows)
netsh firewall show state
```

#### 2. No Printers Found
```bash
# Windows: Check Print Spooler
net start spooler

# Linux: Check CUPS
systemctl status cups
sudo systemctl start cups

# macOS: CUPS is built-in, check System Preferences > Printers
```

#### 3. Print Jobs Fail
- **Verify printer is online** and has paper
- **Check printer drivers** are installed correctly
- **Test with system print dialog** first
- **Try different printer** if available

#### 4. ESC/POS Commands Not Working
- **Use USB connection** for best results with thermal printers
- **Verify ESC/POS support** - some printers only support text
- **Check printer manual** for supported command set
- **Try different thermal printer** if available

### Debug Mode

Enable debug logging in the printer service:
```bash
DEBUG=true ./printer-service.exe
```

### Laravel Debugging

```bash
# Enable Laravel debugging
APP_DEBUG=true php artisan serve

# Check Laravel logs
tail -f storage/logs/laravel.log
```

## 🔒 Security Notes

- **Local Use Only**: Both services designed for localhost access
- **No Authentication**: Add authentication for production environments
- **CORS Enabled**: Printer service allows all origins (development mode)
- **File Permissions**: Ensure proper write permissions for temp files

## 📚 Additional Resources

- **Printer Service Repository**: https://github.com/Premod1/printer-service
- **ESC/POS Command Reference**: Check printer service documentation
- **Laravel Documentation**: https://laravel.com/docs
- **CUPS Documentation**: https://www.cups.org/documentation.html

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Commit changes: `git commit -m 'Add amazing feature'`
4. Push to branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

## 📄 License

MIT License - see LICENSE file for details.

---

## 🚀 Production Deployment

For production use:

1. **Build optimized assets**: `npm run production`
2. **Configure web server**: Nginx/Apache with proper SSL
3. **Set up process manager**: PM2 for printer service
4. **Add authentication**: Implement user authentication
5. **Configure firewall**: Restrict access to necessary ports only
6. **Monitor logs**: Set up log rotation and monitoring
7. **Database setup**: Configure proper database for Laravel (if needed)

## 📞 Support

- 📧 **Issues**: Create an issue in this repository
- 📖 **Documentation**: Check this README and printer service docs
- 💡 **Examples**: Review the provided code examples
- 🛠️ **Printer Service**: https://github.com/Premod1/printer-service

---

**Last Updated**: December 11, 2025  
**Version**: 1.0.0  
**Laravel Compatible**: ✅ Laravel 10+  
**PHP Version**: ✅ PHP 8.1+