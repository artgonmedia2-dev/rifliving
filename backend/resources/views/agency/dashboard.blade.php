@extends('layouts.dashboard')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black font-display text-[var(--aurora-text)] tracking-tight">
                {{ $agency->name }}
            </h1>
            <p class="text-sm font-semibold text-slate-500 mt-1">
                Tableau de bord de l'agence · <span class="capitalize text-indigo-600">{{ $agencyRole }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest
                {{ $agency->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $agency->status === 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                {{ $agency->status === 'active' ? 'Active' : 'Suspendue' }}
            </span>
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-indigo-50 text-indigo-600">
                {{ ucfirst($agency->subscription_plan) }}
            </span>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @php
            $statCards = [
                ['label' => 'Membres', 'value' => $stats['members_count'], 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'indigo', 'max' => $agency->max_agents],
                ['label' => 'Annonces', 'value' => $stats['listings_count'], 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'violet', 'max' => $agency->max_properties],
                ['label' => 'Réservations', 'value' => $stats['bookings_count'], 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'emerald', 'max' => null],
                ['label' => 'Messages', 'value' => $stats['messages_count'], 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'color' => 'amber', 'max' => null],
            ];
        @endphp
        @foreach($statCards as $stat)
            <div class="bg-white rounded-2xl border border-[var(--aurora-border)] p-5 sm:p-6 hover:shadow-lg hover:shadow-{{ $stat['color'] }}-100/30 transition-all duration-300 group">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-11 h-11 rounded-xl bg-{{ $stat['color'] }}-50 flex items-center justify-center text-{{ $stat['color'] }}-500 group-hover:bg-{{ $stat['color'] }}-500 group-hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                    </div>
                    @if($stat['max'])
                        <span class="text-[10px] font-bold text-slate-400">/ {{ $stat['max'] }}</span>
                    @endif
                </div>
                <div class="text-2xl sm:text-3xl font-black font-display text-[var(--aurora-text)]">{{ $stat['value'] }}</div>
                <div class="text-[10px] font-extrabold uppercase tracking-[.18em] text-slate-400 mt-1">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Members --}}
        <div class="bg-white rounded-2xl border border-[var(--aurora-border)] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[var(--aurora-border)]">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-600">Équipe</h3>
                <a href="{{ route('agency.team') }}" class="text-[10px] font-extrabold uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition-colors">
                    Gérer →
                </a>
            </div>
            <div class="divide-y divide-[var(--aurora-border)]">
                @forelse($members as $member)
                    <div class="flex items-center gap-3 px-6 py-3.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-black shrink-0">
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ $member->name }}</p>
                            <p class="text-[10px] font-semibold text-slate-400">{{ $member->email }}</p>
                        </div>
                        <span class="text-[9px] font-extrabold uppercase tracking-widest px-2 py-1 rounded-full
                            {{ $member->pivot->agency_role === 'owner' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-500' }}">
                            {{ $member->pivot->agency_role }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400 font-medium">Aucun membre pour le moment.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent Listings --}}
        <div class="bg-white rounded-2xl border border-[var(--aurora-border)] overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-[var(--aurora-border)]">
                <h3 class="text-sm font-black uppercase tracking-widest text-slate-600">Dernières Annonces</h3>
            </div>
            <div class="divide-y divide-[var(--aurora-border)]">
                @forelse($recentListings as $listing)
                    <div class="flex items-center gap-3 px-6 py-3.5">
                        <div class="w-12 h-10 rounded-lg overflow-hidden bg-slate-100 shrink-0">
                            <img src="{{ $listing->photos ? Storage::url($listing->photos[0]) : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=100&q=60' }}"
                                 class="w-full h-full object-cover" loading="lazy" alt="">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ $listing->title }}</p>
                            <p class="text-[10px] font-semibold text-slate-400">{{ $listing->city }} · {{ number_format($listing->price, 0, ',', ' ') }} DH</p>
                        </div>
                        <span class="text-[9px] font-extrabold uppercase tracking-widest px-2 py-1 rounded-full bg-indigo-50 text-indigo-500">
                            {{ $listing->type }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400 font-medium">Aucune annonce pour le moment.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
