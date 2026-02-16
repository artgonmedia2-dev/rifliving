@extends('layouts.frontend')

@section('title', 'Mon Plan — Rifliving')

@section('content')

<section class="py-12 sm:py-16 bg-slate-50/50">
    <div class="max-w-5xl mx-auto px-5 sm:px-8">

        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-3xl font-black font-display text-slate-900 mb-2">Mon Abonnement</h1>
            <p class="text-slate-500 font-medium">Gérez votre plan et votre facturation</p>
        </div>

        {{-- Success / Info Messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="mb-6 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-sm font-bold flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('info') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ═══════ Current Plan Card ═══════ --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[.2em]">Plan Actuel</h2>
                        @php
                            $planLabel = $user->currentPlanLabel();
                            $isPaid = $planLabel !== 'Gratuit';
                        @endphp
                        <span class="px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest
                            {{ $isPaid ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $planLabel }}
                        </span>
                    </div>

                    <div class="flex items-baseline gap-3 mb-6">
                        @if($subscription && $subscription->isPremium())
                            <span class="text-5xl font-black font-display text-slate-900">{{ number_format($subscription->price, 0) }}</span>
                            <span class="text-lg font-bold text-slate-400">{{ $currency }}/mois</span>
                        @else
                            <span class="text-5xl font-black font-display text-slate-900">0</span>
                            <span class="text-lg font-bold text-slate-400">{{ $currency }}</span>
                        @endif
                    </div>

                    @if($subscription && $subscription->isPremium())
                        <div class="flex items-center gap-6 text-xs font-bold text-slate-500 mb-8">
                            <span>Début : {{ $subscription->starts_at?->format('d/m/Y') ?? '-' }}</span>
                            <span>•</span>
                            <span>Fin : {{ $subscription->ends_at?->format('d/m/Y') ?? 'Permanent' }}</span>
                        </div>
                    @endif

                    {{-- Usage Bar --}}
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-black text-slate-600">{{ $usage['label'] }}</span>
                            <span class="text-xs font-black text-slate-400">
                                {{ $usage['used'] }} / {{ $usage['limit'] === -1 ? '∞' : $usage['limit'] }}
                            </span>
                        </div>
                        @if($usage['limit'] !== -1 && $usage['limit'] > 0)
                            @php $percent = min(100, ($usage['used'] / $usage['limit']) * 100); @endphp
                            <div class="w-full bg-slate-200 rounded-full h-3">
                                <div class="h-3 rounded-full transition-all {{ $percent >= 100 ? 'bg-red-500' : ($percent >= 75 ? 'bg-amber-500' : 'bg-indigo-500') }}" 
                                     style="width: {{ $percent }}%"></div>
                            </div>
                            @if($percent >= 100)
                                <p class="mt-3 text-xs font-bold text-red-600">⚠️ Limite atteinte — Passez au plan supérieur</p>
                            @endif
                        @else
                            <div class="w-full bg-slate-200 rounded-full h-3">
                                <div class="h-3 rounded-full bg-indigo-500 w-1/4"></div>
                            </div>
                            @if($usage['limit'] === -1)
                                <p class="mt-3 text-xs font-bold text-indigo-600">✦ Accès illimité</p>
                            @endif
                        @endif
                    </div>

                    {{-- CTA --}}
                    @if(!$isPaid)
                        <a href="{{ route('subscription.upgrade') }}" class="mt-8 block w-full text-center py-4 rounded-2xl bg-indigo-600 text-white text-xs font-black uppercase tracking-widest shadow-lg shadow-indigo-200/60 hover:bg-indigo-700 active:scale-[.98] transition-all">
                            🚀 Passer au {{ $user->role === 'proprietaire' ? 'Premium' : 'Pro' }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- ═══════ Sidebar ═══════ --}}
            <div class="space-y-6">
                {{-- Pending Request --}}
                @if($pendingRequest)
                    <div class="bg-amber-50 rounded-3xl p-6 border border-amber-200">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-xs font-black text-amber-800 uppercase tracking-widest">Demande en cours</h3>
                        </div>
                        <p class="text-sm font-semibold text-amber-700">
                            Votre demande de passage au plan <strong>{{ ucfirst($pendingRequest->target_plan) }}</strong> est en cours de traitement.
                        </p>
                        <p class="text-[10px] font-bold text-amber-500 mt-2">
                            Soumise le {{ $pendingRequest->created_at->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                @endif

                {{-- Features of current plan --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[.2em] mb-5">Inclus dans votre plan</h3>
                    @php
                        $currentPlanKey = $isPaid ? ($user->role === 'proprietaire' ? 'premium' : 'pro') : 'gratuit';
                        $features = config("plans.{$user->role}.{$currentPlanKey}.features", []);
                    @endphp
                    <ul class="space-y-3">
                        @foreach($features as $feature)
                        <li class="flex items-center gap-3 text-sm font-semibold text-slate-600">
                            <svg class="w-4 h-4 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Quick Links --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[.2em] mb-5">Liens rapides</h3>
                    <div class="space-y-2">
                        <a href="{{ route('pricing') }}" class="flex items-center gap-3 text-sm font-semibold text-slate-600 py-2 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Voir tous les plans
                        </a>
                        @if($user->role === 'proprietaire')
                            <a href="{{ route('proprietaire.dashboard') }}" class="flex items-center gap-3 text-sm font-semibold text-slate-600 py-2 hover:text-indigo-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Mon Dashboard
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
