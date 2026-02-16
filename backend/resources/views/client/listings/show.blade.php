@extends('layouts.dashboard')

@section('title', $listing->title)

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Découverte</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Détails du Bien</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up pb-12">
    {{-- Heritage Navigation --}}
    <div class="flex items-center justify-between">
        <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('client.search') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
            Retour aux résultats
        </x-ui.button>
        <div class="flex gap-2">
            <x-ui.badge type="primary" class="bg-white/50 border-slate-100 px-6">
                ID #{{ str_pad($listing->id, 5, '0', STR_PAD_LEFT) }}
            </x-ui.badge>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        {{-- Left: Multimedia & Details --}}
        <div class="lg:col-span-2 space-y-10">
            {{-- Professional Gallery --}}
            <x-ui.card padding="p-2" class="!rounded-[2.5rem] overflow-hidden group">
                <div class="relative h-[500px] md:h-[600px] rounded-[2rem] overflow-hidden bg-slate-100">
                    @if(!empty($listing->photos) && count($listing->photos) > 0)
                        <img id="main-image" src="{{ Storage::url($listing->photos[0]) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent pointer-events-none"></div>
                        
                        {{-- Gallery Thumbnails Overlaid (Desktop) --}}
                        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-3 p-3 bg-white/20 backdrop-blur-xl rounded-[2rem] border border-white/30 shadow-2xl overflow-x-auto max-w-[90%] no-scrollbar">
                            @foreach($listing->photos as $index => $photo)
                                <button onclick="changeMainImage('{{ Storage::url($photo) }}', this)" class="w-16 h-16 md:w-20 md:h-20 shrink-0 rounded-2xl overflow-hidden border-2 {{ $index === 0 ? 'border-[var(--aurora-primary)] scale-105 shadow-lg' : 'border-transparent opacity-70 hover:opacity-100' }} transition-all thumb-btn focus:outline-none">
                                    <img src="{{ Storage::url($photo) }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-200">
                            <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                    @endif
                </div>
            </x-ui.card>

            {{-- Asset Specifications --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <x-ui.card padding="p-6" class="text-center group hover:border-[var(--aurora-primary)] transition-colors border-dashed border-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-[var(--aurora-primary)] transition-colors">Surface</p>
                    <p class="text-2xl font-black text-slate-800 tabular-nums">{{ $listing->surface ?: '--' }} <span class="text-xs text-slate-400">m²</span></p>
                </x-ui.card>
                <x-ui.card padding="p-6" class="text-center group hover:border-[var(--aurora-primary)] transition-colors border-dashed border-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-[var(--aurora-primary)] transition-colors">Pièces</p>
                    <p class="text-2xl font-black text-slate-800 tabular-nums">{{ $listing->rooms ?: '--' }}</p>
                </x-ui.card>
                <x-ui.card padding="p-6" class="text-center group hover:border-[var(--aurora-primary)] transition-colors border-dashed border-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-[var(--aurora-primary)] transition-colors">Salles de bain</p>
                    <p class="text-2xl font-black text-slate-800 tabular-nums">{{ $listing->bathrooms ?: '--' }}</p>
                </x-ui.card>
                <x-ui.card padding="p-6" class="text-center group hover:border-[var(--aurora-primary)] transition-colors border-dashed border-2">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-[var(--aurora-primary)] transition-colors">Catégorie</p>
                    <p class="text-sm font-black text-slate-800 uppercase tracking-tighter">{{ $listing->category }}</p>
                </x-ui.card>
            </div>

            {{-- Descriptive Content --}}
            <x-ui.card title="Notes de l'Experts" subtitle="Analyse et descriptif du bien">
                 <div class="prose prose-slate max-w-none">
                    <p class="text-slate-600 leading-relaxed font-medium whitespace-pre-line">{{ $listing->description }}</p>
                 </div>
                 
                 @if($listing->address)
                    <div class="mt-10 pt-8 border-t border-slate-50">
                        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-4">Localisation</h4>
                        <div class="flex items-center gap-3 text-slate-500 font-medium">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-[var(--aurora-primary)] shrink-0 border border-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <p class="text-sm">{{ $listing->address }}, {{ $listing->city }}</p>
                        </div>
                    </div>
                 @endif
            </x-ui.card>
        </div>

        {{-- Right: Acquisition Tools --}}
        <div class="space-y-8">
            {{-- Pricing & Status Card --}}
            <x-ui.card class="overflow-hidden !border-[var(--aurora-primary)]/20 shadow-2xl shadow-indigo-100/50">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                         <x-ui.badge type="primary" class="uppercase tracking-[0.2em] !bg-[var(--aurora-primary-glow)]">
                            {{ $listing->type }}
                        </x-ui.badge>
                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Actif</span>
                    </div>

                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.1em]">Investissement</p>
                        <h2 class="text-5xl font-black text-slate-900 tracking-tighter tabular-nums">
                            {{ number_format($listing->price, 0, ',', ' ') }} <span class="text-lg text-[var(--aurora-primary)] underline decoration-indigo-200">DH</span>
                        </h2>
                    </div>

                    <div class="pt-6 space-y-4">
                        <x-ui.button variant="primary" class="w-full !py-4 shadow-xl" shadow="shadow-indigo-100" tag="a" href="{{ route('client.listings.request-visit', $listing->id) }}">
                             Réserver une Visite
                        </x-ui.button>
                        <x-ui.button variant="secondary" class="w-full !py-4" tag="a" href="{{ route('client.contact', $listing->id) }}" icon="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                             Contacter le Conseiller
                        </x-ui.button>
                    </div>
                </div>
            </x-ui.card>

            {{-- Expert Stakeholder --}}
            <x-ui.card title="Interlocuteur" subtitle="Expert en charge du bien">
                <div class="flex items-center gap-4 mb-8">
                    <x-layout.user-avatar :user="$listing->owner" size="h-16 w-16" />
                    <div>
                        <p class="font-black text-slate-800 text-lg leading-tight">{{ $listing->owner->name }}</p>
                        <div class="flex items-center gap-1.5 mt-1">
                            <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                            <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Expert Vérifié</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('chat.whatsapp-listing', [$listing->owner->id, $listing->id]) }}" class="flex items-center justify-center gap-3 w-full py-4 bg-emerald-50 text-emerald-600 rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-emerald-100 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        WhatsApp Direct
                    </a>
                </div>
            </x-ui.card>

            {{-- Trust Signals --}}
            <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white space-y-4">
                 <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center border border-white/30 backdrop-blur-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                 </div>
                 <h4 class="text-lg font-black tracking-tight leading-tight uppercase tracking-widest">Transaction Sécurisée</h4>
                 <p class="text-indigo-100 text-sm font-medium">Rifliving garantit la vérification des titres de propriété. Toutes nos annonces sont auditées.</p>
            </div>
        </div>
    </div>
</div>

<script>
    function changeMainImage(src, btn) {
        const main = document.getElementById('main-image');
        main.style.opacity = '0';
        
        setTimeout(() => {
            main.src = src;
            main.style.opacity = '1';
        }, 150);

        // Update active thumb
        document.querySelectorAll('.thumb-btn').forEach(b => {
            b.classList.remove('border-[var(--aurora-primary)]', 'scale-105', 'shadow-lg');
            b.classList.add('border-transparent', 'opacity-70');
        });
        btn.classList.add('border-[var(--aurora-primary)]', 'scale-105', 'shadow-lg');
        btn.classList.remove('border-transparent', 'opacity-70');
    }
</script>
@endsection
