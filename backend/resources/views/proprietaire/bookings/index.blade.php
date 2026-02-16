@extends('layouts.dashboard')

@section('title', 'Gestion des Réservations')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Propriétaire</span>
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
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Visites & Réservations</h1>
            <p class="text-slate-500 font-medium">Gérez les demandes entrantes pour vos propriétés</p>
        </div>
        <div class="flex gap-3">
             <x-ui.badge type="warning" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2 animate-pulse"></span>
                {{ $bookings->where('status', 'en_attente')->count() }} Nouvelles Demandes
            </x-ui.badge>
        </div>
    </div>

    {{-- Bookings List --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Client', 'Propriété', 'Date Sollicitée', 'Statut', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($bookings as $booking)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-[var(--aurora-primary-glow)] flex items-center justify-center text-[var(--aurora-primary)] font-black text-sm border border-[var(--aurora-primary-glow)]">
                                                {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-700">{{ $booking->client->name }}</p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $booking->client->phone ?? 'Pas de numéro' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-[200px]">
                                            <p class="text-xs font-black text-slate-800 truncate">{{ $booking->listing->title }}</p>
                                            <p class="text-[10px] font-bold text-[var(--aurora-primary)] uppercase tracking-tighter">{{ $booking->listing->city }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2 text-slate-500">
                                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-sm font-black text-slate-600">{{ $booking->requested_date->format('d/m/Y') }}</span>
                                            <span class="text-[10px] font-bold text-slate-300">@</span>
                                            <span class="text-xs font-black text-slate-500 uppercase">{{ $booking->requested_date->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-ui.badge type="{{ $booking->status === 'confirme' ? 'success' : ($booking->status === 'en_attente' ? 'warning' : 'error') }}">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            @if($booking->status === 'en_attente')
                                                <form method="POST" action="{{ route('proprietaire.bookings.update-status', $booking->id) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="confirme">
                                                    <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-emerald-50 !text-emerald-500 hover:!bg-emerald-100" icon="M5 13l4 4L19 7" />
                                                </form>
                                                
                                                <form method="POST" action="{{ route('proprietaire.bookings.update-status', $booking->id) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="annule">
                                                    <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-red-50 !text-red-500 hover:!bg-red-100" icon="M6 18L18 6M6 6l12 12" />
                                                </form>
                                            @endif
                                            
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('chat.show', $booking->client_id) }}" icon="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune réservation en attente</p>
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

    {{-- Contact Tip --}}
    <div class="p-6 bg-indigo-50/50 rounded-[2rem] border border-indigo-100/50 flex items-center gap-4">
        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-indigo-500 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-sm font-black text-indigo-900 uppercase tracking-widest">Conseil Partenaire</p>
            <p class="text-xs font-medium text-indigo-700">Répondez rapidement aux demandes pour augmenter vos chances de conversion. Un client contacté dans l'heure est 7x plus susceptible de conclure.</p>
        </div>
    </div>
</div>
@endsection
