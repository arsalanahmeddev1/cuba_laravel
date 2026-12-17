<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F2EEE3">

        <title>{{ config('app.name', 'San Souci Roofing') }}</title>

        <link rel="icon" href="/favicon.png" type="image/png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@400;500;600;700&display=swap">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-foreground antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-background px-4 py-10 sm:px-6">
            <div class="pointer-events-none absolute inset-0 opacity-40" style="background:
                radial-gradient(ellipse 70% 50% at 15% 20%, color-mix(in oklch, var(--flag-navy) 18%, transparent), transparent 55%),
                radial-gradient(ellipse 60% 45% at 85% 80%, color-mix(in oklch, var(--copper) 16%, transparent), transparent 50%);"></div>

            <div class="relative z-10 mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-block">
                    <img
                        src="/logo/logo.png"
                        alt="{{ config('app.name') }}"
                        class="mx-auto h-auto w-44 sm:w-52"
                    >
                </a>
                <p class="eyebrow mt-4 text-navy">Account access</p>
            </div>

            <div class="relative z-10 w-full max-w-md border border-border bg-card p-6 shadow-soft sm:p-8">
                {{ $slot }}
            </div>

            <p class="relative z-10 mt-8 text-center text-sm text-muted-foreground">
                <a href="{{ route('home') }}" class="link-underline text-foreground">Back to website</a>
            </p>
        </div>
    </body>
</html>
