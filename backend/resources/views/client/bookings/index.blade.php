@extends('layouts.dashboard')

@section('title', 'Mes Réservations')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Client</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Mes Visites</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Mes Demandes de Visite</h1>
            <p class="text-slate-500 font-medium">Suivez l'état de vos réservations et contactez les propriétaires</p>
        </div>
        <x-ui.button variant="primary" tag="a" href="{{ route('client.search') }}" icon="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
            Nouvelle Recherche
        </x-ui.button>
    </div>

    @if($bookings->count() > 0)
        <div class="grid grid-cols-1 gap-6">
            @foreach($bookings as $booking)
                <x-ui.card padding="p-0" class="overflow-hidden group">
                    <div class="flex flex-col lg:flex-row">
                        {{-- Property Thumbnail --}}
                        <div class="lg:w-72 h-48 lg:h-auto relative overflow-hidden">
                            @if($booking->listing->photos && count($booking->listing->photos) > 0)
                                <img src="{{ Storage::url($booking->listing->photos[0]) }}" alt="Photo" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent lg:hidden"></div>
                            <div class="absolute bottom-4 left-4 lg:hidden">
                                <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </x-ui.badge>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="flex-1 p-6 lg:p-8 space-y-6">
                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <p class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-[0.2em]">{{ $booking->listing->category }}</p>
                                        <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">{{ $booking->listing->city }}</p>
                                    </div>
                                    <h3 class="text-xl font-black text-[var(--aurora-text)] group-hover:text-[var(--aurora-primary)] transition-colors">
                                        {{ $booking->listing->title }}
                                    </h3>
                                </div>
                                <div class="hidden lg:block text-right">
                                    <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}" class="px-6 py-2">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </x-ui.badge>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter mt-2">ID Dossier #{{ $booking->id }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-slate-100">
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 shrink-0 border border-slate-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Date de visite</p>
                                        <p class="text-sm font-black text-slate-700">{{ $booking->requested_date->format('d F Y') }}</p>
                                        <p class="text-xs font-bold text-slate-500 uppercase">{{ $booking->requested_date->format('H:i') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 shrink-0 border border-slate-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Interlocuteur</p>
                                        <p class="text-sm font-black text-slate-700">{{ $booking->listing->user->name ?? 'Propriétaire' }}</p>
                                        <div class="flex items-center gap-1 mt-0.5">
                                            @if($booking->listing->user->is_verified ?? false)
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                <span class="text-[9px] font-black text-emerald-600 uppercase">Profil Vérifié</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-center gap-3">
                                    <x-ui.button variant="primary" size="sm" tag="a" href="{{ route('client.listings.show', $booking->listing_id) }}" class="w-full">
                                        Détails Bien
                                    </x-ui.button>
                                    <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('chat.show', $booking->listing->user_id) }}" class="w-full" icon="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                        Contacter
                                    </x-ui.button>
                                </div>
                            </div>

                            @if($booking->message)
                                <div class="p-4 bg-slate-50 rounded-2xl border-l-4 border-slate-200">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Votre message</p>
                                    <p class="text-sm text-slate-600 italic font-medium">"{{ $booking->message }}"</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </x-ui.card>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
    @else
        <div class="p-20 text-center bg-white rounded-[3rem] border border-slate-100 shadow-sm">
            <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center text-slate-200 mx-auto mb-6">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 class="text-2xl font-black text-[var(--aurora-text)] mb-2">Aucune planification active</h3>
            <p class="text-slate-500 mb-8 max-w-sm mx-auto">Vous n'avez pas encore programmé de visites. Explorez nos biens disponibles pour commencer vos recherches.</p>
            <x-ui.button variant="primary" tag="a" href="{{ route('client.search') }}" class="px-12">
                Commencer mes recherches
            </x-ui.button>
        </div>
    @endif
</div>
@endsection
