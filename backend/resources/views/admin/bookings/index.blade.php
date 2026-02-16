@extends('layouts.dashboard')

@section('title', 'Gestion des Réservations')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Réservations</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Registre des Demandes</h1>
            <p class="text-slate-500 font-medium">Suivi des flux de visites et réservations de propriétés</p>
        </div>
        <div class="flex gap-3">
            <x-ui.badge type="info" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full mr-2"></span>
                {{ $bookings->total() }} Demandes
            </x-ui.badge>
            <x-ui.badge type="warning" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2 animate-pulse"></span>
                {{ $bookings->where('status', 'en_attente')->count() }} En Attente
            </x-ui.badge>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card padding="p-4">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="ID, annonce, client..." 
                       class="aurora-input pl-11 !py-3">
            </div>
            
            <div class="md:col-span-3">
                <select name="status" class="aurora-input aurora-select !py-3">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('status') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="confirme" {{ request('status') === 'confirme' ? 'selected' : '' }}>Confirmé</option>
                    <option value="annule" {{ request('status') === 'annule' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <input type="date" name="date" value="{{ request('date') }}" class="aurora-input !py-3">
            </div>

            <div class="md:col-span-2">
                <x-ui.button type="submit" class="w-full !py-3">
                    Filtrer
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Bookings List --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Annonce', 'Client', 'Date & Heure', 'Statut', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($bookings as $booking)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-black text-[var(--aurora-primary)] truncate max-w-[200px]">{{ $booking->listing->title }}</p>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">#{{ $booking->id }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-black text-slate-700">{{ $booking->client->name }}</p>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ $booking->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3 text-slate-500">
                                            <div class="w-9 h-9 bg-slate-50 rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-700">{{ $booking->requested_date->format('d/m/Y') }}</p>
                                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $booking->requested_date->format('H:i') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('admin.bookings.show', $booking->id) }}" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            
                                            @if($booking->status === 'en_attente')
                                                <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="confirme">
                                                    <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-emerald-50 !text-emerald-500 hover:!bg-emerald-100" icon="M5 13l4 4L19 7" />
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking->id) }}" onsubmit="return confirm('Attention: Dossier définitivement archivé. Confirmer ?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.button type="submit" variant="danger" size="xs" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune réservation trouvée</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-[var(--aurora-divider)]">
                {{ $bookings->links() }}
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
