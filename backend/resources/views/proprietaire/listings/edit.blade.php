@extends('layouts.dashboard')

@section('title', 'Modifier l\'Annonce')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Propriétaire</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Mise à jour Annonce</span>
    </li>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Édition du Bien</h1>
            <p class="text-slate-500 font-medium">Actualisez les caractéristiques et les visuels de votre annonce</p>
        </div>
        <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('proprietaire.listings.index') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
            Retour
        </x-ui.button>
    </div>

    <form method="POST" action="{{ route('proprietaire.listings.update', $listing->id) }}" enctype="multipart/form-data" class="space-y-8" id="listing-form">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Form Fields --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Basic Info --}}
                <x-ui.card title="Identité du Bien" subtitle="Informations descriptives principales">
                    <div class="space-y-6">
                        <div class="aurora-input-group">
                            <label for="title" class="aurora-label">Titre de l'annonce <span class="text-red-500">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title', $listing->title) }}" required 
                                class="aurora-input @error('title') border-red-500 @enderror">
                            @error('title') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="aurora-input-group">
                            <label for="description" class="aurora-label">Description détaillée</label>
                            <textarea id="description" name="description" rows="5"
                                class="aurora-input min-h-[150px] @error('description') border-red-500 @enderror">{{ old('description', $listing->description) }}</textarea>
                            @error('description') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="aurora-input-group">
                                <label for="type" class="aurora-label">Type de transaction <span class="text-red-500">*</span></label>
                                <select id="type" name="type" required class="aurora-input aurora-select">
                                    <option value="vente" {{ old('type', $listing->type) === 'vente' ? 'selected' : '' }}>Vente</option>
                                    <option value="location" {{ old('type', $listing->type) === 'location' ? 'selected' : '' }}>Location</option>
                                </select>
                            </div>

                            <div class="aurora-input-group">
                                <label for="category" class="aurora-label">Catégorie de bien <span class="text-red-500">*</span></label>
                                <select id="category" name="category" required class="aurora-input aurora-select">
                                    <option value="appartement" {{ old('category', $listing->category) === 'appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="maison" {{ old('category', $listing->category) === 'maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="terrain" {{ old('category', $listing->category) === 'terrain' ? 'selected' : '' }}>Terrain</option>
                                    <option value="local_commercial" {{ old('category', $listing->category) === 'local_commercial' ? 'selected' : '' }}>Local Commercial</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                {{-- Specs --}}
                <x-ui.card title="Spécificités & Prix" subtitle="Données techniques et valorisation">
                    <div class="space-y-6">
                        <div class="aurora-input-group">
                            <label for="price" class="aurora-label">Prix (DH) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" id="price" name="price" value="{{ old('price', $listing->price) }}" required min="0" step="1"
                                    class="aurora-input pl-12">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 font-bold">DH</div>
                            </div>
                            @error('price') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="aurora-input-group">
                                <label for="surface" class="aurora-label">Surface (m²)</label>
                                <input type="number" id="surface" name="surface" value="{{ old('surface', $listing->surface) }}" class="aurora-input">
                            </div>
                            <div class="aurora-input-group">
                                <label for="rooms" class="aurora-label">Pièces</label>
                                <input type="number" id="rooms" name="rooms" value="{{ old('rooms', $listing->rooms) }}" class="aurora-input">
                            </div>
                            <div class="aurora-input-group">
                                <label for="bathrooms" class="aurora-label">Salles de bain</label>
                                <input type="number" id="bathrooms" name="bathrooms" value="{{ old('bathrooms', $listing->bathrooms) }}" class="aurora-input">
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                {{-- Location --}}
                <x-ui.card title="Géolocalisation" subtitle="Emplacement du bien immobilier">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="aurora-input-group">
                                <label for="city" class="aurora-label">Ville <span class="text-red-500">*</span></label>
                                <input type="text" id="city" name="city" value="{{ old('city', $listing->city) }}" required class="aurora-input">
                            </div>
                            <div class="aurora-input-group">
                                <label for="district" class="aurora-label">Quartier / Zone</label>
                                <input type="text" id="district" name="district" value="{{ old('district', $listing->district) }}" class="aurora-input">
                            </div>
                        </div>
                        <div class="aurora-input-group">
                            <label for="address" class="aurora-label">Adresse précise</label>
                            <input type="text" id="address" name="address" value="{{ old('address', $listing->address) }}" class="aurora-input">
                        </div>
                    </div>
                </x-ui.card>
            </div>

            {{-- Right Column: Media & Submission --}}
            <div class="space-y-8">
                {{-- Current Photos --}}
                @if($listing->photos && count($listing->photos) > 0)
                    <x-ui.card title="Galerie Actuelle" subtitle="Gestion des visuels en ligne">
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($listing->photos as $photo)
                                <div class="relative group aspect-square rounded-2xl overflow-hidden border border-slate-100 shadow-sm">
                                    <img src="{{ Storage::url($photo) }}" alt="Photo" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <button type="button" onclick="confirmDeletePhoto('{{ $photo }}')" class="p-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all shadow-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-ui.card>
                @endif

                {{-- New Photos --}}
                <x-ui.card title="Nouveaux Visuels" subtitle="Enrichir la galerie">
                    <div class="space-y-6">
                        <div id="upload-area" class="border-2 border-dashed border-slate-200 rounded-[2rem] p-6 text-center bg-slate-50/50 hover:bg-slate-50 hover:border-[var(--aurora-primary)] transition-all cursor-pointer group">
                            <input type="file" id="photos" name="photos[]" multiple accept="image/*" class="hidden" onchange="handleFiles(this.files)">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-slate-300 mb-3 group-hover:text-[var(--aurora-primary)] group-hover:scale-110 transition-all shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ajouter des photos</p>
                            </div>
                        </div>
                        <div id="photo-preview" class="grid grid-cols-2 gap-3"></div>
                    </div>
                </x-ui.card>

                {{-- Status card --}}
                <x-ui.card title="Statut Marché" subtitle="Gérer la disponibilité">
                    <div class="space-y-4">
                        <div class="aurora-input-group">
                            <select id="status" name="status" required class="aurora-input aurora-select">
                                <option value="disponible" {{ old('status', $listing->status) === 'disponible' ? 'selected' : '' }}>Disponible</option>
                                <option value="reserve" {{ old('status', $listing->status) === 'reserve' ? 'selected' : '' }}>Réservé</option>
                                <option value="vendu" {{ old('status', $listing->status) === 'vendu' ? 'selected' : '' }}>Vendu</option>
                                <option value="loue" {{ old('status', $listing->status) === 'loue' ? 'selected' : '' }}>Loué</option>
                            </select>
                        </div>
                        
                        <label class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl border border-slate-100 cursor-pointer hover:border-[var(--aurora-primary-glow)] transition-colors">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $listing->is_featured) ? 'checked' : '' }}
                                class="w-5 h-5 text-[var(--aurora-primary)] border-slate-200 rounded-lg focus:ring-[var(--aurora-primary)]">
                            <span class="text-xs font-black uppercase tracking-widest text-slate-700">Mettre en vedette</span>
                        </label>
                    </div>
                </x-ui.card>

                {{-- Action --}}
                <div class="sticky top-6">
                    <x-ui.button type="submit" class="w-full !py-4 shadow-xl" shadow="shadow-indigo-200">
                        Enregistrer les modifications
                    </x-ui.button>
                    <p class="text-center text-[10px] font-bold text-slate-400 mt-4">Dernière mise à jour : {{ $listing->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Hidden form for photo deletion --}}
<form id="delete-photo-form" method="POST" action="{{ route('proprietaire.listings.delete-photo', $listing->id) }}" class="hidden">
    @csrf
    <input type="hidden" name="photo_url" id="photo-url-to-delete">
</form>

<template id="preview-template">
    <div class="relative group aspect-square rounded-2xl overflow-hidden border border-slate-100 shadow-sm photo-preview-item">
        <img src="" alt="Preview" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <button type="button" class="remove-btn p-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </div>
    </div>
</template>

@push('scripts')
<script>
    let selectedFiles = [];
    const uploadArea = document.getElementById('upload-area');
    const photoPreview = document.getElementById('photo-preview');
    const template = document.getElementById('preview-template');

    function confirmDeletePhoto(url) {
        if (confirm('Voulez-vous vraiment supprimer cette photo ? Cette action est immédiate.')) {
            document.getElementById('photo-url-to-delete').value = url;
            document.getElementById('delete-photo-form').submit();
        }
    }

    uploadArea.addEventListener('click', () => document.getElementById('photos').click());

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const clone = template.content.cloneNode(true);
                    const item = clone.querySelector('.photo-preview-item');
                    item.querySelector('img').src = e.target.result;
                    
                    item.querySelector('.remove-btn').onclick = () => {
                        selectedFiles = selectedFiles.filter(f => f !== file);
                        item.remove();
                        updateFileInput();
                    };
                    
                    photoPreview.appendChild(clone);
                    selectedFiles.push(file);
                    updateFileInput();
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        document.getElementById('photos').files = dataTransfer.files;
    }
</script>
@endpush
@endsection
