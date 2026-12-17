<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#F2EEE3">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" href="{{ app(\App\Services\Cms\SiteLayoutService::class)->faviconUrl() }}" type="image/png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@400;500;600;700&display=swap">
        <link rel="preload" as="image" href="/logo/san-souci-logo.png">

        @viteReactRefresh
        @vite(['resources/js/screens/web/app.tsx', 'resources/css/app.css'])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>