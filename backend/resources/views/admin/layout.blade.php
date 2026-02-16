<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Rifliving Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/filament/admin-theme.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        :root {
            --primary-bg: var(--aurora-bg, #f8fafc);
            --primary-color: var(--aurora-primary, #818cf8);
            --primary-dark: var(--aurora-primary-hover, #6366f1);
            --primary-light: #a5b4fc;
            --primary-ultra-light: #e0e7ff;
            --text-primary: var(--aurora-text, #0f172a);
            --text-secondary: var(--aurora-text-secondary, #64748b);
            --border-color: var(--aurora-border, #e2e8f0);
            --divider-color: var(--aurora-divider, #f1f5f9);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --shadow-sm: 0 2px 8px rgba(129, 140, 248, 0.08);
            --shadow-md: 0 4px 16px rgba(129, 140, 248, 0.12);
            --shadow-lg: 0 8px 32px rgba(129, 140, 248, 0.16);
            --radius-xl: 1.5rem;
            --radius-lg: 1rem;
        }

        /* Light-theme glass card (admin context) */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        /* Metric card for stats */
        .metric-card {
            background: var(--glass-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .metric-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .metric-icon {
            background: rgba(129, 140, 248, 0.1);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(129, 140, 248, 0.2); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(129, 140, 248, 0.4); }

        /* Responsive sidebar overlay */
        @media (max-width: 1024px) {
            #sidebar {
                box-shadow: 20px 0 60px rgba(0,0,0,0.15);
            }
        }
    </style>
</head>
<body class="font-sans antialiased" style="background: var(--primary-bg); color: var(--text-primary);">
    {{-- Mobile Overlay --}}
    <div id="sidebar-overlay" class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden" onclick="toggleSidebar()"></div>
    
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed lg:sticky lg:top-0 lg:h-screen inset-y-0 left-0 z-50 w-64 flex flex-col bg-white border-r border-[var(--border-color)] transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out overflow-y-auto custom-scrollbar" style="box-shadow: 2px 0 16px rgba(129, 140, 248, 0.05);">
            {{-- Sidebar Header --}}
            <div class="flex items-center justify-between h-[4.5rem] px-6 border-b border-[var(--divider-color)] bg-white flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="fi-avatar w-10 h-10 flex items-center justify-center bg-white rounded-xl shadow-sm border border-[var(--border-color)]">
                        <svg class="w-6 h-6" style="color: var(--primary-color);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold" style="color: var(--text-primary);">Rifliving</h1>
                        <p class="text-[0.7rem] font-semibold uppercase tracking-wider" style="color: var(--primary-color);">Admin Panel</p>
                    </div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg transition-colors" style="color: var(--text-secondary);" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='var(--text-secondary)'">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto custom-scrollbar">
                <div class="fi-sidebar-group-label">Menu Principal</div>
                
                {{-- Dashboard --}}
                <div class="fi-sidebar-item {{ request()->routeIs('admin.dashboard') ? 'fi-sidebar-item-active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}" class="fi-sidebar-item-button">
                        <svg class="fi-sidebar-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Tableau de bord</span>
                    </a>
                </div>

                {{-- Users --}}
                <div class="fi-sidebar-item {{ request()->routeIs('admin.users.*') ? 'fi-sidebar-item-active' : '' }}">
                    <a href="{{ route('admin.users.index') }}" class="fi-sidebar-item-button">
                        <svg class="fi-sidebar-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Utilisateurs</span>
                    </a>
                </div>

                {{-- Listings --}}
                <div class="fi-sidebar-item {{ request()->routeIs('admin.listings.*') ? 'fi-sidebar-item-active' : '' }}">
                    <a href="{{ route('admin.listings.index') }}" class="fi-sidebar-item-button">
                        <svg class="fi-sidebar-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Annonces</span>
                    </a>
                </div>

                {{-- Bookings --}}
                <div class="fi-sidebar-item {{ request()->routeIs('admin.bookings.*') ? 'fi-sidebar-item-active' : '' }}">
                    <a href="{{ route('admin.bookings.index') }}" class="fi-sidebar-item-button">
                        <svg class="fi-sidebar-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Réservations</span>
                    </a>
                </div>

                <div class="fi-sidebar-group-label">Administration</div>
                
                {{-- Roles --}}
                <div class="fi-sidebar-item {{ request()->routeIs('admin.roles.*') ? 'fi-sidebar-item-active' : '' }}">
                    <a href="{{ route('admin.roles.validate-semsars') }}" class="fi-sidebar-item-button">
                        <svg class="fi-sidebar-item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Validations</span>
                    </a>
                </div>
            </nav>

            {{-- Sidebar Footer --}}
            <div class="border-t p-4 bg-white" style="border-color: var(--divider-color);">
                <div class="flex items-center gap-3 mb-3">
                    <div class="fi-avatar w-10 h-10 flex items-center justify-center" style="background: var(--primary-color);">
                        <span class="text-white font-black text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold truncate" style="color: var(--text-primary);">{{ Auth::user()->name }}</p>
                        <p class="text-[0.65rem] font-semibold uppercase" style="color: var(--text-secondary);">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="fi-btn w-full flex items-center justify-center gap-2" style="background: rgba(129, 140, 248, 0.1); color: var(--primary-color); border: 1px solid var(--border-color);" onmouseover="this.style.background='rgba(129, 140, 248, 0.2)'; this.style.borderColor='var(--primary-color)'" onmouseout="this.style.background='rgba(129, 140, 248, 0.1)'; this.style.borderColor='var(--border-color)'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden" style="background: var(--primary-bg);">
            {{-- Header --}}
            <header class="fi-topbar sticky top-0 z-30">
                <div class="flex items-center justify-between h-16 px-6">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg transition-colors" style="color: var(--text-secondary);" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='var(--text-secondary)'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7"/>
                        </svg>
                    </button>
                    <div class="flex-1"></div>
                    <div class="flex items-center gap-4">
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="fi-main flex-1 overflow-x-hidden">
                <div class="w-full px-4 sm:px-6 lg:px-8 py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        // Close sidebar when clicking outside on mobile
        document.getElementById('sidebar-overlay')?.addEventListener('click', toggleSidebar);
    </script>
    
    @stack('scripts')
</body>
</html>
