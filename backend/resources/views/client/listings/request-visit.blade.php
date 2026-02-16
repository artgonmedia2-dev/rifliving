@extends('layouts.dashboard')

@section('title', 'Demander une visite')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Découverte</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Planification Visite</span>
    </li>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-8 animate-fade-in-up">
    {{-- Property Context Header --}}
    <div class="flex items-center gap-6 p-6 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-slate-100 shadow-sm mb-8">
        <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0 shadow-lg">
            @if(!empty($listing->photos) && count($listing->photos) > 0)
                <img src="{{ Storage::url($listing->photos[0]) }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
            @endif
        </div>
        <div>
            <p class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">{{ $listing->category }} • {{ $listing->city }}</p>
            <h2 class="text-xl font-black text-slate-800 leading-tight uppercase tracking-tight">{{ $listing->title }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">Géré par {{ $listing->owner->name }}</p>
        </div>
    </div>

    <x-ui.card title="Planifier ma visite" subtitle="Proposez un créneau horaire à l'expert" class="!rounded-[3rem] shadow-2xl shadow-indigo-100/50">
        <form method="POST" action="{{ route('client.listings.request-visit.post', $listing->id) }}" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="aurora-input-group md:col-span-2">
                    <label class="aurora-label">Date et heure souhaitées <span class="text-red-500">*</span></label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[var(--aurora-primary)] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <input type="datetime-local" name="requested_date" required min="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                            class="aurora-input !pl-14 text-sm font-black">
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-wide">Note: Les visites doivent être planifiées au moins 24h à l'avance.</p>
                </div>

                <div class="aurora-input-group md:col-span-2">
                    <label class="aurora-label">Message d'accompagnement (optionnel)</label>
                    <textarea name="message" rows="5" placeholder="Précisez vos attentes ou posez une question préalable..."
                        class="aurora-input !rounded-[1.5rem] resize-none"></textarea>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row gap-4">
                <x-ui.button type="submit" class="flex-1 !py-4 shadow-xl" shadow="shadow-emerald-100">
                    Confirmer la Demande
                </x-ui.button>
                <x-ui.button variant="secondary" tag="a" href="{{ route('client.listings.show', $listing->id) }}" class="flex-1 !py-4">
                    Annuler
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <div class="p-8 bg-indigo-600 rounded-[2.5rem] text-white flex items-center gap-6 shadow-xl">
        <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-md border border-white/20 shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <div class="space-y-1">
            <h4 class="text-lg font-black uppercase tracking-tight">Traitement Prioritaire</h4>
            <p class="text-indigo-100 text-xs font-medium leading-relaxed">Votre demande sera immédiatement transmise à l'expert en charge. Vous recevrez une notification dès la confirmation du créneau.</p>
        </div>
    </div>
</div>
@endsection
