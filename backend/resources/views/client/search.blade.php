@extends('layouts.dashboard')

@section('title', 'Recherche Premium - Rifliving')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #map { height: 700px; width: 100%; border-radius: 2.5rem; overflow: hidden; z-index: 1; border: 1px solid var(--aurora-border); }
    .leaflet-popup-content-wrapper { border-radius: 2rem; padding: 0; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
    .leaflet-popup-content { margin: 0 !important; width: 280px !important; }
    .leaflet-container { font-family: inherit !important; background: #fafafa; }
    .custom-marker { filter: drop-shadow(0 10px 15px rgba(129, 140, 248, 0.4)); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .custom-marker:hover { transform: scale(1.1) translateY(-5px); }
</style>
@endpush

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Client</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Découverte</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up" x-data="{ view: 'grid', mapInitialized: false }">
    {{-- Results Summary & View Toggle --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-2">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Trouvez votre <span class="text-[var(--aurora-primary)] text-shadow-sm">perle rare</span>.</h1>
            <p class="text-slate-500 font-medium">Explorez <span class="font-black text-slate-900 tabular-nums">{{ $listings->total() }}</span> biens disponibles dans la région.</p>
        </div>
        
        <div class="flex items-center gap-4 bg-white/50 backdrop-blur-md p-2 rounded-[1.5rem] border border-slate-100 shadow-sm">
            <button @click="view = 'grid'" :class="view === 'grid' ? 'bg-[var(--aurora-primary)] text-white shadow-lg' : 'text-slate-400 hover:text-slate-600'" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                Mosaïque
            </button>
            <button @click="view = 'map'; if(!mapInitialized) { $nextTick(() => { initMap(); mapInitialized = true; }) }" :class="view === 'map' ? 'bg-[var(--aurora-primary)] text-white shadow-lg' : 'text-slate-400 hover:text-slate-600'" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                Carte
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Filters Sidebar --}}
        <aside class="lg:col-span-3">
            <x-ui.card padding="p-8" class="sticky top-28 !rounded-[2.5rem]">
                <form method="GET" action="{{ route('client.search') }}" class="space-y-6">
                    <div class="aurora-input-group">
                        <label class="aurora-label">Recherche</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ex: Villa, Vue mer..." class="aurora-input text-xs">
                    </div>

                    <div class="aurora-input-group">
                        <label class="aurora-label">Localisation</label>
                        <input type="text" name="city" value="{{ request('city') }}" placeholder="Toutes les villes" class="aurora-input text-xs">
                    </div>

                    <div class="aurora-input-group">
                        <label class="aurora-label">Transaction</label>
                        <select name="type" class="aurora-input aurora-select text-xs">
                            <option value="">Tous les types</option>
                            <option value="vente" {{ request('type') === 'vente' ? 'selected' : '' }}>Vente</option>
                            <option value="location" {{ request('type') === 'location' ? 'selected' : '' }}>Location</option>
                        </select>
                    </div>

                    <div class="aurora-input-group">
                        <label class="aurora-label">Budget (DH)</label>
                        <div class="grid grid-cols-2 gap-3">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="aurora-input text-[10px]">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="aurora-input text-[10px]">
                        </div>
                    </div>

                    <div class="pt-4 space-y-3">
                        <x-ui.button type="submit" class="w-full !py-4 shadow-lg" shadow="shadow-indigo-100">
                            Appliquer
                        </x-ui.button>
                        <a href="{{ route('client.search') }}" class="block px-6 py-3 text-center text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 transition-colors">
                            Réinitialiser
                        </a>
                    </div>
                </form>
            </x-ui.card>
        </aside>

        {{-- Results Area --}}
        <div class="lg:col-span-9 space-y-8">
            {{-- Map View --}}
            <div x-show="view === 'map'" x-cloak class="animate-fade-in-up">
                <div id="map" class="shadow-xl shadow-indigo-100/50"></div>
            </div>

            {{-- Grid View --}}
            <div x-show="view === 'grid'" class="animate-fade-in-up">
                @if($listings->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($listings as $listing)
                            <x-ui.card padding="p-4" class="group !rounded-[2.5rem] hover:shadow-2xl hover:shadow-indigo-100/50 transition-all duration-500 overflow-hidden">
                                {{-- Asset Preview --}}
                                <div class="relative h-64 rounded-[2rem] overflow-hidden mb-6">
                                    @if(!empty($listing->photos) && count($listing->photos) > 0)
                                        <img src="{{ Storage::url($listing->photos[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                                    @else
                                        <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-200">
                                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        </div>
                                    @endif

                                    <div class="absolute top-4 left-4 flex gap-2">
                                        <span class="bg-white/95 backdrop-blur-md px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest text-[var(--aurora-primary)] shadow-sm">
                                            {{ $listing->type }}
                                        </span>
                                    </div>
                                    
                                    <div class="absolute bottom-4 left-4">
                                        <div class="bg-slate-900/90 backdrop-blur-md px-5 py-2.5 rounded-2xl shadow-xl border border-white/10">
                                            <p class="text-white text-lg font-black tabular-nums">{{ number_format($listing->price, 0, ',', ' ') }} <span class="text-[9px] uppercase tracking-widest text-slate-400 ml-1">DH</span></p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Meta Info --}}
                                <div class="px-3 pb-2 space-y-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-1.5">
                                            <span class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">{{ $listing->category }}</span>
                                            <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $listing->city }}</span>
                                        </div>
                                        <h3 class="text-xl font-black text-slate-800 line-clamp-1 leading-none tracking-tight group-hover:text-[var(--aurora-primary)] transition-colors">{{ $listing->title }}</h3>
                                    </div>

                                    <div class="flex items-center justify-between py-4 border-y border-slate-50">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-700 tabular-nums">{{ $listing->surface ?: '--' }}</span>
                                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em]">Surface m²</span>
                                        </div>
                                        <div class="w-px h-6 bg-slate-100"></div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-black text-slate-700 tabular-nums">{{ $listing->rooms ?: '--' }}</span>
                                            <span class="text-[8px] font-black text-slate-400 uppercase tracking-[0.2em]">Pièces</span>
                                        </div>
                                        <div class="flex flex-col items-end">
                                            <x-layout.user-avatar :user="$listing->owner" size="h-6 w-6" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 pt-2">
                                        <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('client.listings.show', $listing->id) }}" class="uppercase tracking-widest">
                                            Détails
                                        </x-ui.button>
                                        <x-ui.button variant="primary" size="sm" tag="a" href="{{ route('client.listings.request-visit', $listing->id) }}" class="uppercase tracking-widest">
                                            Visiter
                                        </x-ui.button>
                                    </div>
                                </div>
                            </x-ui.card>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $listings->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-[3.5rem] p-24 text-center border border-slate-100 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-80 h-80 bg-[var(--aurora-primary-glow)] rounded-full blur-[100px] -mr-40 -mt-40"></div>
                        <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 text-slate-200">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <h3 class="text-3xl font-black text-slate-900 mb-2">Aucune correspondance</h3>
                        <p class="text-slate-500 font-medium text-lg mb-10 max-w-sm mx-auto">Nous n'avons trouvé aucun bien correspondant à vos filtres actuels.</p>
                        <x-ui.button variant="primary" tag="a" href="{{ route('client.search') }}" class="px-12">
                            Réinitialiser la recherche
                        </x-ui.button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    let map;
    let markers = [];

    function initMap() {
        if (map) return;

        map = L.map('map', {
            zoomControl: false,
            attributionControl: false
        }).setView([35.187, -2.932], 12);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19
        }).addTo(map);

        L.control.zoom({ position: 'bottomright' }).addTo(map);

        const listings = @json($listings->items());
        const bounds = [];

        listings.forEach(listing => {
            if (listing.latitude && listing.longitude) {
                const lat = parseFloat(listing.latitude);
                const lng = parseFloat(listing.longitude);
                
                const auraIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `
                        <div class="group/pin relative flex items-center justify-center">
                            <div class="w-12 h-12 bg-white rounded-2xl shadow-xl border-2 border-[var(--aurora-primary)] p-1 overflow-hidden transition-transform duration-300 group-hover/pin:scale-110">
                                <img src="${listing.photos && listing.photos.length > 0 ? '/storage/' + listing.photos[0] : 'https://via.placeholder.com/300'}" 
                                     class="w-full h-full object-cover rounded-xl">
                            </div>
                            <div class="absolute -bottom-2 w-4 h-4 bg-white border-b-2 border-r-2 border-[var(--aurora-primary)] rotate-45 rounded-sm"></div>
                        </div>
                    `,
                    iconSize: [48, 48],
                    iconAnchor: [24, 60],
                    popupAnchor: [0, -60]
                });

                const popupHtml = `
                    <div class="w-full relative overflow-hidden rounded-2xl">
                        <div class="relative h-40">
                             <img src="${listing.photos && listing.photos.length > 0 ? '/storage/' + listing.photos[0] : 'https://via.placeholder.com/300'}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4 space-y-3">
                            <div>
                                <h4 class="text-xs font-black text-slate-900 truncate uppercase mt-1 tracking-tight">${listing.title}</h4>
                                <p class="text-[10px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">${listing.city}</p>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-slate-900 font-extrabold text-lg tracking-tighter">${new Intl.NumberFormat('fr-FR').format(listing.price)} <span class="text-[9px] text-slate-400">DH</span></p>
                                <a href="/client/listings/${listing.id}" class="bg-[var(--aurora-primary)] text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100">Explorer</a>
                            </div>
                        </div>
                    </div>
                `;

                const marker = L.marker([lat, lng], { icon: auraIcon })
                    .addTo(map)
                    .bindPopup(popupHtml);
                
                markers.push(marker);
                bounds.push([lat, lng]);
            }
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [80, 80] });
        }
    }
</script>
@endpush
@endsection
