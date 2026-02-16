@extends('layouts.dashboard')

@section('title', 'Créer une Annonce')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Propriétaire</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Nouvelle Annonce</span>
    </li>
@endsection

@section('content')
<div class="max-w-5xl mx-auto space-y-8 animate-fade-in-up">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]">Publication Immobilière</h1>
            <p class="text-slate-500 font-medium">Référencez votre bien sur la plateforme Rifliving</p>
        </div>
        <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('proprietaire.listings.index') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
            Retour
        </x-ui.button>
    </div>

    <form method="POST" action="{{ route('proprietaire.listings.store') }}" enctype="multipart/form-data" class="space-y-8" id="listing-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Form Fields --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Basic Info --}}
                <x-ui.card title="Identité du Bien" subtitle="Informations descriptives principales">
                    <div class="space-y-6">
                        <div class="aurora-input-group">
                            <label for="title" class="aurora-label">Titre de l'annonce <span class="text-red-500">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Ex: Bel appartement moderne avec vue sur mer"
                                class="aurora-input @error('title') border-red-500 @enderror">
                            @error('title') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="aurora-input-group">
                            <label for="description" class="aurora-label">Description détaillée</label>
                            <textarea id="description" name="description" rows="5" placeholder="Décrivez l'aménagement, l'environnement, les atouts..."
                                class="aurora-input min-h-[150px] @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="aurora-input-group">
                                <label for="type" class="aurora-label">Type de transaction <span class="text-red-500">*</span></label>
                                <select id="type" name="type" required class="aurora-input aurora-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="vente" {{ old('type') === 'vente' ? 'selected' : '' }}>Vente</option>
                                    <option value="location" {{ old('type') === 'location' ? 'selected' : '' }}>Location</option>
                                </select>
                                @error('type') <p class="aurora-error">{{ $message }}</p> @enderror
                            </div>

                            <div class="aurora-input-group">
                                <label for="category" class="aurora-label">Catégorie de bien <span class="text-red-500">*</span></label>
                                <select id="category" name="category" required class="aurora-input aurora-select">
                                    <option value="">Sélectionner...</option>
                                    <option value="appartement" {{ old('category') === 'appartement' ? 'selected' : '' }}>Appartement</option>
                                    <option value="maison" {{ old('category') === 'maison' ? 'selected' : '' }}>Maison</option>
                                    <option value="terrain" {{ old('category') === 'terrain' ? 'selected' : '' }}>Terrain</option>
                                    <option value="local_commercial" {{ old('category') === 'local_commercial' ? 'selected' : '' }}>Local Commercial</option>
                                </select>
                                @error('category') <p class="aurora-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                {{-- Specs --}}
                <x-ui.card title="Spécificités & Prix" subtitle="Données techniques et valorisation">
                    <div class="space-y-6">
                        <div class="aurora-input-group">
                            <label for="price" class="aurora-label">Prix souhaité (DH) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" id="price" name="price" value="{{ old('price') }}" required min="0" step="1"
                                    class="aurora-input pl-12" placeholder="0.00">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 font-bold">DH</div>
                            </div>
                            @error('price') <p class="aurora-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="aurora-input-group">
                                <label for="surface" class="aurora-label">Surface (m²)</label>
                                <input type="number" id="surface" name="surface" value="{{ old('surface') }}" min="0" class="aurora-input" placeholder="0">
                            </div>
                            <div class="aurora-input-group">
                                <label for="rooms" class="aurora-label">Pièces</label>
                                <input type="number" id="rooms" name="rooms" value="{{ old('rooms') }}" min="0" class="aurora-input" placeholder="0">
                            </div>
                            <div class="aurora-input-group">
                                <label for="bathrooms" class="aurora-label">Salles de bain</label>
                                <input type="number" id="bathrooms" name="bathrooms" value="{{ old('bathrooms') }}" min="0" class="aurora-input" placeholder="0">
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
                                <input type="text" id="city" name="city" value="{{ old('city', 'Nador') }}" required class="aurora-input">
                                @error('city') <p class="aurora-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="aurora-input-group">
                                <label for="district" class="aurora-label">Quartier / Zone</label>
                                <input type="text" id="district" name="district" value="{{ old('district') }}" class="aurora-input" placeholder="Ex: Hay Matar">
                            </div>
                        </div>
                        <div class="aurora-input-group">
                            <label for="address" class="aurora-label">Adresse précise (Optionnel)</label>
                            <input type="text" id="address" name="address" value="{{ old('address') }}" class="aurora-input" placeholder="Numéro, rue, immeuble...">
                        </div>
                    </div>
                </x-ui.card>
            </div>

            {{-- Right Column: Media & Submission --}}
            <div class="space-y-8">
                {{-- Media Card --}}
                <x-ui.card title="Photographies" subtitle="Importation de visuels">
                    <div class="space-y-6">
                        <div id="upload-area" class="border-2 border-dashed border-slate-200 rounded-[2rem] p-8 text-center bg-slate-50/50 hover:bg-slate-50 hover:border-[var(--aurora-primary)] transition-all cursor-pointer group">
                            <input type="file" id="photos" name="photos[]" multiple accept="image/*" class="hidden" onchange="handleFiles(this.files)">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-slate-300 mb-4 group-hover:text-[var(--aurora-primary)] group-hover:scale-110 transition-all shadow-sm">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                </div>
                                <p class="text-xs font-black text-slate-400 uppercase tracking-widest leading-loose">Déposez vos photos ici <br> <span class="text-[var(--aurora-primary)]">Parcourir</span></p>
                            </div>
                        </div>

                        <div id="photo-preview" class="grid grid-cols-2 gap-3"></div>
                        <input type="hidden" name="photo_order" id="photo-order" value="">

                        @error('photos') <p class="aurora-error">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="aurora-error">{{ $message }}</p> @enderror
                    </div>
                </x-ui.card>

                {{-- Status --}}
                <x-ui.card title="Visibilité" subtitle="État initial de l'annonce">
                    <div class="aurora-input-group">
                        <select id="status" name="status" class="aurora-input aurora-select">
                            <option value="disponible" {{ old('status', 'disponible') === 'disponible' ? 'selected' : '' }}>Mettre en ligne immédiatement</option>
                            <option value="reserve" {{ old('status') === 'reserve' ? 'selected' : '' }}>En réserve (Brouillon)</option>
                        </select>
                    </div>
                </x-ui.card>

                {{-- Action --}}
                <div class="sticky top-6">
                    <x-ui.button type="submit" class="w-full !py-4 shadow-xl" shadow="shadow-indigo-200">
                        Finaliser et Publier
                    </x-ui.button>
                    <p class="text-center text-[10px] font-bold text-slate-400 mt-4 px-4">En publiant, vous acceptez nos conditions de modération et de conformité immobilière.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<template id="preview-template">
    <div class="relative group aspect-square rounded-2xl overflow-hidden border border-slate-100 shadow-sm photo-preview-item">
        <img src="" alt="Preview" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
            <button type="button" class="remove-btn p-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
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

    uploadArea.addEventListener('click', () => document.getElementById('photos').click());

    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('!border-[var(--aurora-primary)]', '!bg-white');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('!border-[var(--aurora-primary)]', '!bg-white');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('!border-[var(--aurora-primary)]', '!bg-white');
        handleFiles(e.dataTransfer.files);
    });

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/') && file.size <= 5 * 1024 * 1024) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const clone = template.content.cloneNode(true);
                    const item = clone.querySelector('.photo-preview-item');
                    item.querySelector('img').src = e.target.result;
                    item.dataset.filename = file.name;
                    
                    item.querySelector('.remove-btn').onclick = () => {
                        selectedFiles = selectedFiles.filter(f => f.name !== file.name);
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

    document.getElementById('listing-form').addEventListener('submit', function() {
        updateFileInput();
    });
</script>
@endpush
@endsection
