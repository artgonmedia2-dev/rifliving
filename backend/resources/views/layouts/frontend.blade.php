<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Rifliving — La première plateforme immobilière digitale du Nord du Maroc. Trouvez villas, appartements et terrains à Nador, Al Hoceima et dans tout le Rif.">

    <title>@yield('title', 'Rifliving') — Plateforme Immobilière Premium</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --rl-primary: #4f46e5;
            --rl-primary-dark: #4338ca;
            --rl-nav-height: 72px;
        }

        * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        [x-cloak] { display: none !important; }

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6, .font-display { font-family: 'Outfit', sans-serif; }

        .text-gradient {
            background: linear-gradient(135deg, var(--rl-primary), #818cf8, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Entrance Animations */
        @keyframes fadeUp   { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn   { from { opacity:0; } to { opacity:1; } }
        @keyframes blob     { 0%,100% { border-radius:60% 40% 30% 70%/60% 30% 70% 40%; } 50% { border-radius:30% 60% 70% 40%/50% 60% 30% 60%; } }

        .anim-fade-up  { animation: fadeUp .7s cubic-bezier(.16,1,.3,1) both; }
        .anim-fade-in  { animation: fadeIn .6s ease both; }
        .anim-blob     { animation: blob 8s ease-in-out infinite; }

        .delay-100 { animation-delay: .1s; }
        .delay-200 { animation-delay: .2s; }
        .delay-300 { animation-delay: .3s; }
        .delay-400 { animation-delay: .4s; }
        .delay-500 { animation-delay: .5s; }
        .delay-600 { animation-delay: .6s; }
        .delay-700 { animation-delay: .7s; }

        .reveal { opacity:0; transform:translateY(32px); transition:all .8s cubic-bezier(.16,1,.3,1); }
        .reveal.revealed { opacity:1; transform:translateY(0); }
    </style>
    @stack('styles')
</head>
<body class="antialiased text-slate-900 bg-white selection:bg-indigo-100 selection:text-indigo-900 overflow-x-hidden">

    {{-- ═══════ NAVBAR — fixed height 72px ═══════ --}}
    {{-- ═══════ NAVBAR — 72px, vanilla JS ═══════ --}}
    <header id="site-header" class="fixed inset-x-0 top-0 z-50 bg-white border-b border-slate-100 shadow-sm shadow-slate-100/50 transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-[72px] flex items-center">
            <nav class="flex items-center justify-between w-full">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 shrink-0 group">
                    @php $logo = \App\Models\Setting::getSetting('platform_logo'); @endphp
                    @if($logo)
                        <img src="{{ Storage::url($logo) }}" alt="Rifliving" class="h-9 w-auto object-contain transition-transform group-hover:scale-105">
                    @else
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200/60" style="background:linear-gradient(135deg,var(--rl-primary),var(--rl-primary-dark));">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                        </div>
                    @endif
                    <span class="text-xl font-black tracking-tight font-display">Rif<span class="text-indigo-600">living</span></span>
                </a>

                {{-- Desktop links --}}
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('client.search') }}" class="text-[11px] font-extrabold uppercase tracking-[.18em] text-slate-500 hover:text-indigo-600 transition-colors">Explorer</a>
                    <a href="{{ route('pricing') }}" class="text-[11px] font-extrabold uppercase tracking-[.18em] text-slate-500 hover:text-indigo-600 transition-colors">Tarifs</a>
                    <a href="#services" class="text-[11px] font-extrabold uppercase tracking-[.18em] text-slate-500 hover:text-indigo-600 transition-colors">Services</a>
                    <a href="#pro" class="text-[11px] font-extrabold uppercase tracking-[.18em] text-slate-500 hover:text-indigo-600 transition-colors">Espace Pro</a>

                    <span class="h-5 w-px bg-slate-200"></span>

                    @auth
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-slate-900 text-white h-10 px-5 rounded-xl text-[11px] font-extrabold uppercase tracking-widest shadow-lg hover:bg-slate-800 active:scale-[.97] transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-[11px] font-extrabold uppercase tracking-[.18em] text-slate-700 hover:text-indigo-600 transition-colors">Connexion</a>
                        <a href="{{ route('auth.register') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white h-10 px-6 rounded-xl text-[11px] font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/60 hover:bg-indigo-700 active:scale-[.97] transition-all">
                            S'inscrire
                        </a>
                    @endauth
                </div>

                {{-- Mobile hamburger — vanilla JS --}}
                <button id="burger-btn" onclick="toggleMobileMenu()" class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-xl hover:bg-slate-100 transition-colors">
                    {{-- Hamburger icon --}}
                    <svg id="burger-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    {{-- Close icon (hidden by default) --}}
                    <svg id="burger-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </nav>
        </div>

        {{-- Mobile drawer — hidden by default --}}
        <div id="mobile-drawer" class="lg:hidden absolute inset-x-0 top-full bg-white border-t border-slate-100 shadow-2xl hidden" style="transition: opacity .3s ease, transform .3s ease;">
            <div class="max-w-7xl mx-auto px-5 py-6 space-y-1">
                <a href="{{ route('client.search') }}" class="block text-sm font-extrabold uppercase tracking-widest text-slate-800 py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors">Explorer</a>
                <a href="{{ route('pricing') }}" class="block text-sm font-extrabold uppercase tracking-widest text-slate-800 py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors">Tarifs</a>
                <a href="#services" onclick="toggleMobileMenu()" class="block text-sm font-extrabold uppercase tracking-widest text-slate-800 py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors">Services</a>
                <a href="#pro" onclick="toggleMobileMenu()" class="block text-sm font-extrabold uppercase tracking-widest text-slate-800 py-3 px-4 rounded-xl hover:bg-slate-50 transition-colors">Espace Pro</a>
                <div class="pt-4 border-t border-slate-100 mt-2 flex flex-col gap-3">
                    @auth
                        <a href="{{ route('login') }}" class="w-full text-center bg-slate-900 text-white py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest">Mon Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center border-2 border-slate-200 text-slate-900 py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest">Connexion</a>
                        <a href="{{ route('auth.register') }}" class="w-full text-center bg-indigo-600 text-white py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest shadow-lg">S'inscrire</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <script>
        // Mobile menu toggle — pure vanilla JS
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobile-drawer');
            const iconOpen = document.getElementById('burger-open');
            const iconClose = document.getElementById('burger-close');
            const isHidden = drawer.classList.contains('hidden');

            if (isHidden) {
                drawer.classList.remove('hidden');
                iconOpen.classList.add('hidden');
                iconClose.classList.remove('hidden');
            } else {
                drawer.classList.add('hidden');
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
            }
        }

        // Header shadow on scroll
        window.addEventListener('scroll', function() {
            const header = document.getElementById('site-header');
            if (window.pageYOffset > 30) {
                header.classList.add('shadow-lg', 'shadow-slate-200/50');
                header.classList.remove('shadow-sm', 'shadow-slate-100/50');
            } else {
                header.classList.remove('shadow-lg', 'shadow-slate-200/50');
                header.classList.add('shadow-sm', 'shadow-slate-100/50');
            }
        });
    </script>

    {{-- Spacer to offset fixed header --}}
    <div style="height:var(--rl-nav-height, 72px);"></div>

    <main>@yield('content')</main>

    {{-- ═══════ FOOTER ═══════ --}}
    <footer class="bg-slate-950 text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10 lg:gap-16">
                <div class="col-span-2 md:col-span-1 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-indigo-600">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <span class="text-xl font-black tracking-tight font-display">Rif<span class="text-indigo-400">living</span></span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed max-w-xs">La référence immobilière digitale au Nord du Maroc.</p>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[.2em] text-slate-500 mb-5">Plateforme</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('client.search') }}" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Recherche</a></li>
                        <li><a href="{{ route('auth.register', ['role' => 'semsar']) }}" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Devenir Semsar</a></li>
                        <li><a href="#" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">À Propos</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[.2em] text-slate-500 mb-5">Support</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Aide & FAQ</a></li>
                        <li><a href="#" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">C.G.U</a></li>
                        <li><a href="#" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[.2em] text-slate-500 mb-5">Villes</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('client.search', ['city'=>'Nador']) }}" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Nador</a></li>
                        <li><a href="{{ route('client.search', ['city'=>'Al Hoceima']) }}" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Al Hoceima</a></li>
                        <li><a href="{{ route('client.search', ['city'=>'Selouane']) }}" class="text-sm font-semibold text-slate-400 hover:text-white transition-colors">Selouane</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-16 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs font-bold text-slate-600 uppercase tracking-widest">© {{ date('Y') }} Rifliving Intelligence</p>
                <p class="text-[10px] font-black uppercase tracking-[.3em] text-indigo-500/60">Digitizing Northern Morocco</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const obs = new IntersectionObserver((entries) => {
                entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); obs.unobserve(e.target); } });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
