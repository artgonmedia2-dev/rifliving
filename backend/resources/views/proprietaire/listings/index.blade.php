@extends('layouts.dashboard')

@section('title', 'Mes Annonces')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Propriétaire</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Mes Annonces</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Mon Parc Immobilier</h1>
            <p class="text-slate-500 font-medium">Gérez la visibilité et les performances de vos biens</p>
        </div>
        <x-ui.button variant="primary" tag="a" href="{{ route('proprietaire.listings.create') }}" icon="M12 4v16m8-8H4">
            Publier une Annonce
            <span class="hidden sm:inline ml-1 font-bold">Gratuitement</span>
        </x-ui.button>
    </div>

    {{-- Listings List --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Propriété', 'Type / Prix', 'Localisation', 'Statut', 'Performance', 'Actions'] as $header)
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
                                            <div class="max-w-[180px]">
                                                <p class="text-sm font-black text-[var(--aurora-text)] truncate">{{ $listing->title }}</p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ $listing->category }}</p>
                                            </div>
                                        </div>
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
                                        <p class="text-sm font-bold text-slate-600">{{ $listing->city }}</p>
                                        <p class="text-[10px] font-semibold text-slate-400">{{ $listing->district ?? 'Secteur Central' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <select onchange="updateStatus({{ $listing->id }}, this.value)" 
                                                class="text-[10px] font-black uppercase tracking-widest rounded-xl px-3 py-1.5 border border-slate-200 bg-white text-slate-700 focus:ring-2 focus:ring-[var(--aurora-primary)] focus:border-transparent transition-all">
                                            <option value="disponible" {{ $listing->status === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                            <option value="reserve" {{ $listing->status === 'reserve' ? 'selected' : '' }}>Réservé</option>
                                            <option value="vendu" {{ $listing->status === 'vendu' ? 'selected' : '' }}>Vendu</option>
                                            <option value="loue" {{ $listing->status === 'loue' ? 'selected' : '' }}>Loué</option>
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex items-center gap-2">
                                                <span class="w-1 h-1 bg-indigo-400 rounded-full"></span>
                                                <span class="text-[10px] font-black text-slate-400 uppercase">{{ $listing->bookings_count }} Demandes</span>
                                            </div>
                                            @if($listing->is_featured)
                                                <div class="flex items-center gap-2">
                                                    <span class="w-1 h-1 bg-amber-400 rounded-full"></span>
                                                    <span class="text-[10px] font-black text-amber-500 uppercase tracking-widest">En Vedette</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('proprietaire.listings.edit', $listing->id) }}" icon="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            
                                            <form method="POST" action="{{ route('proprietaire.listings.destroy', $listing->id) }}" onsubmit="return confirm('Confirmer la suppression ?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.button type="submit" variant="danger" size="xs" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucune annonce publiée</p>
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

<script>
    function updateStatus(listingId, status) {
        fetch(`/proprietaire/listings/${listingId}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => {
            if (response.ok) {
                location.reload();
            } else {
                throw new Error('Erreur réseau');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Erreur lors de la mise à jour du statut');
        });
    }
</script>
@endsection
