@extends('layouts.dashboard')

@section('title', 'Détails Réservation #' . $booking->id)

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <a href="{{ route('admin.bookings.index') }}" class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-[var(--aurora-primary)] transition-colors">Réservations</a>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Dossier #{{ $booking->id }}</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Analyse du Dossier</h1>
            <p class="text-slate-500 font-medium">Révision synthétique de la demande de réservation</p>
        </div>
        <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('admin.bookings.index') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
            Retour
        </x-ui.button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Status and Timeline --}}
        <div class="space-y-8">
            <x-ui.card padding="p-8" class="text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-b from-slate-50/50 to-transparent"></div>
                <div class="relative z-10">
                    <div class="w-20 h-20 mx-auto mb-6 rounded-[1.5rem] flex items-center justify-center shadow-lg
                        {{ $booking->status === 'confirme' ? 'bg-emerald-50 text-emerald-500 shadow-emerald-100' : ($booking->status === 'en_attente' ? 'bg-amber-50 text-amber-500 shadow-amber-100' : 'bg-red-50 text-red-500 shadow-red-100') }}">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-[var(--aurora-text)] mb-2">Dossier #{{ $booking->id }}</h2>
                    <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}" class="mb-8">
                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                    </x-ui.badge>

                    <div class="space-y-5 text-left border-t border-[var(--aurora-divider)] pt-6">
                        <div class="flex justify-between items-center group">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Date sollicitée</span>
                            <span class="text-sm font-black text-slate-700 group-hover:text-[var(--aurora-primary)] transition-colors">{{ $booking->requested_date->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Créneau horaire</span>
                            <span class="text-sm font-black text-slate-700 group-hover:text-[var(--aurora-primary)] transition-colors">{{ $booking->requested_date->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Soumission</span>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $booking->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Workflow Statut" subtitle="Pilotage du cycle de vie">
                <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <x-ui.button type="submit" name="status" value="confirme" class="w-full !bg-emerald-600 hover:!bg-emerald-700 shadow-emerald-100" icon="M5 13l4 4L19 7">
                        Approuver Dossier
                    </x-ui.button>
                    
                    <x-ui.button type="submit" name="status" value="annule" variant="danger" class="w-full" icon="M6 18L18 6M6 6l12 12">
                        Révoquer Demande
                    </x-ui.button>
                    
                    <x-ui.button type="submit" name="status" value="en_attente" variant="ghost" class="w-full" icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                        Mise en attente
                    </x-ui.button>
                </form>
            </x-ui.card>
        </div>

        {{-- Detailed Stakeholder Info --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Property Context --}}
            <x-ui.card padding="p-6" class="hover:border-[var(--aurora-primary-glow)] transition-colors group">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-48 h-32 bg-slate-100 rounded-[1.5rem] overflow-hidden shadow-inner border border-slate-200 flex-shrink-0 group-hover:scale-105 transition-transform">
                        @if($booking->listing->photos && count($booking->listing->photos) > 0)
                            <img src="{{ Storage::url($booking->listing->photos[0]) }}" alt="Property" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <x-ui.badge type="info" class="mb-2">PROPRIÉTÉ IMMOBILIÈRE</x-ui.badge>
                        <h3 class="text-2xl font-black text-[var(--aurora-text)] mb-1">{{ $booking->listing->title }}</h3>
                        <p class="text-sm font-bold text-slate-500">{{ $booking->listing->city }} @if($booking->listing->district) • {{ $booking->listing->district }} @endif</p>
                        <x-ui.button variant="ghost" size="xs" class="mt-4 !text-[var(--aurora-primary)]" tag="a" href="{{ route('admin.listings.show', $booking->listing->id) }}" icon="M13 7l5 5m0 0l-5 5m5-5H6">
                            Explorer la fiche unité
                        </x-ui.button>
                    </div>
                </div>
            </x-ui.card>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Client Block --}}
                <x-ui.card title="Profil Client" subtitle="Identité & Contact">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-black">
                                {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-700">{{ $booking->client->name }}</p>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Inscrit le {{ $booking->client->created_at->format('d/m/y') }}</p>
                            </div>
                        </div>
                        <div class="space-y-4 px-2">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email direct</p>
                                <p class="text-sm font-bold text-slate-700">{{ $booking->client->email }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ligne mobile</p>
                                <p class="text-sm font-bold text-slate-700">{{ $booking->client->phone ?? 'Non spécifié' }}</p>
                            </div>
                        </div>
                        <x-ui.button variant="secondary" size="sm" class="w-full" tag="a" href="{{ route('admin.users.show', $booking->client->id) }}" icon="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                            Dossier Client
                        </x-ui.button>
                    </div>
                </x-ui.card>

                {{-- Owner Block --}}
                <x-ui.card title="Annonceur" subtitle="Maître d'Ouvrage">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-black">
                                {{ strtoupper(substr($booking->listing->owner->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-700">{{ $booking->listing->owner->name }}</p>
                                <x-ui.badge type="success">{{ $booking->listing->owner->role }}</x-ui.badge>
                            </div>
                        </div>
                        <div class="space-y-4 px-2">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Contact Pro</p>
                                <p class="text-sm font-bold text-slate-700">{{ $booking->listing->owner->email }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ligne Directe</p>
                                <p class="text-sm font-bold text-slate-700">{{ $booking->listing->owner->phone ?? 'Non spécifié' }}</p>
                            </div>
                        </div>
                        <x-ui.button variant="secondary" size="sm" class="w-full" tag="a" href="{{ route('admin.users.show', $booking->listing->owner->id) }}" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            Fiche Annonceur
                        </x-ui.button>
                    </div>
                </x-ui.card>
            </div>

            {{-- Client Notes --}}
            <x-ui.card title="Annotation Sollicitée" subtitle="Notes & Commentaires client" padding="p-8">
                <div class="relative">
                    <div class="absolute -left-4 top-0 bottom-0 w-1 bg-[var(--aurora-primary-glow)] rounded-full"></div>
                    <p class="text-slate-600 leading-relaxed font-medium italic text-lg px-4">
                        "{{ $booking->message ?? 'Le client a initié cette demande sans instruction textuelle complémentaire.' }}"
                    </p>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
