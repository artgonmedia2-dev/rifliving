<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @auth
        <meta name="vapid-public-key" content="{{ config('webpush.vapid.public_key') }}">
    @endauth

    <title>@yield('title', config('app.name', 'Rifliving')) - Platforme Immobilière</title>

    <!-- Preconnect to Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full font-sans antialiased bg-[var(--aurora-bg)] text-[var(--aurora-text)] selection:bg-[var(--aurora-primary-glow)] selection:text-[var(--aurora-primary-hover)]">
    
    @yield('body')

    {{-- Chatbot Widget — Available for all authenticated users --}}
    @auth
        <livewire:chatbot />
    @endauth

    @stack('scripts')
</body>
</html>
