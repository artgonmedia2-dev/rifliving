@extends('layouts.dashboard')

@section('title', 'Planning des Visites - Semsar Pro')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Semsar Pro</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Planning Visites</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Visites Terrain</h1>
            <p class="text-slate-500 font-medium">Suivez et gérez vos rendez-vous de visite confirmés</p>
        </div>
        <div class="flex gap-3">
             <x-ui.badge type="success" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span>
                {{ $bookings->total() }} Visites Programmées
            </x-ui.badge>
        </div>
    </div>

    {{-- Visits Table --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Date & Heure', 'Client', 'Bien à Visiter', 'Détails', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($bookings as $booking)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-800">{{ $booking->requested_date->format('d/m/Y') }}</span>
                                            <span class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">{{ $booking->requested_date->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 font-black text-sm border border-emerald-100">
                                                {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-700">{{ $booking->client->name }}</p>
                                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $booking->client->phone ?? 'Pas de tél' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-[200px]">
                                            <p class="text-xs font-black text-slate-800 truncate">{{ $booking->listing->title }}</p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $booking->listing->city }} • {{ $booking->listing->district }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4 text-slate-400">
                                            <div class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                                <span class="text-[10px] font-bold uppercase tracking-widest">{{ $booking->listing->surface }}m²</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span class="text-[10px] font-bold uppercase tracking-widest">{{ number_format($booking->listing->price, 0, ',', ' ') }} DH</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('chat.show', $booking->client_id) }}" icon="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                            
                                            <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="annule">
                                                <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-red-50 !text-red-500 hover:!bg-red-100" icon="M6 18L18 6M6 6l12 12" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune visite programmée</p>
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

    {{-- Field Map Tip --}}
    <div class="p-6 bg-emerald-50/50 rounded-[2.5rem] border border-emerald-100/50 flex items-center gap-6">
        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-emerald-500 shadow-sm shrink-0">
             <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div class="space-y-1">
            <h5 class="text-sm font-black text-emerald-900 uppercase tracking-widest">Conseil Logistique</h5>
            <p class="text-xs font-medium text-emerald-700 leading-relaxed">Anticipez vos trajets entre deux visites. Une ponctualité exemplaire renforce votre crédibilité professionnelle et rassure le client sur la qualité du bien.</p>
        </div>
    </div>
</div>
@endsection
