@extends('layouts.dashboard')

@section('title', 'Contacter l\'expert')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Expert</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Messagerie Directe</span>
    </li>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-8 animate-fade-in-up">
    {{-- Expert Header --}}
    <div class="flex items-center gap-6 p-6 bg-white/50 backdrop-blur-md rounded-[2.5rem] border border-slate-100 shadow-sm mb-8">
        <x-layout.user-avatar :user="$listing->owner" size="h-20 w-20" />
        <div>
            <p class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">Conseiller Rifliving</p>
            <h2 class="text-xl font-black text-slate-800 leading-tight tracking-tight">{{ $listing->owner->name }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">Sujet : {{ $listing->title }}</p>
        </div>
    </div>

    <x-ui.card title="Message à l'expert" subtitle="Posez vos questions sur ce bien immobilier" class="!rounded-[3rem] shadow-2xl shadow-indigo-100/50">
        <form method="POST" action="{{ route('client.send-message', $listing->id) }}" class="space-y-8">
            @csrf

            <div class="aurora-input-group">
                <label class="aurora-label">Votre message <span class="text-red-500">*</span></label>
                <textarea name="message" rows="8" required placeholder="Bonjour, je souhaiterais obtenir plus de précisions sur ce bien..."
                    class="aurora-input !rounded-[1.5rem] resize-none"></textarea>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row gap-4">
                <x-ui.button type="submit" class="flex-1 !py-4 shadow-xl" shadow="shadow-indigo-100">
                    Envoyer le Message
                </x-ui.button>
                <x-ui.button variant="secondary" tag="a" href="{{ route('client.listings.show', $listing->id) }}" class="flex-1 !py-4">
                    Annuler
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    <div class="p-8 bg-slate-900 rounded-[2.5rem] text-white flex items-center gap-6 shadow-xl">
        <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-md border border-white/10 shrink-0">
             <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <div class="space-y-1">
            <h4 class="text-lg font-black uppercase tracking-tight">Réponse garantie</h4>
            <p class="text-slate-400 text-xs font-medium leading-relaxed">Nos experts s'engagent à traiter vos demandes sous 4 heures ouvrées. Vous retrouverez l'historique dans votre messagerie.</p>
        </div>
    </div>
</div>
@endsection
