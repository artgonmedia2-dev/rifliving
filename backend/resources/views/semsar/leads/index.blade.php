@extends('layouts.dashboard')

@section('title', 'Gestion des Leads - Semsar Pro')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Semsar Pro</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Leads Entrants</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Portefeuille de Leads</h1>
            <p class="text-slate-500 font-medium">Demandes de visite et contacts prospects sur vos mandats</p>
        </div>
        <div class="flex gap-3">
             <x-ui.badge type="primary" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-[var(--aurora-primary)] rounded-full mr-2"></span>
                {{ $bookings->total() }} Leads Qualifiés
            </x-ui.badge>
        </div>
    </div>

    {{-- Leads Table --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Prospect', 'Bien Concerné', 'Date Demandée', 'Contact', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($bookings as $booking)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-sm border border-indigo-100 shadow-sm">
                                                {{ strtoupper(substr($booking->client->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-700">{{ $booking->client->name }}</p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Client Prospect</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-[200px]">
                                            <p class="text-xs font-black text-slate-800 truncate">{{ $booking->listing->title }}</p>
                                            <p class="text-[10px] font-bold text-[var(--aurora-primary)] uppercase tracking-tighter">{{ $booking->listing->city }} • Propriétaire: {{ $booking->listing->owner->name ?? 'N/A' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-600">{{ $booking->requested_date->format('d/m/Y') }}</span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $booking->requested_date->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <x-ui.button variant="ghost" size="xs" tag="a" href="tel:{{ $booking->client->phone }}" class="!bg-slate-50 border border-slate-100" icon="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            <x-ui.button variant="ghost" size="xs" tag="a" href="{{ route('chat.show', $booking->client_id) }}" class="!bg-indigo-50 !text-indigo-600 border border-indigo-100" icon="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('client.listings.show', $booking->listing_id) }}" icon="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            
                                            <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="confirme">
                                                <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-emerald-50 !text-emerald-500 hover:!bg-emerald-100" icon="M5 13l4 4L19 7" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucun lead en attente</p>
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

    {{-- Performance Insight --}}
    <div class="p-8 bg-gradient-to-br from-indigo-600 to-indigo-500 rounded-[2.5rem] shadow-xl shadow-indigo-100 text-white flex flex-col md:flex-row items-center gap-8">
        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-md shrink-0 border border-white/30">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </div>
        <div class="space-y-1 text-center md:text-left">
            <h4 class="text-xl font-black uppercase tracking-tight">Optimisez votre pipe de vente</h4>
            <p class="text-indigo-100 font-medium">Les semsars qui contactent leurs leads en moins de 15 minutes multiplient leur taux de transformation par <span class="text-white font-black underline">4.5x</span>. Soyez réactif !</p>
        </div>
        <div class="md:ml-auto">
            <x-ui.button variant="secondary" class="!bg-white !text-indigo-600 !border-white hover:!shadow-lg transition-all">
                Guide de Conversion
            </x-ui.button>
        </div>
    </div>
</div>
@endsection
