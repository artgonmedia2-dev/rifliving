@extends('layouts.dashboard')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">

    {{-- Header --}}
    <div class="text-center space-y-3">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600 shadow-lg shadow-indigo-100/50">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black font-display text-[var(--aurora-text)] tracking-tight">Créer votre Agence</h1>
        <p class="text-sm font-medium text-slate-500 max-w-md mx-auto">
            Lancez votre agence immobilière sur Rifliving et commencez à gérer votre équipe, vos annonces et vos clients.
        </p>
    </div>

    {{-- Flash Messages --}}
    @if(session('info'))
        <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-3 text-sm font-bold text-blue-700">{{ session('info') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 text-sm font-bold text-red-700">{{ session('error') }}</div>
    @endif

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-[var(--aurora-border)] p-6 sm:p-8 space-y-6">

        <form method="POST" action="{{ route('agency.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Nom de l'agence *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Rif Immobilier"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
                @error('name') <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Email professionnel *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="contact@agence.ma"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
                    @error('email') <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Téléphone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="06 XX XX XX XX"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Ville</label>
                    <input type="text" name="city" value="{{ old('city') }}" placeholder="Ex: Nador"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
                </div>
                <div>
                    <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Logo</label>
                    <input type="file" name="logo" accept="image/*"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Adresse</label>
                <textarea name="address" rows="2" placeholder="Adresse complète..."
                          class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all resize-none">{{ old('address') }}</textarea>
            </div>

            {{-- Plan Info --}}
            <div class="bg-indigo-50/50 rounded-xl p-5 border border-indigo-100">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-indigo-800 mb-1">Plan Gratuit inclus</p>
                        <p class="text-xs font-medium text-indigo-600/70">Vous commencez avec le plan gratuit : jusqu'à <strong>5 agents</strong> et <strong>50 propriétés</strong>. Vous pourrez upgrader à tout moment.</p>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/40 hover:bg-indigo-700 active:scale-[.97] transition-all">
                Créer mon agence
            </button>
        </form>
    </div>
</div>
@endsection
