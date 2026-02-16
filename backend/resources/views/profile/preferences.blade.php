@extends('layouts.app')

@section('title', 'Mes Préférences')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl font-black text-slate-900 mb-2 tracking-tight">Mes Préférences</h1>
            <p class="text-slate-500 font-medium">Personnalisez vos critères de recherche pour des alertes plus précises.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] p-8 sm:p-12 border border-slate-100 shadow-sm relative overflow-hidden">
            {{-- Background Accent --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50/50 rounded-bl-full -mr-16 -mt-16"></div>

            <form method="POST" action="{{ route('profile.update-preferences') }}" class="space-y-8 relative z-10">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h3 class="text-lg font-black text-slate-900 uppercase tracking-tight">Critères de base</h3>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Ville préférée</label>
                        <input type="text" name="preferred_city" value="{{ $preferences->preferred_city ?? '' }}" placeholder="Ex: Nador, Al Hoceima..."
                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Type de transaction</label>
                            <select name="preferred_type" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold appearance-none cursor-pointer">
                                <option value="">Tous les types</option>
                                <option value="vente" {{ ($preferences->preferred_type ?? '') === 'vente' ? 'selected' : '' }}>Vente</option>
                                <option value="location" {{ ($preferences->preferred_type ?? '') === 'location' ? 'selected' : '' }}>Location</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Catégorie de bien</label>
                            <select name="preferred_category" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold appearance-none cursor-pointer">
                                <option value="">Toutes les catégories</option>
                                <option value="appartement" {{ ($preferences->preferred_category ?? '') === 'appartement' ? 'selected' : '' }}>Appartement</option>
                                <option value="maison" {{ ($preferences->preferred_category ?? '') === 'maison' ? 'selected' : '' }}>Maison / Villa</option>
                                <option value="terrain" {{ ($preferences->preferred_category ?? '') === 'terrain' ? 'selected' : '' }}>Terrain</option>
                                <option value="local_commercial" {{ ($preferences->preferred_category ?? '') === 'local_commercial' ? 'selected' : '' }}>Local Commercial</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-6 border-t border-slate-50">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                        <h3 class="text-lg font-black text-slate-900 uppercase tracking-tight">Dimensions & Budget</h3>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Prix Min (DH)</label>
                            <input type="number" name="min_price" value="{{ $preferences->min_price ?? '' }}" min="0" placeholder="0"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Prix Max (DH)</label>
                            <input type="number" name="max_price" value="{{ $preferences->max_price ?? '' }}" min="0" placeholder="Illimité"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Surface Min (m²)</label>
                            <input type="number" name="min_surface" value="{{ $preferences->min_surface ?? '' }}" min="0" placeholder="0"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Surface Max (m²)</label>
                            <input type="number" name="max_surface" value="{{ $preferences->max_surface ?? '' }}" min="0" placeholder="Illimité"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-8">
                    <button type="submit" class="flex-[2] bg-slate-900 hover:bg-slate-800 text-white font-black py-5 rounded-2xl shadow-xl shadow-slate-200 transition-all uppercase tracking-widest text-sm active:scale-95">
                        Enregistrer les préférences
                    </button>
                    <a href="{{ route('profile.show') }}" class="flex-1 bg-slate-100 text-slate-600 font-black py-5 rounded-2xl text-center hover:bg-slate-200 transition-all uppercase tracking-widest text-sm active:scale-95">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
