@extends('admin.layout')

@section('title', 'Validation des Semsars')

@section('content')
    <div class="mb-8 items-end justify-between md:flex gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 leading-tight">Centre de Validation</h1>
            <p class="text-gray-600 font-medium">Revue des documents d'identité et approbation des Semsars</p>
        </div>
        <div class="mt-4 md:mt-0">
            <div class="px-5 py-3 bg-orange-50 text-orange-700 rounded-2xl text-xs font-black border border-orange-100 flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                </span>
                {{ $pendingSemsars->total() }} DEMANDES EN ATTENTE
            </div>
        </div>
    </div>

    {{-- Validation Table --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Semsar</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Document CIN</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Activité</th>
                        <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($pendingSemsars as $semsar)
                        <tr class="hover:bg-orange-50/30 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/10">
                                        <span class="text-white font-black text-base">{{ strtoupper(substr($semsar->name, 0, 1)) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-black text-gray-900">{{ $semsar->name }}</div>
                                        <div class="text-xs font-bold text-gray-400">{{ $semsar->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 border border-gray-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"/></svg>
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-gray-800">{{ $semsar->cin_number ?? 'Nouveau profil' }}</div>
                                        @if($semsar->cin_file_path)
                                            <a href="{{ Storage::url($semsar->cin_file_path) }}" target="_blank" class="text-[10px] font-black text-blue-600 uppercase hover:underline">Voir le justificatif →</a>
                                        @else
                                            <span class="text-[10px] font-black text-red-400 uppercase">Document manquant</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <span class="text-xs font-bold text-gray-500">{{ $semsar->listings_count }} annonces déposées</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.users.show', $semsar->id) }}" class="px-4 py-2 bg-gray-50 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-100 transition-all border border-gray-100">
                                        Analyser
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.verify', $semsar->id) }}">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl text-xs font-black hover:bg-green-700 transition-all shadow-lg shadow-green-600/20">
                                            Valider profil
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-emerald-50 rounded-3xl flex items-center justify-center text-emerald-400 mb-4 border border-emerald-100">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <h3 class="text-xl font-black text-gray-900 mb-1">Tout est en ordre !</h3>
                                    <p class="text-gray-400 font-bold">Aucun Semsar n'est en attente de validation pour le moment.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($pendingSemsars->hasPages())
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                {{ $pendingSemsars->links() }}
            </div>
        @endif
    </div>
@endsection
