@extends('layouts.dashboard')

@section('title', 'Semsar Pro Dashboard')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Semsar Pro</span>
    </li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css" rel="stylesheet">
<style>
    /* FullCalendar Premium Integration */
    .fc { font-family: 'Inter', sans-serif !important; }
    .fc .fc-toolbar-title { font-size: 1.1rem !important; font-weight: 800 !important; color: var(--aurora-text) !important; text-transform: capitalize; }
    .fc .fc-button {
        background: rgba(129, 140, 248, 0.1) !important;
        border: 1px solid rgba(129, 140, 248, 0.2) !important;
        color: #818cf8 !important;
        font-weight: 700 !important;
        font-size: 0.75rem !important;
        padding: 0.4rem 0.75rem !important;
        border-radius: 0.625rem !important;
        text-transform: capitalize !important;
        transition: all 0.2s ease !important;
        box-shadow: none !important;
    }
    .fc .fc-button:hover { background: rgba(129, 140, 248, 0.2) !important; border-color: rgba(129, 140, 248, 0.4) !important; transform: translateY(-1px); }
    .fc .fc-button-active { background: #818cf8 !important; color: #fff !important; border-color: #818cf8 !important; }
    .fc .fc-event {
        background: linear-gradient(135deg, #818cf8, #6366f1) !important;
        border: none !important;
        border-radius: 0.375rem !important;
        padding: 0.15rem 0.5rem !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 6px rgba(129, 140, 248, 0.25) !important;
    }
    .fc .fc-scrollgrid { border-color: #e2e8f0 !important; border-radius: 0.75rem !important; overflow: hidden; }
</style>
@endpush

@section('content')
<div class="space-y-12 animate-fade-in-up pb-10">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--aurora-primary-glow)] border border-[var(--aurora-primary)]/10">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--aurora-primary)] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[var(--aurora-primary)]"></span>
                </span>
                <span class="text-[10px] font-black uppercase tracking-widest text-[var(--aurora-primary)]">Espace Professionnel</span>
            </div>
            <h1 class="text-4xl font-black text-[var(--aurora-text)]">
                Bienvenue, <span class="bg-gradient-to-r from-[var(--aurora-primary)] to-indigo-400 bg-clip-text text-transparent">{{ explode(' ', auth()->user()->name)[0] }}</span> 👋
            </h1>
            <p class="text-slate-500 font-medium">Voici le pilotage de votre activité immobilière aujourd'hui.</p>
        </div>
        
        <x-ui.button variant="primary" tag="a" href="{{ route('proprietaire.listings.create') }}" icon="M12 4v16m8-8H4" class="shadow-xl" shadow="shadow-indigo-100">
            Publier un Bien
        </x-ui.button>
    </div>

    @if(!auth()->user()->is_verified)
        <div class="relative p-8 rounded-[2.5rem] bg-amber-50/50 border border-amber-100/50 group">
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-amber-500 shadow-sm border border-amber-100 shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="flex-1 space-y-1">
                    <h2 class="text-xl font-black text-amber-900 uppercase tracking-tight">Certification en attente</h2>
                    <p class="text-amber-800/60 font-medium text-sm">
                        Votre compte est en cours d'analyse. Un badge "Vérifié" augmentera votre visibilité de <span class="text-amber-600 font-black">+40%</span> auprès des clients.
                    </p>
                </div>
                <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('profile.show') }}" class="!bg-white !text-amber-700 !border-amber-200">
                    Dossier de Vérification
                </x-ui.button>
            </div>
        </div>
    @endif

    {{-- Statistics Matrix --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <x-ui.stats-card title="Prospects" value="{{ $totalLeads }}" subtitle="Nouveaux leads non lus" icon="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" color="primary" />
        <x-ui.stats-card title="Visites" value="{{ $totalVisits }}" subtitle="Rendez-vous confirmés" icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" color="success" />
        <x-ui.stats-card title="Gestion" value="{{ $myListings }}" subtitle="Biens sous mandat" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" color="info" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {{-- Sidebar with Subscription Widget --}}
        <div class="lg:col-span-1 space-y-6">
            @include('components.subscription-widget')

            {{-- Premium Support Pro Card --}}
            <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-purple-700 via-indigo-600 to-blue-700 p-8 shadow-2xl shadow-indigo-200/50 group border border-white/10">
                {{-- Decorative elements --}}
                <div class="absolute -top-12 -right-12 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
                <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-purple-400/20 rounded-full blur-2xl"></div>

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
                            <p class="text-[10px] font-black text-indigo-100 uppercase tracking-[0.2em] mb-1">Support Pro 24h/24</p>
                            <h4 class="text-2xl font-black text-white leading-none tracking-tight">Besoin d'aide ?</h4>
                        </div>
                    </div>

                    <p class="text-indigo-50 text-sm font-medium leading-relaxed">
                        Nos conseillers sont disponibles pour vous accompagner dans la mise en valeur de votre patrimoine.
                    </p>

                    <a href="#" class="block w-full py-4 rounded-2xl bg-white text-indigo-600 text-[11px] font-black uppercase tracking-[0.2em] shadow-lg hover:shadow-2xl hover:scale-[1.02] active:scale-[0.98] transition-all text-center">
                        Contacter le Support Pro
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="lg:col-span-3 space-y-8 animate-fade-in-up delay-500">
            {{-- Calendar --}}
            <x-ui.card title="Planning des Visites" subtitle="Vos rendez-vous confirmés et demandes">
                <div id="calendar" class="min-h-[500px]"></div>
            </x-ui.card>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/locales/fr.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                events: {!! json_encode($upcomingBookings ?? []) !!},
                height: 'auto',
                headerToolbar: { 
                    left: 'prev,next today', 
                    center: 'title', 
                    right: 'dayGridMonth,timeGridWeek' 
                },
                eventClick: function(info) {
                    // Possible enhancement: show simplified details
                    alert('Visite: ' + info.event.title + '\nClient: ' + info.event.extendedProps.client + '\nStatut: ' + info.event.extendedProps.status);
                }
            });
            calendar.render();
        }
    });
</script>
@endpush
