@extends('layouts.dashboard')

@section('title', 'Détails Utilisateur - ' . $user->name)

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <a href="{{ route('admin.users.index') }}" class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400 hover:text-[var(--aurora-primary)] transition-colors">Utilisateurs</a>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">{{ $user->name }}</span>
    </li>
@endsection

@section('content')
<div class="space-y-8 animate-fade-in-up">

    {{-- Header with Action Buttons --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)]" style="font-family: 'Outfit', sans-serif;">Fiche Membre</h1>
            <p class="text-slate-500 font-medium">Gestion et modération du profil utilisateur</p>
        </div>
        <div class="flex items-center gap-3">
            <x-ui.button variant="secondary" size="sm" tag="a" href="{{ route('admin.users.index') }}" icon="M10 19l-7-7m0 0l7-7m-7 7h18">
                Retour
            </x-ui.button>
        </div>
    </div>

    {{-- Profile Header Card (Aurora Style) --}}
    <div class="bg-[var(--aurora-surface)] rounded-3xl border border-[var(--aurora-border)] shadow-sm overflow-hidden">
        {{-- Cover area --}}
        <div class="relative h-32 sm:h-48" 
             style="background: {{ $user->cover_path ? 'url('.Storage::url($user->cover_path).')' : 'linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover))' }}; 
                    background-size: cover; 
                    background-position: center;
                    opacity: 0.9;">
            
            @if(!$user->cover_path)
                <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            @endif
        </div>

        <div class="px-6 sm:px-8 pb-8 -mt-16 relative z-10">
            <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5">
                {{-- Avatar --}}
                <div class="w-32 h-32 rounded-3xl overflow-hidden shadow-2xl ring-4 ring-[var(--aurora-surface)] bg-white" 
                     style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover));">
                    @if($user->avatar_path)
                        <img src="{{ Storage::url($user->avatar_path) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl font-black text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                
                {{-- User Info (Optimized Style) --}}
                <div class="flex-1 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mb-2">
                        <h2 class="text-2xl sm:text-4xl font-bold text-[var(--aurora-text)] tracking-tight" style="font-family: 'Outfit', sans-serif;">{{ $user->name }}</h2>
                        
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-tighter rounded-md border" 
                                  style="background: var(--aurora-primary-glow); color: var(--aurora-primary); border-color: rgba(var(--aurora-primary-rgb), 0.1);">
                                {{ $user->role }}
                            </span>
                            
                            @if($user->is_verified)
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-tighter rounded-md border border-emerald-100 flex items-center gap-1 shadow-sm shadow-emerald-500/5">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Vérifié
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                            <span class="text-sm font-semibold opacity-70" style="color: var(--aurora-text);">{{ $user->email }}</span>
                        </div>
                        <div class="hidden sm:block w-1 h-1 rounded-full bg-slate-300"></div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-xs font-medium opacity-60" style="color: var(--aurora-text);">{{ $user->phone ?? 'Aucun téléphone' }}</span>
                        </div>
                        <div class="hidden sm:block w-1 h-1 rounded-full bg-slate-300"></div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-medium opacity-60" style="color: var(--aurora-text);">ID: #{{ $user->id }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left: Stats & Moderation --}}
        <div class="space-y-8">
            {{-- Moderation Card --}}
            <div class="bg-[var(--aurora-surface)] rounded-3xl border border-[var(--aurora-border)] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1.5 h-6 rounded-full bg-red-500"></div>
                    <h3 class="text-lg font-bold" style="color: var(--aurora-text); font-family: 'Outfit', sans-serif;">Modération</h3>
                </div>

                <div class="space-y-4">
                    @if($user->role === 'semsar' && !$user->is_verified)
                        <form method="POST" action="{{ route('admin.users.verify', $user->id) }}">
                            @csrf
                            <x-ui.button type="submit" class="w-full !bg-emerald-600 hover:!bg-emerald-700 shadow-emerald-100" icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                Approuver le Semsar
                            </x-ui.button>
                        </form>
                    @endif
                    
                    <x-ui.button variant="secondary" class="w-full" icon="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                        Réinitialiser l'accès
                    </x-ui.button>
                    
                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Attention: Suppression irréversible du compte. Confirmer ?')">
                        @csrf
                        @method('DELETE')
                        <x-ui.button type="submit" variant="danger" class="w-full" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            Bannir le membre
                        </x-ui.button>
                    </form>
                </div>
            </div>

            {{-- Summary Stats --}}
            <div class="grid grid-cols-1 gap-4">
                <div class="bg-[var(--aurora-surface)] p-6 rounded-2xl border border-[var(--aurora-border)] shadow-sm">
                    <p class="text-[10px] font-black uppercase tracking-widest mb-1 text-slate-400">Annonces Totales</p>
                    <h3 class="text-3xl font-bold" style="color: var(--aurora-text);">{{ $user->listings->count() }}</h3>
                </div>
                <div class="bg-[var(--aurora-surface)] p-6 rounded-2xl border border-[var(--aurora-border)] shadow-sm">
                    <p class="text-[10px] font-black uppercase tracking-widest mb-1 text-slate-400">Services / Visites</p>
                    <h3 class="text-3xl font-bold" style="color: var(--aurora-text);">{{ $user->bookings->count() }}</h3>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-8">
            
            {{-- Document Verification (Semsar) --}}
            @if($user->role === 'semsar')
                <div class="bg-[var(--aurora-surface)] rounded-3xl border border-[var(--aurora-border)] shadow-sm p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-6 rounded-full" style="background: var(--aurora-primary);"></div>
                            <h3 class="text-lg font-bold" style="color: var(--aurora-text); font-family: 'Outfit', sans-serif;">Vérification Identité</h3>
                        </div>
                        <x-ui.badge type="{{ $user->is_verified ? 'success' : 'warning' }}">
                            {{ $user->is_verified ? 'Vérifié' : 'En attente' }}
                        </x-ui.badge>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-4 rounded-2xl border border-[var(--aurora-border)]" style="background: var(--aurora-bg);">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Numéro CIN / Passeport</p>
                            <p class="text-xl font-black text-[var(--aurora-text)]">{{ $user->cin_number ?? 'Non spécifié' }}</p>
                        </div>
                        
                        <div class="md:col-span-2">
                             <p class="text-sm font-bold text-[var(--aurora-text)] mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-[var(--aurora-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Document de vérification
                             </p>
                             @if($user->cin_file_path)
                                <div class="relative group aspect-video bg-slate-100 rounded-[2rem] border border-[var(--aurora-border)] overflow-hidden">
                                    <img src="{{ Storage::url($user->cin_file_path) }}" alt="CIN" class="w-full h-full object-contain bg-slate-50 transition-all duration-500">
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <x-ui.button variant="primary" tag="a" href="{{ Storage::url($user->cin_file_path) }}" target="_blank" icon="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z">
                                            Agrandir
                                        </x-ui.button>
                                    </div>
                                </div>
                             @else
                                <div class="aspect-video bg-slate-50/50 rounded-[2rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center p-12 text-center opacity-60">
                                    <svg class="w-12 h-12 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <p class="text-xs font-black uppercase tracking-widest text-slate-400">Aucun document fourni</p>
                                </div>
                             @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Recent Listings --}}
            <div class="bg-[var(--aurora-surface)] rounded-3xl border border-[var(--aurora-border)] shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-[var(--aurora-divider)] flex items-center justify-between">
                    <h3 class="text-lg font-bold" style="color: var(--aurora-text); font-family: 'Outfit', sans-serif;">Activité Récente</h3>
                    <x-ui.button variant="ghost" size="xs" tag="a" href="{{ route('admin.listings.index', ['user_id' => $user->id]) }}">
                        Catalogue Complet
                    </x-ui.button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50/50">
                            <tr>
                                @foreach(['Annonce', 'Prix', 'Statut', 'Date'] as $header)
                                    <th scope="col" class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)]">
                            @forelse($user->listings->take(1) as $listing)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <span class="text-sm font-bold text-[var(--aurora-text)]">{{ $listing->title }}</span>
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <span class="text-sm font-black text-[var(--aurora-primary)]">{{ number_format($listing->price, 0, ',', ' ') }} DH</span>
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <x-ui.badge type="{{ $listing->status === 'disponible' ? 'success' : 'info' }}">
                                            {{ $listing->status }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-8 py-5 whitespace-nowrap text-xs font-semibold text-slate-400">
                                        {{ $listing->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-16 text-center text-slate-400 font-medium italic">
                                        Aucune annonce publiée pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
