@extends('layouts.dashboard')

@section('title', 'Gestion des Annonces')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Catalogue Immobiler</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Gestion du Parc Immobilier</h1>
            <p class="text-slate-500 font-medium">Modération et pilotage des annonces actives</p>
        </div>
        <div class="flex gap-3">
            <x-ui.badge type="success" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span>
                {{ $listings->total() }} Annonces
            </x-ui.badge>
            <x-ui.badge type="premium" class="px-4 py-2 border-slate-200">
                <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                @php $featuredCount = \App\Models\Listing::where('is_featured', true)->count(); @endphp
                {{ $featuredCount }} Vedettes
            </x-ui.badge>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card padding="p-4">
        <form method="GET" action="{{ route('admin.listings.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Titre, ville, district, ID..." 
                       class="aurora-input pl-11 !py-3">
            </div>
            
            <div class="md:col-span-2">
                <select name="type" class="aurora-input aurora-select !py-3">
                    <option value="">Tous les types</option>
                    <option value="vente" {{ request('type') === 'vente' ? 'selected' : '' }}>Vente</option>
                    <option value="location" {{ request('type') === 'location' ? 'selected' : '' }}>Location</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="category" class="aurora-input aurora-select !py-3">
                    <option value="">Toutes catégories</option>
                    <option value="appartement" {{ request('category') === 'appartement' ? 'selected' : '' }}>Appartement</option>
                    <option value="maison" {{ request('category') === 'maison' ? 'selected' : '' }}>Maison</option>
                    <option value="terrain" {{ request('category') === 'terrain' ? 'selected' : '' }}>Terrain</option>
                    <option value="bureau" {{ request('category') === 'bureau' ? 'selected' : '' }}>Bureau</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <x-ui.button type="submit" class="w-full !py-3">
                    Actualiser
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Listings List --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Propriété', 'Annonceur', 'Type / Prix', 'Statut', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($listings as $listing)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-12 bg-slate-100 rounded-xl overflow-hidden border border-slate-100 group-hover:scale-105 transition-transform shadow-sm">
                                                @if($listing->photos && count($listing->photos) > 0)
                                                    <img src="{{ Storage::url($listing->photos[0]) }}" alt="Thumb" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-[var(--aurora-text)] flex items-center gap-2">
                                                    {{ $listing->title }}
                                                    @if($listing->is_featured)
                                                        <span class="text-amber-400" title="En vedette">
                                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                                        </span>
                                                    @endif
                                                </p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ $listing->city }} • {{ $listing->category }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-bold text-slate-600">{{ $listing->owner->name }}</p>
                                        <p class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">{{ $listing->owner->role }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-[var(--aurora-text)]">{{ number_format($listing->price, 0, ',', ' ') }} DH</span>
                                            <span class="text-[10px] font-black uppercase tracking-widest {{ $listing->type === 'vente' ? 'text-indigo-500' : 'text-emerald-500' }}">
                                                {{ $listing->type }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-ui.badge type="{{ $listing->status === 'disponible' ? 'success' : ($listing->status === 'reserve' ? 'warning' : 'info') }}">
                                            {{ $listing->status }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('admin.listings.show', $listing->id) }}" icon="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            
                                            <form method="POST" action="{{ route('admin.listings.toggle-featured', $listing->id) }}" class="inline">
                                                @csrf
                                                <x-ui.button type="submit" variant="ghost" size="xs" class="{{ $listing->is_featured ? '!bg-amber-50 !text-amber-500' : '' }}" icon="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                            </form>

                                            <form method="POST" action="{{ route('admin.listings.destroy', $listing->id) }}" onsubmit="return confirm('Confirmer la suppression ?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.button type="submit" variant="danger" size="xs" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune annonce trouvée</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($listings->hasPages())
            <div class="px-6 py-4 border-t border-[var(--aurora-divider)]">
                {{ $listings->links() }}
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
