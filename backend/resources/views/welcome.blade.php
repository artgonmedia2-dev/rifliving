@extends('layouts.frontend')

@section('title', 'Trouvez votre bien d\'exception dans le Rif')

@section('content')

{{-- ════════════════════════════════ ULTRA PREMIUM HERO ════════════════════════════════ --}}
@push('styles')
<style>
    /* ── Hero Design System ─────────────────────────────── */
    .hero-premium {
        position: relative;
        overflow: hidden;
        min-height: calc(100vh - var(--rl-nav-height, 72px));
        display: flex;
        align-items: center;
        background: linear-gradient(168deg, #f8faff 0%, #eef2ff 30%, #e8ecff 60%, #f3f0ff 100%);
    }

    /* ── Architectural Blueprint SVG Animation ─────────── */
    .hero-architecture {
        position: absolute;
        inset: 0;
        z-index: 0;
        opacity: 0.04;
        pointer-events: none;
    }
    .hero-architecture svg {
        width: 100%;
        height: 100%;
    }
    .arch-line {
        stroke: var(--rl-primary, #4f46e5);
        stroke-width: 1;
        fill: none;
        stroke-dasharray: 800;
        stroke-dashoffset: 800;
        animation: archDraw 6s cubic-bezier(.4,0,.2,1) forwards;
    }
    .arch-line:nth-child(2) { animation-delay: .5s; stroke-dasharray: 600; stroke-dashoffset: 600; }
    .arch-line:nth-child(3) { animation-delay: 1s; stroke-dasharray: 500; stroke-dashoffset: 500; }
    .arch-line:nth-child(4) { animation-delay: 1.5s; stroke-dasharray: 700; stroke-dashoffset: 700; }
    .arch-line:nth-child(5) { animation-delay: 2s; stroke-dasharray: 400; stroke-dashoffset: 400; }
    .arch-line:nth-child(6) { animation-delay: 2.5s; stroke-dasharray: 550; stroke-dashoffset: 550; }
    .arch-line:nth-child(7) { animation-delay: 3s; stroke-dasharray: 650; stroke-dashoffset: 650; }
    @keyframes archDraw { to { stroke-dashoffset: 0; } }

    /* ── Ambient Light Orbs ─────────────────────────────── */
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        will-change: transform;
        animation: orbFloat 14s ease-in-out infinite;
    }
    .hero-orb--1 { width: 600px; height: 600px; background: rgba(99,102,241,.15); top: -15%; right: -10%; animation-delay: 0s; }
    .hero-orb--2 { width: 450px; height: 450px; background: rgba(139,92,246,.10); bottom: -10%; left: -5%; animation-delay: -4s; }
    .hero-orb--3 { width: 300px; height: 300px; background: rgba(59,130,246,.08); top: 40%; left: 35%; animation-delay: -8s; }
    @keyframes orbFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(20px, -30px) scale(1.05); }
        66% { transform: translate(-15px, 20px) scale(.95); }
    }

    /* ── Grid Pattern (subtle) ──────────────────────────── */
    .hero-grid {
        position: absolute;
        inset: 0;
        z-index: 0;
        opacity: 0.025;
        background-image:
            linear-gradient(rgba(79,70,229,.4) 1px, transparent 1px),
            linear-gradient(90deg, rgba(79,70,229,.4) 1px, transparent 1px);
        background-size: 64px 64px;
        mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black, transparent);
        -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black, transparent);
    }

    /* ── Typewriter Effect ──────────────────────────────── */
    .typewriter-text {
        display: inline;
        background: linear-gradient(135deg, var(--rl-primary, #4f46e5), #818cf8, #a78bfa);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% 200%;
        animation: gradientShift 4s ease infinite;
    }
    .typewriter-cursor {
        display: inline-block;
        width: 3px;
        height: .85em;
        background: var(--rl-primary, #4f46e5);
        margin-left: 4px;
        vertical-align: text-bottom;
        border-radius: 2px;
        animation: cursorBlink 1s step-end infinite;
    }
    @keyframes cursorBlink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    @keyframes gradientShift { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }

    /* ── Glassmorphism Floating Cards ───────────────────── */
    .glass-card {
        background: rgba(255,255,255,.55);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,.7);
        border-radius: 24px;
        box-shadow:
            0 8px 32px rgba(79,70,229,.08),
            0 2px 8px rgba(0,0,0,.04),
            inset 0 1px 0 rgba(255,255,255,.8);
        will-change: transform;
    }

    /* ── Floating Panel Animations ──────────────────────── */
    .hero-float-1 { animation: heroFloat1 7s ease-in-out infinite; }
    .hero-float-2 { animation: heroFloat2 9s ease-in-out infinite; }
    .hero-float-3 { animation: heroFloat3 11s ease-in-out infinite; }
    @keyframes heroFloat1 { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-16px) rotate(1deg); } }
    @keyframes heroFloat2 { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-12px) rotate(-1.5deg); } }
    @keyframes heroFloat3 { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(.5deg); } }

    /* ── CTA Glow ───────────────────────────────────────── */
    .cta-glow {
        position: relative;
        overflow: hidden;
        transition: all .4s cubic-bezier(.16,1,.3,1);
    }
    .cta-glow::before {
        content: '';
        position: absolute;
        inset: -2px;
        border-radius: inherit;
        background: linear-gradient(135deg, #4f46e5, #818cf8, #a78bfa, #4f46e5);
        background-size: 300% 300%;
        animation: ctaGlow 3s ease infinite;
        opacity: 0;
        z-index: -1;
        transition: opacity .4s ease;
    }
    .cta-glow:hover::before { opacity: 1; }
    .cta-glow:hover { transform: translateY(-2px) scale(1.02); box-shadow: 0 16px 48px rgba(79,70,229,.3); }
    @keyframes ctaGlow { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }

    /* ── Stats Pill ──────────────────────────────────────── */
    .stat-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 100px;
        background: rgba(255,255,255,.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,.5);
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    /* ── Entrance Stagger ───────────────────────────────── */
    .hero-enter { opacity: 0; transform: translateY(36px); animation: heroEnter .9s cubic-bezier(.16,1,.3,1) forwards; }
    .hero-enter-d1 { animation-delay: .15s; }
    .hero-enter-d2 { animation-delay: .3s; }
    .hero-enter-d3 { animation-delay: .45s; }
    .hero-enter-d4 { animation-delay: .6s; }
    .hero-enter-d5 { animation-delay: .75s; }
    .hero-enter-d6 { animation-delay: .9s; }
    @keyframes heroEnter { to { opacity: 1; transform: translateY(0); } }

    /* ── Right Visual Entrance (slide + fade) ───────────── */
    .hero-visual-enter { opacity: 0; transform: translateX(60px) scale(.95); animation: heroVisualIn 1.2s cubic-bezier(.16,1,.3,1) .5s forwards; }
    @keyframes heroVisualIn { to { opacity: 1; transform: translateX(0) scale(1); } }

    /* ── Property Image Shimmer ──────────────────────────── */
    .img-shimmer {
        position: relative;
        overflow: hidden;
    }
    .img-shimmer::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, transparent 25%, rgba(255,255,255,.15) 50%, transparent 75%);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    }
    @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }

    /* ── Responsive Overrides ────────────────────────────── */
    @media (max-width: 1023px) {
        .hero-right-panel { display: none; }
        .hero-premium { min-height: auto; padding-top: 48px; padding-bottom: 48px; }
    }
    @media (min-width: 1024px) {
        .hero-premium { min-height: calc(100vh - var(--rl-nav-height, 72px)); }
    }
</style>
@endpush

<section class="hero-premium" id="hero-section">

    {{-- Layer 0: Architecture Blueprint SVG --}}
    <div class="hero-architecture" aria-hidden="true">
        <svg viewBox="0 0 1440 800" preserveAspectRatio="none">
            {{-- Building silhouette lines --}}
            <path class="arch-line" d="M200 800 L200 350 L350 250 L500 350 L500 800"/>
            <path class="arch-line" d="M600 800 L600 300 L650 260 L700 300 L700 800"/>
            <path class="arch-line" d="M800 800 L800 200 L900 200 L900 800"/>
            <path class="arch-line" d="M950 800 L950 380 L1050 320 L1150 380 L1150 800"/>
            <path class="arch-line" d="M100 800 L100 500 L150 460 L200 500"/>
            {{-- Window grids --}}
            <path class="arch-line" d="M250 400 L250 500 M300 400 L300 500 M350 400 L350 500 M400 400 L400 500 M450 400 L450 500"/>
            <path class="arch-line" d="M850 300 L850 700 M830 350 L870 350 M830 450 L870 450 M830 550 L870 550 M830 650 L870 650"/>
        </svg>
    </div>

    {{-- Layer 1: Ambient Orbs --}}
    <div class="hero-orb hero-orb--1" aria-hidden="true"></div>
    <div class="hero-orb hero-orb--2" aria-hidden="true"></div>
    <div class="hero-orb hero-orb--3" aria-hidden="true"></div>

    {{-- Layer 2: Grid Pattern --}}
    <div class="hero-grid" aria-hidden="true"></div>

    {{-- Layer 3: Main Content --}}
    <div class="w-full max-w-7xl mx-auto px-5 sm:px-8 relative z-10 py-16 sm:py-20 lg:py-0">
        <div class="flex flex-col lg:flex-row items-center lg:items-center gap-12 lg:gap-16">

            {{-- ════ LEFT: Text Content ════ --}}
            <div class="flex-1 space-y-8 text-center lg:text-left max-w-2xl lg:max-w-none">

                {{-- Status Badge --}}
                <div class="hero-enter inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full glass-card">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[.2em] text-slate-600">Plateforme N°1 dans le Rif</span>
                </div>

                {{-- Typewriter Headline --}}
                <h1 class="hero-enter hero-enter-d1 text-[2.75rem] sm:text-6xl md:text-7xl lg:text-[5.2rem] font-black font-display tracking-[-0.04em] leading-[.92]">
                    <span class="text-slate-900">Trouvez votre</span><br/>
                    <span class="typewriter-text" id="typewriter-target"></span><span class="typewriter-cursor"></span>
                </h1>

                {{-- Subheadline --}}
                <p class="hero-enter hero-enter-d2 text-base sm:text-lg md:text-xl text-slate-500 font-medium max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Villas, appartements et terrains à <span class="font-bold text-slate-700">Nador</span>, <span class="font-bold text-slate-700">Al Hoceima</span> et dans tout le <span class="font-bold text-slate-700">Rif</span> — sélectionnés, vérifiés, digitalisés.
                </p>

                {{-- Search Bar --}}
                <div class="hero-enter hero-enter-d3 max-w-2xl mx-auto lg:mx-0">
                    <form action="{{ route('client.search') }}" method="GET">
                        <div class="flex flex-col sm:flex-row items-stretch gap-3 p-2.5 glass-card !rounded-2xl sm:!rounded-full hover:shadow-xl hover:shadow-indigo-100/60 transition-all duration-500">
                            <div class="flex-1 flex items-center gap-3 px-5 py-3 sm:py-0">
                                <svg class="w-5 h-5 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="q" id="hero-search" placeholder="Ville, quartier, type de bien..." class="w-full bg-transparent border-none focus:ring-0 text-sm sm:text-base text-slate-800 font-semibold placeholder-slate-400">
                            </div>
                            <div class="hidden sm:block w-px bg-slate-200/60 my-2.5"></div>
                            <div class="flex items-center px-5 py-3 sm:py-0">
                                <select name="type" class="bg-transparent border-none focus:ring-0 text-sm font-bold text-slate-700 w-full sm:w-auto cursor-pointer">
                                    <option value="">Tout</option>
                                    <option value="vente">Acheter</option>
                                    <option value="location">Louer</option>
                                </select>
                            </div>
                            <button type="submit" class="cta-glow bg-indigo-600 text-white px-8 py-4 rounded-xl sm:rounded-full text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-300/40 whitespace-nowrap">
                                Rechercher
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Stat Pills --}}
                <div class="hero-enter hero-enter-d4 flex flex-wrap justify-center lg:justify-start gap-3 pt-2">
                    <div class="stat-pill">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>{{ ($stats['listings_count'] ?? 0) + 150 }}+ Biens</span>
                    </div>
                    <div class="stat-pill">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>100% Vérifiés</span>
                    </div>
                    <div class="stat-pill">
                        <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ ($stats['cities_count'] ?? 0) + 8 }}+ Villes</span>
                    </div>
                </div>
            </div>

            {{-- ════ RIGHT: Visual Composition ════ --}}
            <div class="hero-right-panel flex-1 relative hero-visual-enter" style="min-height:520px;">

                {{-- Main Property Showcase --}}
                <div class="hero-float-1 glass-card p-3 absolute top-0 right-0 w-[340px] z-20" style="transform-origin:center center;">
                    <div class="rounded-[18px] overflow-hidden img-shimmer" style="height:200px;">
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=700&q=80"
                             alt="Villa Premium"
                             class="w-full h-full object-cover"
                             loading="eager">
                    </div>
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold uppercase tracking-[.15em] text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Villa Premium</span>
                            <span class="text-[10px] font-bold text-emerald-600 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812z"/></svg>
                                Vérifié
                            </span>
                        </div>
                        <h4 class="text-base font-black text-slate-900">Villa Moderne Nador</h4>
                        <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold">
                            <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            Nador, Rif
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-lg font-black text-slate-900 font-display">2 450 000 <span class="text-sm font-bold text-slate-500">DH</span></span>
                            <div class="flex gap-2">
                                <span class="text-[10px] font-bold text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg">4 Ch.</span>
                                <span class="text-[10px] font-bold text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg">320 m²</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Secondary Property Card --}}
                <div class="hero-float-2 glass-card p-3 absolute bottom-20 left-0 w-[280px] z-10">
                    <div class="rounded-[18px] overflow-hidden img-shimmer" style="height:140px;">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=600&q=80"
                             alt="Appartement Moderne"
                             class="w-full h-full object-cover"
                             loading="lazy">
                    </div>
                    <div class="p-3.5 space-y-1.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-[.15em] text-violet-600 bg-violet-50 px-2.5 py-0.5 rounded-full">Appartement</span>
                        <h4 class="text-sm font-black text-slate-900">Résidence Al Hoceima</h4>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-slate-900 font-display">890 000 DH</span>
                            <span class="text-[10px] font-bold text-slate-400">3 Ch. · 120 m²</span>
                        </div>
                    </div>
                </div>

                {{-- Floating Agent Status Card --}}
                <div class="hero-float-3 glass-card absolute top-[55%] right-[-20px] z-30 px-4 py-3 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-[.15em] text-slate-500">Semsar Pro</div>
                        <div class="text-sm font-black text-slate-900">En ligne · Disponible</div>
                    </div>
                    <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full shadow-md shadow-emerald-200"></span>
                </div>

                {{-- Floating Analytics Mini --}}
                <div class="hero-float-2 glass-card absolute bottom-0 right-10 z-20 px-5 py-4" style="animation-delay:-3s;">
                    <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-slate-500 mb-2">Performance</div>
                    <div class="flex items-end gap-1.5 h-10">
                        <div class="w-2 bg-indigo-200 rounded-full" style="height:40%"></div>
                        <div class="w-2 bg-indigo-300 rounded-full" style="height:60%"></div>
                        <div class="w-2 bg-indigo-400 rounded-full" style="height:45%"></div>
                        <div class="w-2 bg-indigo-500 rounded-full" style="height:80%"></div>
                        <div class="w-2 bg-indigo-600 rounded-full" style="height:100%"></div>
                        <div class="w-2 bg-violet-500 rounded-full" style="height:70%"></div>
                        <div class="w-2 bg-violet-400 rounded-full" style="height:90%"></div>
                    </div>
                    <div class="flex items-center gap-1.5 mt-2">
                        <svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/></svg>
                        <span class="text-[11px] font-black text-emerald-600">+24%</span>
                        <span class="text-[10px] font-semibold text-slate-400">ce mois</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Typewriter Engine ──────────────────────────────── --}}
@push('scripts')
<script>
(function() {
    const phrases = [
        "bien d'exception",
        "villa de rêve",
        "investissement idéal",
        "appartement vérifié",
        "terrain stratégique"
    ];
    const target = document.getElementById('typewriter-target');
    if (!target) return;

    let phraseIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typeSpeed = 80;
    const deleteSpeed = 40;
    const pauseAfterType = 2400;
    const pauseAfterDelete = 400;

    function tick() {
        const current = phrases[phraseIndex];

        if (!isDeleting) {
            target.textContent = current.substring(0, charIndex + 1);
            charIndex++;
            if (charIndex === current.length) {
                isDeleting = true;
                setTimeout(tick, pauseAfterType);
                return;
            }
            setTimeout(tick, typeSpeed + Math.random() * 40);
        } else {
            target.textContent = current.substring(0, charIndex - 1);
            charIndex--;
            if (charIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                setTimeout(tick, pauseAfterDelete);
                return;
            }
            setTimeout(tick, deleteSpeed);
        }
    }

    // Start after entrance animation
    setTimeout(tick, 900);
})();
</script>
@endpush

{{-- ════════════════════════════════ STATS STRIP ════════════════════════════════ --}}
<section class="py-16 sm:py-20 bg-white border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 sm:gap-12">
            @php
                $statItems = [
                    ['value' => ($stats['listings_count'] + 150) . '+', 'label' => 'Annonces Vérifiées', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    ['value' => ($stats['semsars_count'] + 45) . '+', 'label' => 'Semsars Certifiés', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['value' => '100%', 'label' => 'Digital & Sécurisé', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['value' => ($stats['cities_count'] + 8) . '+', 'label' => 'Villes Couvertes', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
                ];
            @endphp
            @foreach($statItems as $i => $stat)
                <div class="reveal text-center group" style="transition-delay:{{ $i * 100 }}ms">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                    </div>
                    <div class="text-3xl sm:text-4xl font-black font-display text-slate-900 tracking-tight">{{ $stat['value'] }}</div>
                    <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-slate-400 mt-1">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════ FEATURED ════════════════════════════════ --}}
<section class="py-24 sm:py-32 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-14 sm:mb-20">
            <div class="space-y-3">
                <span class="text-[11px] font-extrabold uppercase tracking-[.25em] text-indigo-600">Sélection Exclusive</span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black font-display text-slate-900 tracking-tight">Dernières Opportunités</h2>
            </div>
            <a href="{{ route('client.search') }}" class="group inline-flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 hover:text-indigo-600 transition-colors shrink-0">
                Tout Voir
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        @if($featuredListings->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($featuredListings as $i => $listing)
                    <div class="reveal group" style="transition-delay:{{ $i * 100 }}ms">
                        <a href="{{ route('client.listings.show', $listing->id) }}" class="block bg-white rounded-3xl border border-slate-100 overflow-hidden hover:shadow-2xl hover:shadow-indigo-100/60 hover:-translate-y-1 transition-all duration-500">
                            {{-- Image --}}
                            <div class="relative h-56 sm:h-64 overflow-hidden">
                                <img src="{{ $listing->photos ? Storage::url($listing->photos[0]) : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80' }}"
                                     alt="{{ $listing->title }}"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                     loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                {{-- Badge top-left --}}
                                <div class="absolute top-4 left-4 flex gap-2">
                                    <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-lg text-[10px] font-extrabold uppercase tracking-widest text-indigo-600 shadow-sm">{{ $listing->type }}</span>
                                    @if($listing->is_featured)
                                        <span class="px-3 py-1.5 bg-amber-400 rounded-lg text-[10px] font-extrabold uppercase tracking-widest text-amber-900 shadow-sm">★ Premium</span>
                                    @endif
                                </div>
                                {{-- Price --}}
                                <div class="absolute bottom-4 right-4">
                                    <span class="px-4 py-2 bg-slate-900/80 backdrop-blur text-white rounded-xl text-sm font-black shadow-lg">{{ number_format($listing->price, 0, ',', ' ') }} DH</span>
                                </div>
                            </div>
                            {{-- Content --}}
                            <div class="p-6 sm:p-7">
                                <h4 class="text-lg font-black text-slate-900 mb-2 truncate group-hover:text-indigo-600 transition-colors">{{ $listing->title }}</h4>
                                <p class="text-slate-500 font-semibold text-sm flex items-center gap-2 mb-5">
                                    <svg class="w-4 h-4 text-indigo-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $listing->city }}{{ $listing->district ? ' — '.$listing->district : '' }}
                                </p>
                                
                                {{-- Semsar Pro Badge --}}
                                @php $semsar = $listing->primarySemsar; @endphp
                                @if($semsar && $semsar->isProSemsar())
                                    <div class="mb-4 flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                        </div>
                                        <span class="text-[10px] font-black text-purple-600 uppercase tracking-widest">Semsar Pro ✓</span>
                                    </div>
                                @endif
                                {{-- Details chips --}}
                                <div class="flex flex-wrap gap-2">
                                    @if($listing->rooms)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 rounded-lg text-[10px] font-bold text-slate-500">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            {{ $listing->rooms }} Ch.
                                        </span>
                                    @endif
                                    @if($listing->surface)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 rounded-lg text-[10px] font-bold text-slate-500">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                            {{ $listing->surface }} m²
                                        </span>
                                    @endif
                                    @if($listing->category)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 rounded-lg text-[10px] font-bold text-indigo-500">{{ $listing->category }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="reveal text-center py-24 bg-white rounded-[2.5rem] border-2 border-dashed border-slate-200">
                <div class="w-20 h-20 bg-indigo-50 rounded-3xl flex items-center justify-center mx-auto mb-8 text-indigo-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="text-2xl sm:text-3xl font-black font-display text-slate-900 mb-3">Les annonces arrivent bientôt</h4>
                <p class="text-slate-500 font-medium max-w-md mx-auto mb-8">Nos agents semsars préparent actuellement des offres exclusives pour vous.</p>
                <a href="{{ route('auth.register') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-2xl text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/50 hover:bg-indigo-700 active:scale-[.97] transition-all">
                    Publier une annonce
                </a>
            </div>
        @endif
    </div>
</section>

{{-- ════════════════════════════════ SERVICES / WHY ════════════════════════════════ --}}
<section id="services" class="py-24 sm:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            {{-- Left: image composition --}}
            <div class="reveal relative order-2 lg:order-1">
                <div class="absolute -top-8 -left-8 w-40 h-40 bg-indigo-100 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-blue-100 rounded-full blur-3xl"></div>

                <div class="relative grid grid-cols-12 gap-4">
                    {{-- Main image --}}
                    <div class="col-span-8 rounded-3xl overflow-hidden shadow-2xl shadow-slate-200">
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80" alt="Modern Villa" class="w-full h-80 sm:h-96 object-cover" loading="lazy">
                    </div>
                    {{-- Side image --}}
                    <div class="col-span-4 flex flex-col gap-4">
                        <div class="flex-1 rounded-3xl overflow-hidden shadow-xl">
                            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=400&q=80" alt="Interior" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="bg-indigo-600 rounded-3xl p-5 flex flex-col items-center justify-center text-white shadow-xl shadow-indigo-200">
                            <span class="text-2xl sm:text-3xl font-black font-display">98%</span>
                            <span class="text-[9px] font-extrabold uppercase tracking-[.2em] mt-1 text-indigo-200">Satisfaction</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: text --}}
            <div class="reveal delay-200 space-y-10 order-1 lg:order-2">
                <div class="space-y-4">
                    <span class="text-[11px] font-extrabold uppercase tracking-[.25em] text-indigo-600">Pourquoi Rifliving</span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black font-display text-slate-900 tracking-tight leading-[1.1]">
                        L'immobilier du Rif,<br/><span class="text-gradient">enfin digitalisé</span>
                    </h2>
                    <p class="text-slate-500 font-medium leading-relaxed">Nous connectons les semsars professionnels et les clients exigeants avec une expérience digitale transparente et moderne.</p>
                </div>

                <div class="space-y-8">
                    @php
                        $advantages = [
                            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Annonces Certifiées', 'desc' => 'Chaque bien est vérifié par nos administrateurs. Photos authentiques, prix réels, semsars de confiance.', 'color' => 'indigo'],
                            ['icon' => 'M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Chat en Temps Réel', 'desc' => 'Contactez directement les semsars, posez vos questions et planifiez des visites en un clic.', 'color' => 'emerald'],
                            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Rapide & Efficace', 'desc' => 'Fini les intermédiaires inutiles. Votre dashboard personnel gère visites, messages et historique.', 'color' => 'amber'],
                        ];
                    @endphp
                    @foreach($advantages as $adv)
                        <div class="flex gap-5 group">
                            <div class="w-12 h-12 rounded-2xl bg-{{ $adv['color'] }}-50 flex items-center justify-center text-{{ $adv['color'] }}-500 shrink-0 group-hover:bg-{{ $adv['color'] }}-500 group-hover:text-white transition-all duration-300 shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $adv['icon'] }}"/></svg>
                            </div>
                            <div>
                                <h4 class="text-base font-black text-slate-900 mb-1">{{ $adv['title'] }}</h4>
                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ $adv['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('client.search') }}" class="inline-flex items-center gap-2 bg-slate-900 text-white px-8 py-4 rounded-2xl text-xs font-extrabold uppercase tracking-widest shadow-xl hover:bg-slate-800 active:scale-[.97] transition-all">
                    Explorer les Biens
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════ HOW IT WORKS ════════════════════════════════ --}}
<section class="py-24 sm:py-32 bg-slate-50/60">
    <div class="max-w-5xl mx-auto px-5 sm:px-8">
        <div class="reveal text-center mb-16 sm:mb-20 space-y-4">
            <span class="text-[11px] font-extrabold uppercase tracking-[.25em] text-indigo-600">Comment ça marche</span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-black font-display text-slate-900 tracking-tight">Simple comme 1-2-3</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10">
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Explorez', 'desc' => 'Parcourez nos annonces vérifiées avec des filtres puissants par ville, type et budget.', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                    ['num' => '02', 'title' => 'Contactez', 'desc' => 'Discutez directement avec les semsars certifiés via notre chat intégré et sécurisé.', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                    ['num' => '03', 'title' => 'Visitez', 'desc' => 'Planifiez vos visites, gérez vos rendez-vous et trouvez votre bien d\'exception.', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ];
            @endphp
            @foreach($steps as $i => $step)
                <div class="reveal text-center group" style="transition-delay:{{ $i * 150 }}ms">
                    <div class="relative mx-auto w-20 h-20 mb-8">
                        <div class="absolute inset-0 bg-indigo-100 rounded-3xl rotate-6 group-hover:rotate-12 transition-transform duration-500"></div>
                        <div class="relative w-full h-full bg-white rounded-3xl shadow-lg flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/></svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-indigo-600 text-white text-[10px] font-black rounded-full flex items-center justify-center shadow-md">{{ $step['num'] }}</span>
                    </div>
                    <h4 class="text-lg font-black font-display text-slate-900 mb-2">{{ $step['title'] }}</h4>
                    <p class="text-sm text-slate-500 font-medium leading-relaxed max-w-xs mx-auto">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════ CTA PRO ════════════════════════════════ --}}
<section id="pro" class="py-16 sm:py-20 px-5 sm:px-8">
    <div class="reveal max-w-7xl mx-auto rounded-[2.5rem] sm:rounded-[3.5rem] bg-slate-900 overflow-hidden relative">
        {{-- BG blobs --}}
        <div class="absolute top-0 right-0 w-80 h-80 bg-indigo-500/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -ml-20 -mb-20"></div>
        {{-- Dots --}}
        <div class="absolute inset-0 opacity-[.04]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:24px 24px;"></div>

        <div class="relative z-10 px-6 py-16 sm:px-12 sm:py-20 md:px-20 md:py-24 flex flex-col items-center text-center">
            <span class="text-[10px] font-extrabold uppercase tracking-[.35em] text-indigo-400 mb-6">Professionnels de l'Immobilier</span>
            <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black font-display text-white tracking-tighter leading-tight max-w-3xl mb-6">
                Propulsez votre<br/><span class="text-indigo-400">activité dans le Rif</span>
            </h2>
            <p class="text-slate-400 font-medium text-base sm:text-lg max-w-xl mb-10 leading-relaxed">
                Inscrivez-vous en tant que Semsar Pro, faites vérifier votre profil et recevez des prospects qualifiés dès aujourd'hui.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('auth.register', ['role' => 'semsar']) }}" class="bg-indigo-600 text-white px-8 sm:px-10 py-4 sm:py-5 rounded-2xl text-xs font-extrabold uppercase tracking-widest shadow-2xl shadow-indigo-500/30 hover:bg-indigo-700 active:scale-[.97] transition-all">
                    Devenir Semsar Pro
                </a>
                <a href="#services" class="bg-white/10 text-white border border-white/20 backdrop-blur px-8 sm:px-10 py-4 sm:py-5 rounded-2xl text-xs font-extrabold uppercase tracking-widest hover:bg-white/20 transition-all">
                    En savoir plus
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
