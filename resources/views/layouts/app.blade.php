<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Laravel Printer Manager')</title>
    
    @yield('head')
    
    @stack('styles')
</head>

<body>
    <div id="app">
        @yield('content')
    </div>
    
    @stack('scripts')
</body>
</html>