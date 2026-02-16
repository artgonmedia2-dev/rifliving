<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rifliving') - Plateforme Immobilière</title>
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --aurora-bg: #0a0d14;
            --aurora-bg-elevated: #0f1219;
            --aurora-surface: #151a24;
            --aurora-surface-hover: #1c222e;
            --aurora-accent: #818cf8;
            --aurora-accent-hover: #6366f1;
            --aurora-accent-glow: rgba(129, 140, 248, 0.15);
            --aurora-text: #f0f2f5;
            --aurora-text-secondary: #9ca3b4;
            --aurora-border: rgba(255, 255, 255, 0.06);
            --aurora-divider: rgba(255, 255, 255, 0.04);
            --aurora-danger: #f87171;
            font-family: 'Outfit', 'Inter', sans-serif;
        }
    </style>

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Filament Styles --}}
    @filamentStyles
    
    @stack('styles')
</head>
<body class="font-sans antialiased overflow-x-hidden" style="background: #ffffff; color: #1e293b;">
    @yield('content')
    {{ $slot ?? '' }}
    
    {{-- Filament Scripts --}}
    @filamentScripts(withCore: true)
    
    @stack('scripts')
</body>
</html>
