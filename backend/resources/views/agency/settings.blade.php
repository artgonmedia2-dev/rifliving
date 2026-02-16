@extends('layouts.dashboard')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl sm:text-3xl font-black font-display text-[var(--aurora-text)] tracking-tight">Paramètres</h1>
        <p class="text-sm font-semibold text-slate-500 mt-1">Configuration de {{ $agency->name }}</p>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 text-sm font-bold text-red-700">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('agency.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Main Form --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-[var(--aurora-border)] p-6 sm:p-8 space-y-6">
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-600">Informations générales</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Nom de l'agence *</label>
                            <input type="text" name="name" value="{{ old('name', $agency->name) }}" required {{ !$canManageSettings ? 'disabled' : '' }}
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all disabled:opacity-50 disabled:bg-slate-50">
                            @error('name') <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Email *</label>
                            <input type="email" name="email" value="{{ old('email', $agency->email) }}" required {{ !$canManageSettings ? 'disabled' : '' }}
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all disabled:opacity-50 disabled:bg-slate-50">
                            @error('email') <p class="text-xs text-red-500 font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Téléphone</label>
                            <input type="tel" name="phone" value="{{ old('phone', $agency->phone) }}" {{ !$canManageSettings ? 'disabled' : '' }}
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all disabled:opacity-50 disabled:bg-slate-50">
                        </div>
                        <div>
                            <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Ville</label>
                            <input type="text" name="city" value="{{ old('city', $agency->city) }}" {{ !$canManageSettings ? 'disabled' : '' }}
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all disabled:opacity-50 disabled:bg-slate-50">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Adresse</label>
                        <textarea name="address" rows="2" {{ !$canManageSettings ? 'disabled' : '' }}
                                  class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all disabled:opacity-50 disabled:bg-slate-50 resize-none">{{ old('address', $agency->address) }}</textarea>
                    </div>

                    @if($canManageSettings)
                        <div>
                            <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Logo</label>
                            <input type="file" name="logo" accept="image/*"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 transition-all">
                        </div>
                    @endif
                </div>

                @if($canManageSettings)
                    <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-8 py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/40 hover:bg-indigo-700 active:scale-[.97] transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Enregistrer
                    </button>
                @endif
            </div>

            {{-- Sidebar Info --}}
            <div class="space-y-6">
                {{-- Logo Preview --}}
                <div class="bg-white rounded-2xl border border-[var(--aurora-border)] p-6 text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl overflow-hidden bg-indigo-100 flex items-center justify-center">
                        @if($agency->logo)
                            <img src="{{ Storage::url($agency->logo) }}" class="w-full h-full object-cover" alt="{{ $agency->name }}">
                        @else
                            <span class="text-2xl font-black text-indigo-600">{{ strtoupper(substr($agency->name, 0, 2)) }}</span>
                        @endif
                    </div>
                    <h4 class="text-sm font-black text-slate-900">{{ $agency->name }}</h4>
                    <p class="text-[10px] font-bold text-slate-400 mt-1">{{ $agency->city ?? 'Non définie' }}</p>
                </div>

                {{-- Plan Info --}}
                <div class="bg-white rounded-2xl border border-[var(--aurora-border)] p-6">
                    <h4 class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-4">Abonnement</h4>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Plan</span>
                            <span class="text-xs font-black text-indigo-600 uppercase">{{ $agency->subscription_plan }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Max Agents</span>
                            <span class="text-xs font-bold text-slate-800">{{ $agency->max_agents }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Max Propriétés</span>
                            <span class="text-xs font-bold text-slate-800">{{ $agency->max_properties }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
