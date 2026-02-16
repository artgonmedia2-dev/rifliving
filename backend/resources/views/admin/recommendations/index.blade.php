@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Moteur de Recommandation</h1>
            <p class="text-slate-500 text-sm">Gérez les algorithmes et surveillez l'engagement des utilisateurs.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Configuration des Poids -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="font-bold text-slate-800">Poids de l'Algorithme</h2>
                </div>
                <form action="{{ route('admin.recommendations.update-weights') }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        @foreach($configs as $config)
                        <div>
                            <div class="flex justify-between mb-2">
                                <label class="text-sm font-semibold text-slate-700">{{ str_replace('_', ' ', str_replace('weight_', '', $config->key)) }}</label>
                                <span class="text-xs font-bold text-indigo-600">{{ $config->value * 100 }}%</span>
                            </div>
                            <input type="range" name="weights[{{ $config->key }}]" 
                                   min="0" max="1" step="0.05" value="{{ $config->value }}"
                                   class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                            <p class="mt-1 text-[10px] text-slate-400 italic">{{ $config->description }}</p>
                        </div>
                        @endforeach
                    </div>

                    <button type="submit" class="mt-8 w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-200">
                        Enregistrer les Poids
                    </button>
                </form>
            </div>
        </div>

        <!-- Statistiques et Performance -->
        <div class="lg:col-span-2 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Vues Totales</p>
                    <h3 class="text-3xl font-black text-slate-800">{{ number_format($stats['total_views']) }}</h3>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Favoris Enregistrés</p>
                    <h3 class="text-3xl font-black text-slate-800">{{ number_format($stats['total_favorites']) }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="font-bold text-slate-800">Propriétés les plus Populaires</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold">
                                <th class="px-6 py-4">Propriété</th>
                                <th class="px-6 py-4">Ville</th>
                                <th class="px-6 py-4">Type</th>
                                <th class="px-6 py-4">Nombre de Vues</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($stats['top_properties'] as $listing)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700">{{ $listing->title }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $listing->city }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-full {{ $listing->type === 'vente' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ strtoupper($listing->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-slate-100 h-2 rounded-full overflow-hidden">
                                            <div class="bg-indigo-500 h-full" style="width: {{ min(100, ($listing->views_count / max(1, $stats['total_views'])) * 500) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-slate-700">{{ $listing->views_count }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
