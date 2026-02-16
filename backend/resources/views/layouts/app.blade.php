<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rifliving') - Plateforme Immobilière</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            font-family: var(--font-body, 'Inter', sans-serif);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading, 'Outfit', sans-serif);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--aurora-border, #e2e8f0);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f8fafc] font-sans antialiased text-slate-900 selection:bg-indigo-100 selection:text-indigo-900 overflow-x-hidden">
    @auth
        <nav class="glass-nav sticky top-0 z-50 shadow-sm shadow-slate-100/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <a href="{{ route('client.search') }}" class="flex items-center gap-3 transition-transform hover:scale-105">
                            <div class="w-10 h-10 flex items-center justify-center rounded-xl shadow-lg shadow-indigo-100" style="background: linear-gradient(135deg, var(--aurora-primary), var(--aurora-primary-hover));">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <span class="text-2xl font-bold tracking-tight text-slate-800" style="font-family: 'Outfit', sans-serif;">Rif<span style="color: var(--aurora-primary);">living</span></span>
                        </a>
                    </div>
                    <div class="flex items-center gap-4 sm:gap-6">
                        @livewire('notification-tray')
                        <a href="{{ route('client.search') }}" class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors uppercase tracking-widest leading-none">Recherche</a>
                        <a href="{{ route('chat.index') }}" class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors uppercase tracking-widest leading-none relative group">
                            Messages
                            @php
                                $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -top-3 -right-3 bg-red-500 text-white text-[10px] font-black rounded-full w-5 h-5 flex items-center justify-center border-2 border-white animate-bounce shadow-sm">{{ $unreadCount }}</span>
                            @endif
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-600 transition-all group-hover:w-full"></span>
                        </a>
                        <a href="{{ route('profile.show') }}" class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors uppercase tracking-widest leading-none group relative">
                            Profil
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-indigo-600 transition-all group-hover:w-full"></span>
                        </a>
                        <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2.5 rounded-xl bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all active:scale-95 shadow-sm border border-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="max-w-7xl mx-auto">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
