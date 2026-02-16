@extends('layouts.app')

@section('title', 'Historique des Visites')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2 tracking-tight">Mes Visites</h1>
                <p class="text-slate-500 font-medium text-lg">Suivez l'état de vos demandes de visite sur Rifliving.</p>
            </div>
            <a href="{{ route('client.search') }}" class="inline-flex items-center gap-2 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl active:scale-95 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Trouver un autre bien
            </a>
        </div>

        @if($bookings->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($bookings as $booking)
                    <div class="bg-white rounded-[2.5rem] p-6 sm:p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all group overflow-hidden relative">
                        {{-- Background Accent for Status --}}
                        <div class="absolute top-0 right-0 w-32 h-32 opacity-5 pointer-events-none transition-all group-hover:scale-110
                            {{ $booking->status === 'confirme' ? 'bg-green-600' : ($booking->status === 'en_attente' ? 'bg-yellow-600' : 'bg-red-600') }} 
                            rounded-bl-full -mr-16 -mt-16"></div>

                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 relative z-10">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-lg">#{{ $booking->id }}</span>
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest 
                                        {{ $booking->status === 'confirme' ? 'bg-green-50 text-green-600' : ($booking->status === 'en_attente' ? 'bg-yellow-50 text-yellow-600' : 'bg-red-50 text-red-600') }}">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-black text-slate-900 mb-4 group-hover:text-indigo-600 transition-colors">{{ $booking->listing->title ?? 'Annonce indisponible' }}</h3>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex items-center gap-3 text-slate-500 font-bold text-sm">
                                        <div class="w-8 h-8 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        {{ $booking->requested_date->format('d/m/Y') }} à {{ $booking->requested_date->format('H:i') }}
                                    </div>
                                    <div class="flex items-center gap-3 text-slate-500 font-bold text-sm">
                                        <div class="w-8 h-8 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </div>
                                        Propriétaire: {{ $booking->listing->owner->name ?? 'N/A' }}
                                    </div>
                                </div>

                                @if($booking->message)
                                    <div class="mt-6 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                        <p class="text-xs text-slate-400 font-black uppercase tracking-widest mb-1">Votre message:</p>
                                        <p class="text-sm text-slate-600 font-medium italic underline decoration-slate-200 underline-offset-4 leading-relaxed">"{{ $booking->message }}"</p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-row lg:flex-col gap-3">
                                <a href="{{ route('client.listings.show', $booking->listing_id) }}" class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-slate-900 text-white px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-slate-800 transition-all">
                                    L'annonce
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <a href="{{ route('chat.show', $booking->listing->user_id) }}" class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-indigo-50 text-indigo-600 px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-indigo-600 hover:text-white transition-all">
                                    Message
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="bg-white rounded-[3rem] p-16 text-center border border-slate-100 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
                <div class="w-24 h-24 bg-blue-50 rounded-[2.5rem] flex items-center justify-center mx-auto mb-8 text-blue-600 shadow-xl shadow-blue-100/50">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-3 tracking-tight">Aucune visite</h3>
                <p class="text-slate-500 font-medium text-lg mb-10 max-w-md mx-auto">Commencez à explorer nos annonces exclusives à Nador et Al Hoceima pour planifier votre première visite.</p>
                <a href="{{ route('client.search') }}" class="inline-flex items-center gap-3 bg-indigo-600 text-white font-black px-10 py-5 rounded-[2rem] hover:bg-indigo-700 transition-all shadow-2xl shadow-indigo-200 uppercase tracking-widest text-sm active:scale-95">
                    Découvrir les annonces
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
