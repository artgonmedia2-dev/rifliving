@extends('layouts.dashboard')

@section('title', 'Paramètres de la Plateforme')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Paramètres</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">
    <div>
        <h1 class="text-3xl font-black text-[var(--aurora-text)]">Configuration</h1>
        <p class="text-slate-500 font-medium">Personnalisez l'identité visuelle et les options de la plateforme</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Section: Identité Visuelle --}}
        <div class="lg:col-span-2">
            <x-ui.card title="Identité Visuelle" subtitle="Gestion du logo et du branding" glass="true">
                <form action="{{ route('admin.settings.update-logo') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    {{-- Logo Preview --}}
                    <div class="flex flex-col md:flex-row gap-8 items-center">
                        <div class="w-full md:w-1/3 space-y-4">
                            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Logo Actuel</p>
                            <div class="aspect-square bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl flex items-center justify-center overflow-hidden p-6 group relative">
                                @if($logo)
                                    <img src="{{ Storage::url($logo) }}" alt="Logo Plateforme" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="text-center space-y-2">
                                        <svg class="w-12 h-12 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Aucun logo</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex-1 space-y-6">
                            <div class="aurora-input-group">
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Télécharger un nouveau logo</label>
                                <div class="relative group">
                                    <input type="file" name="logo" id="logo_input" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="updateFileName(this)">
                                    <div class="w-full bg-white border border-slate-200 rounded-2xl px-6 py-4 flex items-center justify-between group-hover:border-[var(--aurora-primary)] transition-all">
                                        <span id="file_name_display" class="text-sm font-bold text-slate-400 italic">Choisir un fichier...</span>
                                        <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-[var(--aurora-primary)] group-hover:bg-[var(--aurora-primary-glow)] transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-[10px] font-medium text-slate-400 mt-3 italic">Format recommandé: PNG ou SVG (Fond transparent). Max 2Mo.</p>
                            </div>

                            <div class="flex justify-end">
                                <x-ui.button type="submit" variant="primary" icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    Enregistrer les modifications
                                </x-ui.button>
                            </div>
                        </div>
                    </div>
                </form>
            </x-ui.card>
        </div>

        {{-- Section: Help/Info --}}
        <div>
            <x-ui.card padding="p-8" class="bg-indigo-600 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                </div>
                <div class="relative z-10">
                    <h3 class="text-xl font-black mb-4 tracking-tight">Besoin d'aide ?</h3>
                    <p class="text-indigo-100 text-sm font-medium leading-relaxed mb-6">
                        Le logo de la plateforme est affiché sur toutes les pages du tableau de bord, la page d'accueil et les communications par e-mail.
                    </p>
                    <ul class="space-y-3 text-xs font-bold text-white/80">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Mise à jour instantanée
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            Redimensionnement automatique
                        </li>
                    </ul>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        const display = document.getElementById('file_name_display');
        if (input.files && input.files.length > 0) {
            display.textContent = input.files[0].name;
            display.classList.remove('text-slate-400', 'italic');
            display.classList.add('text-slate-700');
        } else {
            display.textContent = 'Choisir un fichier...';
            display.classList.add('text-slate-400', 'italic');
            display.classList.remove('text-slate-700');
        }
    }
</script>
@endsection
