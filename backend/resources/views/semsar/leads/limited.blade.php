@extends('layouts.dashboard')

@section('title', 'Leads - Accès Limité')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Semsar</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Leads</span>
    </li>
@endsection

@section('content')
<div class="max-w-3xl mx-auto py-12">
    {{-- Lock Icon --}}
    <div class="text-center mb-10">
        <div class="relative w-24 h-24 mx-auto mb-6">
            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-purple-100 to-indigo-100 animate-pulse"></div>
            <div class="absolute inset-2 rounded-full bg-white flex items-center justify-center shadow-inner">
                <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
        </div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-3" style="font-family: 'Outfit', sans-serif;">
            Accès aux Leads <span class="text-indigo-500">Limité</span>
        </h1>
        <p class="text-base text-slate-500 font-medium max-w-md mx-auto leading-relaxed">
            {{ $message }}
        </p>
    </div>

    {{-- Upgrade Card --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 sm:p-10">
            {{-- What you get with Pro --}}
            <h2 class="text-lg font-bold text-slate-900 mb-6">Ce que vous obtenez avec le Plan Pro</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Leads Illimités</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Accès à toutes les demandes de visite</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Badge Vérifié</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Gagnez la confiance des clients</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Priorité de Contact</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Soyez le premier contacté</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Support Prioritaire</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Assistance dédiée 24/7</p>
                    </div>
                </div>
            </div>

            {{-- CTA --}}
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('pricing') }}" 
                   class="flex-1 flex items-center justify-center gap-2 px-8 py-4 rounded-2xl text-sm font-bold text-white transition-all duration-300 hover:shadow-xl hover:scale-[1.02] active:scale-[0.98]"
                   style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover)); box-shadow: 0 6px 20px rgba(129, 140, 248, 0.3);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Passer au Plan Pro
                </a>
                <a href="{{ route('semsar.dashboard') }}" 
                   class="flex items-center justify-center gap-2 px-6 py-4 rounded-2xl text-sm font-bold text-slate-500 bg-slate-50 hover:bg-slate-100 transition-all border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Retour au Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
