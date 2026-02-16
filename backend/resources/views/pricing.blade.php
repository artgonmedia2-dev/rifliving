@extends('layouts.frontend')

@section('title', 'Plans & Tarifs — Rifliving')

@section('content')

{{-- ════════════════════════════════ HEADER & HERO ════════════════════════════════ --}}
<section class="relative pt-24 pb-20 sm:pt-32 sm:pb-32 overflow-hidden bg-slate-50">
    {{-- Animated Blobs --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-indigo-200/40 rounded-full blur-[120px] anim-blob"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[400px] h-[400px] bg-purple-200/30 rounded-full blur-[100px] anim-blob delay-700"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10 text-center">
        <div class="reveal">
            <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/80 shadow-xl shadow-indigo-100/40 border border-indigo-50 backdrop-blur-sm mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-600">Investissez dans votre succès</span>
            </span>
            
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black font-display text-slate-900 tracking-tight leading-[0.95] mb-8">
                Des plans conçus pour<br/>
                <span class="text-gradient">votre croissance</span>
            </h1>
            <p class="text-lg sm:text-xl text-slate-500 font-medium max-w-2xl mx-auto leading-relaxed mb-12">
                Que vous soyez un propriétaire particulier ou un semsar professionnel, nous avons le plan idéal pour digitaliser votre activité.
            </p>
        </div>

        {{-- Premium Role Toggle --}}
        <div class="reveal flex justify-center">
            <div class="inline-flex p-1.5 bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 relative">
                {{-- Active Indicator background --}}
                <div id="toggle-bg" class="absolute h-[calc(100%-12px)] top-1.5 left-1.5 bg-slate-900 rounded-2xl transition-all duration-500 ease-out" style="width: calc(50% - 1.5px);"></div>
                
                <button onclick="switchTab('proprietaire')" id="btn-proprietaire" class="relative z-10 px-8 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 text-white flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Propriétaire
                </button>
                <button onclick="switchTab('semsar')" id="btn-semsar" class="relative z-10 px-8 py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition-all duration-300 text-slate-400 flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Semsar
                </button>
            </div>
        </div>
    </div>
</section>

<section class="pb-32 bg-white relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        
        {{-- PROPRIETAIRE PANEL --}}
        <div id="panel-proprietaire" class="tab-panel opacity-100 transition-all duration-500">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                
                {{-- FREE CARD --}}
                <div class="reveal group h-full">
                    <div class="h-full bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-slate-200 transition-all duration-500 flex flex-col">
                        <div class="mb-10">
                            <span class="inline-flex px-4 py-2 rounded-xl bg-slate-50 text-slate-500 text-[10px] font-black uppercase tracking-widest mb-6">Discovery</span>
                            <h3 class="text-3xl font-black text-slate-900 mb-2">Gratuit</h3>
                            <p class="text-sm text-slate-500 font-medium">Pour les particuliers souhaitant tester la plateforme.</p>
                        </div>

                        <div class="flex items-baseline gap-2 mb-10">
                            <span class="text-6xl font-black font-display text-slate-900">0</span>
                            <span class="text-xl font-bold text-slate-400">DH</span>
                            <span class="text-sm font-semibold text-slate-400">/à vie</span>
                        </div>

                        <ul class="space-y-5 mb-12 flex-1">
                            @foreach($plans['proprietaire']['gratuit']['features'] as $f)
                            <li class="flex items-center gap-4 text-sm font-bold text-slate-600">
                                <div class="w-6 h-6 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                {{ $f }}
                            </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('auth.register', ['role' => 'proprietaire']) }}" class="block w-full text-center py-5 rounded-3xl border-2 border-slate-100 text-slate-900 text-xs font-black uppercase tracking-[.2em] hover:bg-slate-50 hover:border-slate-200 transition-all">
                            Commencer maintenant
                        </a>
                    </div>
                </div>

                {{-- PREMIUM CARD --}}
                <div class="reveal delay-200 group h-full relative">
                    {{-- Glow Effect --}}
                    <div class="absolute inset-0 bg-indigo-500/20 blur-[100px] -z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <div class="h-full bg-slate-900 rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl shadow-indigo-500/10 flex flex-col relative overflow-hidden">
                        {{-- Popular Ribbon --}}
                        <div class="absolute top-8 right-8">
                            <span class="px-4 py-1.5 rounded-full bg-indigo-500 text-white text-[9px] font-black uppercase tracking-widest shadow-lg shadow-indigo-500/50">Plus Populaire</span>
                        </div>

                        <div class="mb-10 text-white">
                            <span class="inline-flex px-4 py-2 rounded-xl bg-indigo-500/10 text-indigo-400 text-[10px] font-black uppercase tracking-widest mb-6">Success</span>
                            <h3 class="text-3xl font-black mb-2">Premium</h3>
                            <p class="text-sm text-slate-400 font-medium">Pour ceux qui veulent des résultats rapides.</p>
                        </div>

                        <div class="flex items-baseline gap-2 mb-10 text-white">
                            <span class="text-6xl font-black font-display text-transparent bg-clip-text bg-gradient-to-br from-white to-slate-400">{{ $plans['proprietaire']['premium']['price'] }}</span>
                            <span class="text-xl font-bold text-indigo-400">DH</span>
                            <span class="text-sm font-semibold text-slate-500">/mois</span>
                        </div>

                        <ul class="space-y-5 mb-12 flex-1">
                            @foreach($plans['proprietaire']['premium']['features'] as $f)
                            <li class="flex items-center gap-4 text-sm font-bold text-indigo-100 text-white">
                                <div class="w-6 h-6 rounded-lg bg-indigo-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-indigo-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                {{ $f }}
                            </li>
                            @endforeach
                        </ul>

                        @auth
                            @if(auth()->user()->role === 'proprietaire')
                                <a href="{{ route('subscription.upgrade') }}" class="block w-full text-center py-5 rounded-3xl bg-indigo-600 text-white text-xs font-black uppercase tracking-[.25em] shadow-2xl shadow-indigo-600/40 hover:bg-indigo-700 hover:scale-[1.02] active:scale-[0.98] transition-all">
                                    Devenir Premium →
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <div class="py-5 bg-white/10 rounded-3xl text-center text-white/50 text-[10px] font-black uppercase tracking-widest border border-white/5">Accès Administrateur</div>
                            @else
                                <div class="py-5 bg-white/10 rounded-3xl text-center text-white/50 text-[10px] font-black uppercase tracking-widest border border-white/5">Réservé aux Propriétaires</div>
                            @endif
                        @else
                            <a href="{{ route('auth.register', ['role' => 'proprietaire']) }}" class="block w-full text-center py-5 rounded-3xl bg-indigo-600 text-white text-xs font-black uppercase tracking-[.25em] shadow-2xl shadow-indigo-600/40 hover:bg-indigo-700 transition-all">
                                S'inscrire & Passer Premium
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- SEMSAR PANEL --}}
        <div id="panel-semsar" class="tab-panel hidden opacity-0 transition-all duration-500">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                
                {{-- FREE CARD --}}
                <div class="group h-full">
                    <div class="h-full bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-slate-200 transition-all duration-500 flex flex-col">
                        <div class="mb-10">
                            <span class="inline-flex px-4 py-2 rounded-xl bg-slate-50 text-slate-500 text-[10px] font-black uppercase tracking-widest mb-6">Freelancer</span>
                            <h3 class="text-3xl font-black text-slate-900 mb-2">Gratuit</h3>
                            <p class="text-sm text-slate-500 font-medium">Pour les semsars débutant sur Rifliving.</p>
                        </div>

                        <div class="flex items-baseline gap-2 mb-10">
                            <span class="text-6xl font-black font-display text-slate-900">0</span>
                            <span class="text-xl font-bold text-slate-400">DH</span>
                            <span class="text-sm font-semibold text-slate-400">/à vie</span>
                        </div>

                        <ul class="space-y-5 mb-12 flex-1">
                            @foreach($plans['semsar']['gratuit']['features'] as $f)
                            <li class="flex items-center gap-4 text-sm font-bold text-slate-600">
                                <div class="w-6 h-6 rounded-lg bg-slate-100 text-slate-400 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                {{ $f }}
                            </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('auth.register', ['role' => 'semsar']) }}" class="block w-full text-center py-5 rounded-3xl border-2 border-slate-100 text-slate-900 text-xs font-black uppercase tracking-[.2em] hover:bg-slate-50 transition-all">
                            Créer mon profil
                        </a>
                    </div>
                </div>

                {{-- PRO CARD --}}
                <div class="group h-full relative">
                    {{-- Glow Effect --}}
                    <div class="absolute inset-0 bg-purple-500/20 blur-[100px] -z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <div class="h-full bg-slate-900 rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl shadow-purple-500/10 flex flex-col relative overflow-hidden">
                        <div class="absolute top-8 right-8">
                            <span class="px-4 py-1.5 rounded-full bg-purple-500 text-white text-[9px] font-black uppercase tracking-widest shadow-lg shadow-purple-500/50">Partenaire Idéal</span>
                        </div>

                        <div class="mb-10 text-white">
                            <span class="inline-flex px-4 py-2 rounded-xl bg-purple-500/10 text-purple-400 text-[10px] font-black uppercase tracking-widest mb-6">Expertise</span>
                            <h3 class="text-3xl font-black mb-2">Pro</h3>
                            <p class="text-sm text-slate-400 font-medium">L'outil indispensable pour les professionnels.</p>
                        </div>

                        <div class="flex items-baseline gap-2 mb-10 text-white">
                            <span class="text-6xl font-black font-display text-transparent bg-clip-text bg-gradient-to-br from-white to-slate-400">{{ $plans['semsar']['pro']['price'] }}</span>
                            <span class="text-xl font-bold text-purple-400">DH</span>
                            <span class="text-sm font-semibold text-slate-500">/mois</span>
                        </div>

                        <ul class="space-y-5 mb-12 flex-1">
                            @foreach($plans['semsar']['pro']['features'] as $f)
                            <li class="flex items-center gap-4 text-sm font-bold text-white">
                                <div class="w-6 h-6 rounded-lg bg-purple-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-purple-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                {{ $f }}
                            </li>
                            @endforeach
                        </ul>

                        @auth
                            @if(auth()->user()->role === 'semsar')
                                <a href="{{ route('subscription.upgrade') }}" class="block w-full text-center py-5 rounded-3xl bg-purple-600 text-white text-xs font-black uppercase tracking-[.25em] shadow-2xl shadow-purple-600/40 hover:bg-purple-700 hover:scale-[1.02] active:scale-[0.98] transition-all">
                                    Devenir Pro →
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <div class="py-5 bg-white/10 rounded-3xl text-center text-white/50 text-[10px] font-black uppercase tracking-widest border border-white/5">Accès Administrateur</div>
                            @else
                                <div class="py-5 bg-white/10 rounded-3xl text-center text-white/50 text-[10px] font-black uppercase tracking-widest border border-white/5">Réservé aux Semsars</div>
                            @endif
                        @else
                            <a href="{{ route('auth.register', ['role' => 'semsar']) }}" class="block w-full text-center py-5 rounded-3xl bg-purple-600 text-white text-xs font-black uppercase tracking-[.25em] shadow-2xl shadow-purple-600/40 hover:bg-purple-700 transition-all">
                                S'inscrire & Devenir Pro
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="reveal mt-32 max-w-4xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black font-display text-slate-900 tracking-tight">Questions fréquentes</h2>
                <div class="w-12 h-1.5 bg-indigo-600 rounded-full mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @php
                    $faqs = [
                        ['q' => 'Comment l\'activation se passe ?', 'a' => 'C\'est simple ! Après choix de votre plan, vous envoyez par formulaire votre justificatif de virement, espèce ou chèque. Nos administrateurs valident votre compte sous 24h.'],
                        ['q' => 'Zéro engagement ?', 'a' => 'Absolument. Vous pouvez annuler votre renouvellement à tout moment depuis votre dashboard personnel. Aucun frais caché.'],
                        ['q' => 'Et si mon plan expire ?', 'a' => 'Pas d\'inquiétude. Votre compte repasse automatiquement en plan gratuit. Vos annonces ne sont pas supprimées mais certaines fonctions avancées seront limitées.'],
                        ['q' => 'Support disponible ?', 'a' => 'Les membres payants bénéficient d\'un support prioritaire via un canal WhatsApp dédié pour Al Hoceima et Nador.'],
                    ];
                @endphp
                @foreach($faqs as $item)
                <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100/60 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all group">
                    <h4 class="text-sm font-black text-slate-900 mb-2 flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full"></span>
                        {{ $item['q'] }}
                    </h4>
                    <p class="text-xs font-semibold text-slate-500 leading-relaxed">{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    function switchTab(role) {
        const toggleBg = document.getElementById('toggle-bg');
        const btnProprietaire = document.getElementById('btn-proprietaire');
        const btnSemsar = document.getElementById('btn-semsar');
        const panelProprietaire = document.getElementById('panel-proprietaire');
        const panelSemsar = document.getElementById('panel-semsar');

        if (role === 'proprietaire') {
            toggleBg.style.left = '6px';
            btnProprietaire.classList.replace('text-slate-400', 'text-white');
            btnSemsar.classList.replace('text-white', 'text-slate-400');
            
            panelProprietaire.classList.remove('hidden');
            setTimeout(() => panelProprietaire.classList.replace('opacity-0', 'opacity-100'), 10);
            panelSemsar.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => panelSemsar.classList.add('hidden'), 500);
        } else {
            toggleBg.style.left = 'calc(50% - 1.5px)';
            btnProprietaire.classList.replace('text-white', 'text-slate-400');
            btnSemsar.classList.replace('text-slate-400', 'text-white');
            
            panelSemsar.classList.remove('hidden');
            setTimeout(() => panelSemsar.classList.replace('opacity-0', 'opacity-100'), 10);
            panelProprietaire.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => panelProprietaire.classList.add('hidden'), 500);
        }
    }

    // Initialize width on load to avoid jump
    document.addEventListener('DOMContentLoaded', () => {
        const rect = document.getElementById('btn-proprietaire').getBoundingClientRect();
        document.getElementById('toggle-bg').style.width = (rect.width) + 'px';
    });
</script>
@endpush

@endsection
