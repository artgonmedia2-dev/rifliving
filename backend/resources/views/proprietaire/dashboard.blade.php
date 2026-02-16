@extends('layouts.dashboard')

@section('title', 'Tableau de Bord Propriétaire')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Propriétaire</span>
    </li>
@endsection

@section('content')
<div class="space-y-12 animate-fade-in-up pb-10">
    {{-- Hero Action Section --}}
    <div class="relative overflow-hidden rounded-[3.5rem] bg-slate-900 border border-slate-800 p-10 md:p-16 shadow-2xl">
        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-indigo-500/10 to-transparent pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-600/20 rounded-full blur-[80px] pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="space-y-6 text-center md:text-left">
                 <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20">
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-400">Gestion de patrimoine</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white leading-tight">
                    Optimisez la visibilité de <br><span class="text-indigo-400">vos biens immobiliers.</span>
                </h1>
                <p class="text-slate-400 font-medium text-lg max-w-xl">
                    Accédez aux outils professionnels pour gérer vos annonces, suivre les performances et interagir avec nos experts semsars.
                </p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-4">
                    <x-ui.button variant="primary" tag="a" href="{{ route('proprietaire.listings.create') }}" icon="M12 4v16m8-8H4" class="!px-8 !py-4 shadow-xl" shadow="shadow-indigo-500/20">
                        Nouvelle Annonce
                    </x-ui.button>
                     <x-ui.button variant="secondary" tag="a" href="{{ route('proprietaire.listings.index') }}" class="!bg-white/5 !border-white/10 !text-white hover:!bg-white/10">
                        Gérer mon parc
                    </x-ui.button>
                </div>
            </div>

            <div class="hidden lg:block relative">
                 <div class="w-64 h-64 bg-gradient-to-br from-indigo-600 to-indigo-400 rounded-3xl rotate-6 shadow-2xl flex items-center justify-center border-4 border-white/10">
                    <svg class="w-32 h-32 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-white/10 backdrop-blur-xl rounded-2xl border border-white/20 -rotate-12 shadow-2xl flex items-center justify-center font-black text-white text-3xl">
                    {{ $totalListings }}
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Matrix --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <x-ui.stats-card title="Total Biens" value="{{ $totalListings }}" subtitle="Inscrits sur plateforme" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" color="primary" />
        <x-ui.stats-card title="En Ligne" value="{{ $activeListings }}" subtitle="Visibles par les clients" icon="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" color="success" />
        <x-ui.stats-card title="Demandes" value="{{ $pendingBookings }}" subtitle="Visites en attente" icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" color="warning" />
        <x-ui.stats-card title="Confirmées" value="{{ $confirmedBookings }}" subtitle="Rendez-vous actés" icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" color="info" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Recent Activity --}}
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card title="Activité Récente" subtitle="Dernières interactions sur vos biens">
                @if($recentBookings->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentBookings as $booking)
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100 group hover:border-[var(--aurora-primary)] transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-[var(--aurora-primary)] font-black border border-slate-100 shadow-sm shrink-0">
                                        {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-slate-800">{{ $booking->client->name }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase truncate max-w-[200px]">{{ $booking->listing->title }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="text-right hidden sm:block">
                                        <p class="text-[10px] font-black text-slate-400 uppercase">{{ $booking->created_at->diffForHumans() }}</p>
                                        <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}" size="xs">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </x-ui.badge>
                                    </div>
                                    <x-ui.button variant="ghost" size="xs" tag="a" href="{{ route('proprietaire.bookings.index') }}" icon="M9 5l7 7-7 7" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center">
                        <p class="text-slate-400 font-medium">Aucune activité récente à afficher.</p>
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Subscription Widget --}}
            @include('components.subscription-widget')

            {{-- Premium Support Pro Card --}}
            <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-700 p-8 shadow-2xl shadow-indigo-200/50 group border border-white/10">
                {{-- Decorative elements --}}
                <div class="absolute -top-12 -right-12 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
                <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-indigo-400/20 rounded-full blur-2xl"></div>

                <div class="relative z-10 space-y-6">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-xl border border-white/30 relative shrink-0">
                            <span class="absolute inset-0 rounded-2xl bg-white/20 animate-ping opacity-30"></span>
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a3 3 0 013 3m-3-6a6 6 0 016 6"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-indigo-100 uppercase tracking-[0.2em] mb-1">Support Prioritaire</p>
                            <h4 class="text-2xl font-black text-white leading-none tracking-tight">Besoin d'aide ?</h4>
                        </div>
                    </div>

                    <p class="text-indigo-50 text-sm font-medium leading-relaxed">
                        Nos conseillers sont disponibles <strong>7j/7</strong> pour vous accompagner dans la mise en valeur de votre patrimoine.
                    </p>

                    <a href="#" class="block w-full py-4 rounded-2xl bg-white text-indigo-600 text-[11px] font-black uppercase tracking-[0.2em] shadow-lg hover:shadow-2xl hover:scale-[1.02] active:scale-[0.98] transition-all text-center">
                        Contacter le Support Pro
                    </a>
                </div>
            </div>

            {{-- Premium Mandats Card --}}
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 group">
                <div class="flex items-center gap-5 mb-8">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Gestion Mandats</p>
                        <h4 class="text-xl font-black text-slate-900 tracking-tight leading-none">Mes Mandats</h4>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 relative overflow-hidden group-hover:bg-white transition-colors duration-500">
                        <p class="text-xs font-medium text-slate-500 leading-relaxed relative z-10">
                            Vous avez actuellement <span class="font-black text-indigo-600 text-lg mx-1">{{ $totalListings }}</span> biens actifs sous mandat.
                        </p>
                        <p class="mt-2 text-[10px] font-bold text-slate-400 uppercase tracking-wide">Pensez à assigner un semsar certifié.</p>
                    </div>

                    <a href="{{ route('proprietaire.listings.index') }}" class="block w-full py-4 rounded-2xl bg-indigo-600 text-white text-[11px] font-black uppercase tracking-[0.2em] shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-2xl hover:scale-[1.02] active:scale-[0.98] transition-all text-center">
                        Gérer mes mandats
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
