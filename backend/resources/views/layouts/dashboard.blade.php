@extends('layouts.base')

@section('body')
<div x-data="{ sidebarOpen: false }" class="flex min-h-screen">
    
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden" 
         @click="sidebarOpen = false" 
         x-cloak></div>

    <!-- Sidebar Container -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col transition-transform duration-300 ease-in-out bg-[var(--aurora-surface)] border-r border-[var(--aurora-border)] lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between h-20 px-6 border-b border-[var(--aurora-divider)]">
            <x-layout.brand />
            <button @click="sidebarOpen = false" class="p-2 -mr-2 text-slate-400 hover:text-slate-600 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-8 overflow-y-auto custom-scrollbar">
            @include('layouts.partials.sidebar-navigation')
        </nav>

        <!-- Sidebar User Profile -->
        <div class="p-4 border-t border-[var(--aurora-divider)] bg-[var(--aurora-bg)]">
            <x-layout.sidebar-user />
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex flex-col flex-1 min-w-0 overflow-x-hidden">
        
        <!-- Top Navigation Bar -->
        <header class="sticky top-0 z-30 flex items-center justify-between h-20 px-4 sm:px-6 lg:px-8 bg-[var(--aurora-surface)]/80 backdrop-blur-lg border-b border-[var(--aurora-border)]">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="p-2 -ml-2 text-slate-500 hover:text-slate-700 lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <div class="hidden sm:block">
                    <x-layout.breadcrumb />
                </div>
            </div>

            <div class="flex items-center gap-4 sm:gap-6">
                <x-layout.notifications />
                <div class="w-px h-6 bg-slate-200"></div>
                <x-layout.top-profile />
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 w-full">
            @yield('content')
        </main>

        <!-- Footer (Optional) -->
        <footer class="py-6 px-4 sm:px-6 lg:px-8 border-t border-[var(--aurora-divider)] bg-[var(--aurora-surface)]/50">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-semibold text-slate-400 uppercase tracking-widest">
                <p>&copy; {{ date('Y') }} Rifliving Intelligence Platform</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-[var(--aurora-primary)] transition-colors">Support</a>
                    <a href="#" class="hover:text-[var(--aurora-primary)] transition-colors">Confidentialité</a>
                </div>
            </div>
        </footer>
    </div>
</div>
@endsection
