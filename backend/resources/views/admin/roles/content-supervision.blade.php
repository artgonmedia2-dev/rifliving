@extends('admin.layout')

@section('title', 'Supervision des Contenus')

@section('content')
    <div class="mb-8 items-end justify-between md:flex gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 leading-tight">Supervision des Flux</h1>
            <p class="text-gray-600 font-medium">Contrôle de la qualité des annonces et conformité des annonceurs</p>
        </div>
    </div>

    {{-- Content Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 mb-4 border border-amber-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Annonces non-conformes</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $listings->total() }}</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-4 border border-blue-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Qualité Moyenne</p>
            <h3 class="text-2xl font-black text-gray-900">85% (Simulé)</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-4 border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Modérations du jour</p>
            <h3 class="text-2xl font-black text-gray-900">24 (Simulé)</h3>
        </div>
    </div>

    {{-- Content Table --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Contenu suspect / à revoir</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Annonceur</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Raison potentiel</th>
                        <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($listings as $listing)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-14 h-10 bg-gray-100 rounded-xl overflow-hidden border border-gray-100 mr-4">
                                        @if($listing->photos && count($listing->photos) > 0)
                                            <img src="{{ Storage::url($listing->photos[0]) }}" alt="Thumb" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-gray-900">{{ $listing->title }}</div>
                                        <div class="text-[10px] font-bold text-gray-400 uppercase">{{ $listing->city }} • {{ $listing->status }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <div class="text-xs font-bold text-gray-700">{{ $listing->owner->name }}</div>
                                @if(!$listing->owner->is_verified)
                                    <span class="text-[9px] font-black text-orange-500 uppercase tracking-tighter">ANNOUNCEUR NON-VÉRIFIÉ</span>
                                @endif
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex flex-wrap gap-2">
                                    @if($listing->status !== 'disponible')
                                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[9px] font-black uppercase">Statut non-public</span>
                                    @endif
                                    @if(!$listing->owner->is_verified)
                                        <span class="px-2 py-0.5 bg-orange-50 text-orange-600 rounded text-[9px] font-black uppercase">Compte non-validé</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.listings.show', $listing->id) }}" class="px-4 py-2 bg-gray-50 text-gray-700 rounded-xl text-xs font-black hover:bg-gray-100 transition-all border border-gray-100">
                                        Inspecter
                                    </a>
                                    <form method="POST" action="{{ route('admin.listings.destroy', $listing->id) }}" onsubmit="return confirm('Bannir définitivement ce contenu ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-500 hover:text-red-700 rounded-xl transition-all border border-red-100">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center text-gray-300 mb-4 border border-gray-100">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <p class="text-gray-400 font-bold">Flux de contenu propre. Aucune anomalie détectée.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($listings->hasPages())
            <div class="px-8 py-6 bg-gray-50/50 border-t border-gray-50">
                {{ $listings->links() }}
            </div>
        @endif
    </div>
@endsection
