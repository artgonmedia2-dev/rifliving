@extends('layouts.dashboard')

@section('title', 'Détails Annonce - ' . $listing->title)

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <a href="{{ route('admin.listings.index') }}" class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-[var(--aurora-primary)] transition-colors">Catalogue</a>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">{{ $listing->title }}</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Analyse Propriété</h1>
            <p class="text-slate-500 font-medium">Revue technique et conformité de l'annonce</p>
        </div>
        <div class="flex gap-3">
            <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('admin.listings.index') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
                Retour
            </x-ui.button>
            <form method="POST" action="{{ route('admin.listings.toggle-featured', $listing->id) }}">
                @csrf
                <x-ui.button type="submit" variant="{{ $listing->is_featured ? 'secondary' : 'primary' }}" size="sm" 
                           icon="{{ $listing->is_featured ? 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z' : 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.143-5.714L5 12l5.714-2.143L13 3z' }}">
                    {{ $listing->is_featured ? 'Retirer des Vedettes' : 'Promouvoir' }}
                </x-ui.button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Media & Full Details --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Gallery Card --}}
            <x-ui.card padding="p-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 aspect-[16/10] md:aspect-[21/9]">
                    @forelse($listing->photos as $index => $photo)
                        <div class="relative group {{ $index === 0 ? 'col-span-2 row-span-2' : '' }} rounded-[1.5rem] overflow-hidden bg-slate-100 shadow-sm border border-slate-200">
                            <img src="{{ Storage::url($photo) }}" alt="Propriété" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-slate-900/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        @if($index >= 4) @break @endif
                    @empty
                        <div class="col-span-full flex flex-col items-center justify-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem]">
                            <svg class="w-16 h-16 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs font-black uppercase tracking-widest text-slate-400">Visuel non disponible</p>
                        </div>
                    @endforelse
                </div>
            </x-ui.card>

            {{-- Main Info --}}
            <x-ui.card padding="p-8 sm:p-10">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 mb-10">
                    <div class="space-y-4">
                        <div class="flex gap-2">
                            <x-ui.badge type="info">{{ $listing->type }}</x-ui.badge>
                            <x-ui.badge type="success">{{ $listing->category }}</x-ui.badge>
                        </div>
                        <h2 class="text-3xl font-black text-[var(--aurora-text)] tracking-tight">{{ $listing->title }}</h2>
                        <div class="flex items-center gap-2 text-slate-500 font-bold">
                            <svg class="w-5 h-5 text-[var(--aurora-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            {{ $listing->city }} @if($listing->district) • {{ $listing->district }} @endif
                        </div>
                    </div>
                    <div class="p-6 bg-[var(--aurora-primary-glow)] rounded-[2rem] border border-[var(--aurora-primary-glow)] group">
                        <p class="text-[10px] font-black uppercase tracking-widest text-[var(--aurora-primary)] mb-1">Valorisation</p>
                        <p class="text-4xl font-black text-[var(--aurora-primary)] tracking-tighter group-hover:scale-105 transition-transform">{{ number_format($listing->price, 0, ',', ' ') }} <span class="text-base font-bold ml-1">DH</span></p>
                    </div>
                </div>

                {{-- Specs Grid --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10 pb-10 border-b border-[var(--aurora-divider)]">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Surface Vive</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-[var(--aurora-primary)]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            </div>
                            <span class="text-lg font-black text-[var(--aurora-text)]">{{ $listing->surface }} m²</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pièces / Chambres</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-[var(--aurora-primary)]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <span class="text-lg font-black text-[var(--aurora-text)]">{{ $listing->rooms ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Salles de bain</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-[var(--aurora-primary)]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            </div>
                            <span class="text-lg font-black text-[var(--aurora-text)]">{{ $listing->bathrooms ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">État Marché</p>
                        <div class="flex items-center gap-3">
                            <x-ui.badge type="{{ $listing->status === 'disponible' ? 'success' : 'warning' }}" class="h-10 px-4">
                                {{ strtoupper($listing->status) }}
                            </x-ui.badge>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400">Présentation du bien</h3>
                    <p class="text-slate-600 leading-relaxed font-medium text-justify">
                        {{ $listing->description ?? 'Aucune description textuelle n\'a été fournie pour cette unité immobilière.' }}
                    </p>
                </div>
            </x-ui.card>

            {{-- Activity / Bookings --}}
            <x-ui.card title="Flux de Transactions" subtitle="Historique des demandes" padding="p-0">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Client', 'Date Sollicitée', 'Statut'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($listing->bookings as $booking)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[var(--aurora-primary)] font-bold text-[10px]">
                                                {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-700">{{ $booking->client->name }}</p>
                                                <p class="text-[10px] font-medium text-slate-400">{{ $booking->client->phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-500">
                                        {{ $booking->requested_date->format('d/m/Y') }} <span class="text-slate-300 mx-1">à</span> {{ $booking->requested_date->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}">
                                            {{ $booking->status }}
                                        </x-ui.badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center">
                                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune demande enregistrée</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        {{-- Side Context --}}
        <div class="space-y-8">
            {{-- Owner Block --}}
            <x-ui.card title="Propriétaire" subtitle="Support & Contact">
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-[var(--aurora-primary-glow)] rounded-[1.5rem] flex items-center justify-center mb-4 border border-[var(--aurora-primary-glow)] group">
                        <svg class="w-10 h-10 text-[var(--aurora-primary)] group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h4 class="text-xl font-black text-[var(--aurora-text)]">{{ $listing->owner->name }}</h4>
                    <x-ui.badge type="info" class="mt-2 mb-8">{{ $listing->owner->role }}</x-ui.badge>
                    
                    <x-ui.button variant="secondary" class="w-full" tag="a" href="{{ route('admin.users.show', $listing->owner->id) }}" icon="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                        Profil Détaillé
                    </x-ui.button>
                </div>
            </x-ui.card>

            {{-- Analytics / Meta --}}
            <x-ui.card title="Analyse Système" subtitle="Données de performance">
                <div class="space-y-5">
                    <div class="flex justify-between items-center bg-slate-50/50 p-4 rounded-xl">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Indexé le</span>
                        <span class="text-xs font-black text-slate-700">{{ $listing->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-slate-50/50 p-4 rounded-xl">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Dernière Pulsation</span>
                        <span class="text-xs font-black text-slate-700">{{ $listing->updated_at->diffForHumans() }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-[var(--aurora-primary-glow)] p-4 rounded-xl">
                        <span class="text-[10px] font-black uppercase tracking-widest text-[var(--aurora-primary)]">Taux de Visibilité</span>
                        <span class="text-xs font-black text-[var(--aurora-primary)]">Optimisé</span>
                    </div>
                </div>
            </x-ui.card>

            {{-- Risk Management --}}
            <x-ui.card title="Zone Critique" subtitle="Actions irréversibles" class="border-red-100 bg-red-50/20">
                <div class="space-y-4">
                    <p class="text-[10px] font-bold text-red-400 leading-relaxed">
                        La suppression de cette annonce entraînera la suppression immédiate de l'historique des réservations et des documents associés.
                    </p>
                    <form method="POST" action="{{ route('admin.listings.destroy', $listing->id) }}" onsubmit="return confirm('Confirmer la suppression définitive ?')">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" variant="danger" class="w-full !shadow-red-100" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            Supprimer l'unité
                        </x-ui.button>
                    </form>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
