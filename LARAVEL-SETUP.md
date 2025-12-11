# Laravel Implementation Guide

## Complete Laravel Setup Steps

### 1. Create a New Laravel Project (Recommended)

```bash
# Install Laravel via Composer
composer create-project laravel/laravel printer-manager-app
cd printer-manager-app
```

### 2. Replace/Add Files from this Project

Copy these files into your Laravel project:

```bash
# Copy the views
cp resources/views/printer-manager.blade.php YOUR_LARAVEL_APP/resources/views/
cp resources/views/layouts/app.blade.php YOUR_LARAVEL_APP/resources/views/layouts/

# Copy the controller
cp app/Http/Controllers/PrinterController.php YOUR_LARAVEL_APP/app/Http/Controllers/

# Copy static assets to public directory
cp index.html YOUR_LARAVEL_APP/public/
cp printer-manager.js YOUR_LARAVEL_APP/public/js/
```

### 3. Update Routes

Add to `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrinterController;

Route::get('/', [PrinterController::class, 'index'])->name('printer.index');
Route::post('/print-receipt', [PrinterController::class, 'printReceipt'])->name('printer.print');
```

### 4. Alternative: Use as Standalone

If you don't want full Laravel setup, use the files as provided:

1. **Use `index.html`** - Complete standalone version
2. **Use `printer-manager.js`** - All functionality included
3. **Download `printer-service.exe`** from GitHub releases
4. **Serve with any web server**

## Laravel-Specific Features

### Blade Template Features

The `printer-manager.blade.php` includes:

- **Layout Extension**: `@extends('layouts.app')`
- **CSRF Token**: `{{ csrf_token() }}`
- **Sections**: `@section('content')`, `@section('title')`
- **Asset Stacks**: `@push('styles')`, `@push('scripts')`

### Controller Features

- **Request Validation**: Can add Laravel validation rules
- **Response Helpers**: JSON responses with `response()->json()`
- **View Rendering**: `return view('printer-manager')`

### Environment Configuration

Add to `.env`:

```env
PRINTER_SERVICE_URL=ws://localhost:8081/ws
PRINTER_SERVICE_HEALTH_URL=http://localhost:8081/health
```

### Middleware (Optional)

Add authentication if needed:

```php
// In PrinterController.php
public function __construct()
{
    $this->middleware('auth'); // Require authentication
}
```

## Quick Start Options

### Option A: Full Laravel (Recommended for Production)
1. Create new Laravel project
2. Copy files as shown above
3. Set up proper database, authentication, etc.

### Option B: Minimal Laravel
1. Use existing structure
2. Install minimal Laravel dependencies
3. Focus on printer functionality

### Option C: Standalone (Fastest)
1. Use `index.html` directly
2. Serve with any web server
3. No Laravel dependencies needed

Choose the option that best fits your project requirements!