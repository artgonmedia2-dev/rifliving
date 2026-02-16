@php
    $role = auth()->user()->role;
    
    $adminMenu = [
        ['label' => 'Tableau de bord', 'route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Business Intelligence', 'route' => 'admin.analytics.index', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['label' => 'Gestion des Leads', 'route' => 'admin.leads.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['label' => 'Recommandations', 'route' => 'admin.recommendations.index', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
        ['label' => 'Utilisateurs', 'route' => 'admin.users.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['label' => 'Annonces', 'route' => 'admin.listings.index', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        ['label' => 'Réservations', 'route' => 'admin.bookings.index', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ];

    $proprietaireMenu = [
        ['label' => 'Tableau de bord', 'route' => 'proprietaire.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Mes Annonces', 'route' => 'proprietaire.listings.index', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        ['label' => 'Créer une Annonce', 'route' => 'proprietaire.listings.create', 'icon' => 'M12 4v16m8-8H4'],
        ['label' => 'Mes Réservations', 'route' => 'proprietaire.bookings.index', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ];

    $semsarMenu = [
        ['label' => 'Tableau de bord', 'route' => 'semsar.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Mes Leads', 'route' => 'semsar.leads', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['label' => 'Visites', 'route' => 'semsar.visits', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ];

    $clientMenu = [
        ['label' => 'Rechercher', 'route' => 'client.search', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
        ['label' => 'Mes Réservations', 'route' => 'client.my-bookings', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
    ];

    $menus = [
        'admin' => $adminMenu,
        'proprietaire' => $proprietaireMenu,
        'semsar' => $semsarMenu,
        'client' => $clientMenu,
    ];

    $currentMenu = $menus[$role] ?? $clientMenu;
@endphp

<div class="space-y-1">
    <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Navigation @if($role === 'admin') Admin @endif</p>
    @foreach($currentMenu as $item)
        <a href="{{ route($item['route']) }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs($item['route']) ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
            </svg>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</div>

{{-- Admin-only sections --}}
@if($role === 'admin')
    {{-- SAAS & Billing --}}
    <div class="pt-6 space-y-1">
        <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">SAAS & Billing</p>
        <a href="{{ route('admin.subscriptions.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('admin.subscriptions.*') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Abonnements</span>
        </a>
        <a href="{{ route('admin.upgrade-requests.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('admin.upgrade-requests.*') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span class="flex-1">Demandes Upgrade</span>
            @if(isset($pendingUpgradesCount) && $pendingUpgradesCount > 0)
                <span class="bg-red-500 text-white text-[9px] font-black px-1.5 py-0.5 rounded-full shadow-lg shadow-red-500/30 animate-pulse">
                    {{ $pendingUpgradesCount }}
                </span>
            @endif
        </a>
    </div>

    {{-- Administration --}}
    <div class="pt-6 space-y-1">
        <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Administration</p>
        <a href="{{ route('admin.roles.validate-semsars') }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('admin.roles.*') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Validations</span>
        </a>
    </div>

    {{-- Configuration --}}
    <div class="pt-6 space-y-1">
        <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Configuration</p>
        <a href="{{ route('admin.settings.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('admin.settings.*') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Paramètres</span>
        </a>
    </div>
@endif

{{-- Agency Section --}}
@php
    $userAgency = \App\Models\Agency::whereHas('members', fn($q) => $q->where('user_id', auth()->id())->where('agency_users.status', 'active'))->first();
@endphp
@if($userAgency)
    <div class="pt-6 space-y-1">
        <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Mon Agence</p>
        @php
            $agencyMenu = [
                ['label' => 'Dashboard Agence', 'route' => 'agency.dashboard', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                ['label' => 'Équipe', 'route' => 'agency.team', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                ['label' => 'Paramètres', 'route' => 'agency.settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
            ];
        @endphp
        @foreach($agencyMenu as $item)
            <a href="{{ route($item['route']) }}" 
               class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs($item['route']) ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
                <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
@else
    <div class="pt-6 space-y-1">
        <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Agence</p>
        <a href="{{ route('agency.create') }}" 
           class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('agency.create') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Créer une Agence</span>
        </a>
    </div>
@endif

<div class="pt-8 space-y-1">
    <p class="px-3 mb-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Compte</p>
    <a href="{{ route('profile.show') }}" 
       class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('profile.show') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span>Mon Profil</span>
    </a>
    <a href="{{ route('chat.index') }}" 
       class="flex items-center gap-3 px-3 py-2.5 text-sm font-bold transition-all rounded-xl group {{ request()->routeIs('chat.*') ? 'bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-700' }}">
        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <span>Messages</span>
    </a>
</div>
