@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="min-h-screen pb-20">
    {{-- Header Section --}}
    <div class="relative py-12 mb-8 overflow-hidden">
        {{-- Background Accents --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-indigo-50/50 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-indigo-50/50 rounded-full blur-3xl"></div>

        <div class="relative px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-8">
            {{-- Avatar Placeholder --}}
            <div class="relative group">
                <div class="w-28 h-28 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-[2rem] p-1 shadow-xl shadow-indigo-100 group-hover:rotate-6 transition-transform">
                    <div class="w-full h-full bg-white rounded-[1.8rem] flex items-center justify-center overflow-hidden">
                        <span class="text-3xl font-black text-indigo-600 uppercase">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-2xl shadow-lg border border-slate-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>

            <div class="text-center md:text-left">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mb-2">
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ $user->name }}</h1>
                    <span class="px-4 py-1 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-slate-200">{{ $user->role }}</span>
                    @if($user->role === 'semsar' && $user->is_verified)
                        <span class="px-4 py-1 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-indigo-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Vérifié
                        </span>
                    @endif
                </div>
                <p class="text-slate-500 font-medium text-lg leading-none">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        {{-- Quick Stats Section --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @if(in_array($user->role, ['proprietaire', 'admin']))
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-indigo-900/5 group">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 text-indigo-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Mes Annonces</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">{{ $user->listings()->count() }}</h3>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-indigo-900/5 group">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 text-indigo-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Réservations</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">
                        {{ \App\Models\Booking::whereHas('listing', fn($q) => $q->where('user_id', $user->id))->count() }}
                    </h3>
                </div>
            @endif

            @if($user->role === 'client')
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-blue-900/5 group">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mb-4 text-blue-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 21l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.18L12 21z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Favoris</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">0</h3>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-indigo-900/5 group">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4 text-indigo-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10l4.553 2.276A1 1 0 0120 13.17V17a2 2 0 01-2 2h-2M9 10l-4.553 2.276A1 1 0 004 13.17V17a2 2 0 002 2h2m3-4V9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Visites</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">{{ $user->bookings()->count() }}</h3>
                </div>
            @endif

            @if($user->role === 'semsar')
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-yellow-900/5 group">
                    <div class="w-12 h-12 bg-yellow-50 rounded-2xl flex items-center justify-center mb-4 text-yellow-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Note Moyenne</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">
                        {{ number_format($user->reviews()->where('is_approved', true)->avg('rating') ?: 0, 1) }}/5
                    </h3>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-blue-900/5 group">
                    <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center mb-4 text-blue-600 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Avis Clients</p>
                    <h3 class="text-3xl font-black text-slate-900 tabular-nums">{{ $user->reviews()->count() }}</h3>
                </div>
            @endif

            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-purple-900/5 group">
                <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center mb-4 text-purple-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Messages</p>
                <h3 class="text-3xl font-black text-slate-900 tabular-nums">{{ $user->receivedMessages()->count() }}</h3>
            </div>

            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-xl hover:shadow-green-900/5 group">
                <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center mb-4 text-green-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Vérifié</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $user->is_verified ? 'OUI' : 'NON' }}</h3>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-8 bg-green-50 border border-green-100 text-green-600 px-6 py-4 rounded-3xl font-bold animate-fadeIn">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left column : General info --}}
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-1.5 h-8 bg-indigo-600 rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Informations Personnelles</h2>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nom Complet</label>
                                <input type="text" name="name" value="{{ $user->name }}" required
                                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-bold">
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Adresse Email</label>
                                <input type="email" name="email" value="{{ $user->email }}" required
                                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-slate-900 font-bold">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Numéro de Téléphone</label>
                            <input type="tel" name="phone" value="{{ $user->phone }}"
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-slate-900 font-bold">
                        </div>

                        <div class="pt-6 border-t border-slate-50">
                            <div class="flex items-center gap-4 mb-8">
                                <div class="w-1.5 h-6 bg-slate-200 rounded-full"></div>
                                <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight">Sécurité</h3>
                            </div>

                            <div class="space-y-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Mot de passe actuel</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300"
                                        placeholder="••••••••">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nouveau mot de passe</label>
                                        <input type="password" name="password"
                                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300"
                                            placeholder="••••••••">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Confirmation</label>
                                        <input type="password" name="password_confirmation"
                                            class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300"
                                            placeholder="••••••••">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-black py-5 rounded-2xl shadow-xl shadow-slate-200 transition-all uppercase tracking-widest text-sm active:scale-95">
                            Sauvegarder les modifications
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right column : Action Cards --}}
            <div class="space-y-8">
                @if($user->role === 'semsar')
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-12 -mt-12 transition-all group-hover:w-32 group-hover:h-32"></div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-6">Vérification CIN</h3>
                        
                        @if(!$user->is_verified)
                            <div class="p-4 bg-yellow-50 rounded-2xl border border-yellow-100 mb-6">
                                <p class="text-xs font-bold text-yellow-700 leading-relaxed">Votre compte est en attente de vérification. Nos agents valident vos documents sous 24h.</p>
                            </div>
                        @else
                            <div class="p-4 bg-green-50 rounded-2xl border border-green-100 mb-6">
                                <p class="text-xs font-bold text-green-700 leading-relaxed">Votre compte est vérifié. Vous bénéficiez de la badge de confiance sur vos annonces.</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('profile.upload-cin') }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Numéro CIN</label>
                                <input type="text" name="cin_number" value="{{ $user->cin_number }}" required
                                    class="w-full px-4 py-3 bg-slate-50 border-2 border-transparent rounded-xl focus:bg-white focus:border-indigo-400 focus:outline-none transition-all font-bold text-slate-700">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Document (PDF/JPG)</label>
                                <div class="relative group cursor-pointer">
                                    <input type="file" name="cin_file" accept=".pdf,.jpg,.jpeg,.png" {{ !$user->cin_file_path ? 'required' : '' }}
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="w-full px-4 py-3 bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center text-slate-400 font-bold text-sm transition-all group-hover:border-indigo-400 group-hover:text-indigo-500">
                                        {{ $user->cin_file_path ? 'Remplacer le fichier' : 'Choisir un fichier' }}
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-indigo-200 uppercase tracking-widest text-[10px]">
                                Mettre à jour les documents
                            </button>
                        </form>
                    </div>
                @endif

                @if($user->role === 'client')
                    <div class="bg-indigo-600 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                        <div class="absolute bottom-0 right-0 w-32 h-32 bg-white/10 rounded-tl-full -mr-16 -mb-16 transition-all group-hover:w-40 group-hover:h-40"></div>
                        <h3 class="text-xl font-black uppercase tracking-tight mb-4">Mes Préférences</h3>
                        <p class="text-sm text-indigo-100 font-medium mb-8 leading-relaxed">Personnalisez vos alertes et filtres pour trouver votre bien plus rapidement.</p>
                        <a href="{{ route('profile.preferences') }}" class="inline-flex items-center gap-2 bg-white text-indigo-600 px-6 py-3 rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl hover:scale-105 transition-transform">
                            Modifier mes filtres
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                @endif

                @if($user->role === 'proprietaire')
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-20 h-20 bg-blue-600/20 rounded-br-full transition-all group-hover:w-24 group-hover:h-24"></div>
                        <h3 class="text-xl font-black uppercase tracking-tight mb-8">Espace Propriétaire</h3>
                        <div class="space-y-4">
                            <a href="{{ route('proprietaire.listings.index') }}" class="flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all">
                                <span class="text-sm font-bold tracking-wide">Mes Annonces</span>
                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('profile.request-history') }}" class="flex items-center justify-between p-4 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all">
                                <span class="text-sm font-bold tracking-wide">Demandes Visites</span>
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <a href="{{ route('proprietaire.listings.create') }}" class="flex items-center justify-center gap-3 p-5 bg-indigo-600 rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-500/20 font-black uppercase tracking-widest text-[11px] mt-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                Publier une annonce
                            </a>
                        </div>
                    </div>
                @endif
                
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-6 text-center">Support Client</h3>
                    <div class="p-6 bg-slate-50 rounded-3xl text-center">
                        <p class="text-sm text-slate-500 font-medium mb-4">Besoin d'aide avec votre compte ?</p>
                        <a href="mailto:support@rifliving.com" class="text-indigo-600 font-black text-lg hover:underline decoration-2 underline-offset-4">support@rifliving.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
