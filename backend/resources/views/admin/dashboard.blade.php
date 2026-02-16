@extends('layouts.dashboard')

@section('title', 'Tableau de bord Admin')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Dashboard</span>
    </li>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css" rel="stylesheet">
<style>
    /* FullCalendar Premium Integration */
    .fc {
        font-family: 'Inter', sans-serif !important;
    }

    .fc .fc-toolbar {
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem !important;
    }

    .fc .fc-toolbar-title {
        font-size: 1.1rem !important;
        font-weight: 800 !important;
        color: var(--text-primary, #0f172a) !important;
        text-transform: capitalize;
    }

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

    .fc .fc-button:hover {
        background: rgba(129, 140, 248, 0.2) !important;
        border-color: rgba(129, 140, 248, 0.4) !important;
        transform: translateY(-1px);
    }

    .fc .fc-button-active,
    .fc .fc-button:active {
        background: #818cf8 !important;
        color: #fff !important;
        border-color: #818cf8 !important;
    }

    .fc .fc-button-primary:disabled {
        opacity: 0.4 !important;
    }

    .fc .fc-col-header-cell {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        padding: 0.75rem 0 !important;
    }

    .fc .fc-col-header-cell-cushion {
        font-size: 0.7rem !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        color: #64748b !important;
        text-decoration: none !important;
    }

    .fc .fc-daygrid-day {
        border-color: #f1f5f9 !important;
        transition: background 0.15s ease;
    }

    .fc .fc-daygrid-day:hover {
        background: rgba(129, 140, 248, 0.04) !important;
    }

    .fc .fc-daygrid-day-number {
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        color: #334155 !important;
        padding: 0.5rem !important;
        text-decoration: none !important;
    }

    .fc .fc-day-today {
        background: rgba(129, 140, 248, 0.08) !important;
    }

    .fc .fc-day-today .fc-daygrid-day-number {
        color: #818cf8 !important;
        font-weight: 800 !important;
    }

    .fc .fc-event {
        background: linear-gradient(135deg, #818cf8, #6366f1) !important;
        border: none !important;
        border-radius: 0.375rem !important;
        padding: 0.15rem 0.5rem !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 6px rgba(129, 140, 248, 0.25) !important;
    }

    .fc .fc-event:hover {
        box-shadow: 0 4px 12px rgba(129, 140, 248, 0.35) !important;
        transform: translateY(-1px);
    }

    .fc .fc-scrollgrid {
        border-color: #e2e8f0 !important;
        border-radius: 0.75rem !important;
        overflow: hidden;
    }

    .fc td, .fc th {
        border-color: #f1f5f9 !important;
    }

    /* Responsive calendar */
    @media (max-width: 640px) {
        .fc .fc-toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .fc .fc-toolbar-title {
            font-size: 0.95rem !important;
            text-align: center;
        }
        .fc .fc-button {
            font-size: 0.65rem !important;
            padding: 0.3rem 0.5rem !important;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-8 animate-fade-in-up">
    
    {{-- Hero Section --}}
    <x-ui.card padding="p-8 sm:p-10 lg:p-12" class="relative overflow-hidden">
        {{-- Decorative Blobs --}}
        <div class="absolute top-0 right-0 w-96 h-96 bg-[var(--aurora-primary)] rounded-full blur-[120px] opacity-20 -mr-48 -mt-48 animate-pulse"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
            <div class="flex-1">
                <x-ui.badge type="premium" class="mb-4">Rifliving Intelligence Platform</x-ui.badge>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-[var(--aurora-text)] mb-4">
                    Tableau de <span class="text-[var(--aurora-primary)]">Pilotage</span>
                </h1>
                <p class="text-lg font-medium text-slate-500">
                    Bienvenue, {{ Auth::user()->name }}. Votre écosystème est <span class="text-[var(--aurora-primary)] font-bold">Optimal</span>.
                </p>
            </div>
            
            <div class="flex gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Chiffre d'Affaire</p>
                    <p class="text-2xl font-black text-[var(--aurora-text)]">{{ number_format($totalRevenue) }} DH</p>
                </div>
                <div class="w-px h-12 bg-slate-200"></div>
                <div class="text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Communauté</p>
                    <p class="text-2xl font-black text-[var(--aurora-text)]">+{{ $totalUsers }}</p>
                </div>
            </div>
        </div>
    </x-ui.card>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-ui.stats-card 
            label="Utilisateurs" 
            value="{{ number_format($totalUsers) }}" 
            icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" 
            trend="14" 
            delay="0.1s" />
            
        <x-ui.stats-card 
            label="Annonces Live" 
            value="{{ number_format($activeListings) }}" 
            icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" 
            delay="0.2s" />
            
        <x-ui.stats-card 
            label="Réservations" 
            value="{{ number_format($totalBookings) }}" 
            icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" 
            delay="0.3s" />
            
        <x-ui.stats-card 
            label="Transactions" 
            value="{{ number_format($totalRevenue / 1000, 1) }}k DH" 
            icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" 
            delay="0.4s" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Charts Column (left - main chart + calendar) --}}
        <div class="lg:col-span-2 space-y-8">
            <x-ui.card title="Activité Plateforme" subtitle="Flux des 6 derniers mois">
                <div class="h-80">
                    <canvas id="listingsChart"></canvas>
                </div>
            </x-ui.card>
            
            <x-ui.card title="Planification des Visites" subtitle="Calendrier opérationnel">
                <div id="calendar"></div>
            </x-ui.card>
        </div>

        {{-- Right Column (activity + charts + geography) --}}
        <div class="space-y-8">
            <x-ui.card title="Activité Récente" subtitle="Dernières interactions" padding="p-0">
                <div class="divide-y divide-[var(--aurora-divider)] max-h-[600px] overflow-y-auto custom-scrollbar">
                    @forelse($recentBookings->take(10) as $booking)
                        <div class="p-4 flex items-start gap-4 hover:bg-slate-50/50 transition-colors group">
                            <div class="w-10 h-10 rounded-xl bg-[var(--aurora-primary-glow)] flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-[var(--aurora-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-xs font-black truncate text-[var(--aurora-text)]">{{ $booking->listing->title ?? 'Annonce #' . $booking->listing_id }}</p>
                                    <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}">
                                        {{ $booking->status }}
                                    </x-ui.badge>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $booking->client->name ?? 'Client Inconnu' }}</p>
                                <p class="text-[10px] font-semibold text-slate-300 mt-2">{{ $booking->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-20 text-center">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-300">Aucun signal détecté</p>
                        </div>
                    @endforelse
                </div>
                <x-slot name="footer">
                    <x-ui.button variant="ghost" size="xs" class="w-full" tag="a" href="{{ route('admin.bookings.index') }}">
                        Voir tout le flux
                    </x-ui.button>
                </x-slot>
            </x-ui.card>

            <x-ui.card title="Répartition par Type" padding="p-2">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="listingsTypeChart"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card title="Statuts des Réservations" padding="p-2">
                <div class="h-64 flex items-center justify-center">
                    <canvas id="bookingsStatusChart"></canvas>
                </div>
            </x-ui.card>

            <x-ui.card title="Pôles Géographiques" subtitle="Concentration immobilière">
                <div class="space-y-4">
                    @foreach($listingsByCity->take(5) as $city => $count)
                        @php $percentage = $totalListings > 0 ? ($count / $totalListings) * 100 : 0; @endphp
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
                                <span class="text-slate-500">{{ $city }}</span>
                                <span class="text-[var(--aurora-text)]">{{ $count }}</span>
                            </div>
                            <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-[var(--aurora-primary)] rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/locales/fr.js"></script>
<script>
    const primaryColor = '#818cf8';
    const primaryDark = '#6366f1';
    
    // Charts logic... (to be refactored into a separate component or kept here for now for simplicity)
    document.addEventListener('DOMContentLoaded', function() {
        // Listings Chart
        const listingsCtx = document.getElementById('listingsChart')?.getContext('2d');
        if (listingsCtx) {
            new Chart(listingsCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels ?? []) !!},
                    datasets: [{
                        label: 'Annonces',
                        data: {!! json_encode($chartListingsData ?? []) !!},
                        borderColor: primaryColor,
                        backgroundColor: 'rgba(129, 140, 248, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // Type Doughnut
        const typeCtx = document.getElementById('listingsTypeChart')?.getContext('2d');
        if (typeCtx) {
            new Chart(typeCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($listingsByType->keys()) !!},
                    datasets: [{
                        data: {!! json_encode($listingsByType->values()) !!},
                        backgroundColor: [primaryColor, '#a5b4fc', '#6366f1', '#e0e7ff'],
                        borderWidth: 0
                    }]
                },
                options: { cutout: '80%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 10, weight: '700' } } } } }
            });
        }

        // Status Doughnut
        const statusCtx = document.getElementById('bookingsStatusChart')?.getContext('2d');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['En attente', 'Confirmées', 'Annulées'],
                    datasets: [{
                        data: [{{ $pendingBookings }}, {{ $confirmedBookings }}, {{ $cancelledBookings }}],
                        backgroundColor: ['#fcd34d', '#10b981', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: { cutout: '80%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 10, weight: '700' } } } } }
            });
        }

        // FullCalendar
        const calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                events: {!! json_encode($upcomingBookings ?? []) !!},
                height: 'auto',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek' }
            });
            calendar.render();
        }
    });
</script>
@endpush
