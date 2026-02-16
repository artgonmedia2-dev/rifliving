@extends('layouts.app')

@section('title', 'Messages Semsar')

@section('content')
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight leading-none mb-2">Messagerie</h1>
            <p class="text-slate-500 font-bold tracking-wide uppercase text-[11px]">Échanges avec vos clients</p>
        </div>
        <a href="{{ route('semsar.dashboard') }}" class="text-sm font-black text-blue-600 hover:text-blue-700 uppercase tracking-widest flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Retour
        </a>
    </div>

    <div class="bg-white p-12 rounded-[3.5rem] border border-slate-100 shadow-sm text-center">
        <div class="w-20 h-20 bg-pink-50 text-pink-500 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <h3 class="text-2xl font-black text-slate-900 mb-3">Centre de messagerie</h3>
        <p class="text-slate-500 font-bold max-w-md mx-auto leading-relaxed">Utilisez le système de messagerie intégré pour communiquer en temps réel avec les clients intéressés par vos biens.</p>
        <div class="mt-8">
            <a href="{{ route('chat.index') }}" class="px-8 py-4 bg-slate-900 text-white rounded-2xl text-sm font-black hover:bg-pink-600 transition-all shadow-xl shadow-slate-100 uppercase tracking-widest">Ouvrir le chat global</a>
        </div>
    </div>
</div>
@endsection
