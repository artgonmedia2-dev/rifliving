@extends('layouts.guest')

@section('content')
<div class="flex flex-col lg:flex-row min-h-screen" style="background: #ffffff;">
    {{-- Left Section: Pending Message --}}
    <div class="w-full lg:w-[520px] xl:w-[560px] flex flex-col justify-center px-5 sm:px-8 lg:px-14 py-8 sm:py-10 overflow-y-auto" style="background: #ffffff;">
        <div class="max-w-[440px] w-full mx-auto">
            {{-- Logo --}}
            <div class="mb-8 sm:mb-10 animate-fade-in-up">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="relative">
                        <div class="absolute inset-0 rounded-xl blur-lg opacity-30 group-hover:opacity-50 transition-opacity duration-500" style="background: var(--aurora-accent);"></div>
                        <div class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-105" style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover)); box-shadow: 0 6px 20px rgba(129, 140, 248, 0.3);">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                    </div>
                    <span class="text-xl sm:text-2xl font-bold tracking-tight" style="font-family: 'Outfit', sans-serif; color: #0f172a;">Rif<span style="color: var(--aurora-accent);">living</span></span>
                </div>
            </div>

            {{-- Status Icon --}}
            <div class="mb-8 animate-fade-in-up" style="animation-delay: 0.1s;">
                <div class="relative w-24 h-24 mx-auto mb-6">
                    {{-- Animated ring --}}
                    <div class="absolute inset-0 rounded-full border-4 border-indigo-100 animate-pulse"></div>
                    <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-indigo-500 animate-spin" style="animation-duration: 3s;"></div>
                    {{-- Center icon --}}
                    <div class="absolute inset-2 rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, rgba(129, 140, 248, 0.1), rgba(99, 102, 241, 0.05));">
                        <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Main Message --}}
            <div class="text-center mb-8 animate-fade-in-up" style="animation-delay: 0.2s;">
                <h1 class="text-2xl sm:text-3xl font-bold mb-3 tracking-tight leading-tight" style="font-family: 'Outfit', sans-serif; color: #0f172a;">
                    Compte en cours de validation
                </h1>
                <p class="text-sm sm:text-base font-medium leading-relaxed" style="color: #64748b;">
                    Votre demande d'inscription a été reçue avec succès. Notre équipe examine actuellement votre dossier.
                </p>
            </div>

            {{-- Status Steps --}}
            <div class="space-y-4 mb-8 animate-fade-in-up" style="animation-delay: 0.3s;">
                {{-- Step 1: Complete --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.1);">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(16, 185, 129, 0.1);">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold" style="color: #0f172a;">Inscription réussie</h3>
                        <p class="text-xs font-medium mt-0.5" style="color: #64748b;">Vos informations ont été enregistrées</p>
                    </div>
                </div>

                {{-- Step 2: In Progress --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl" style="background: rgba(129, 140, 248, 0.05); border: 1px solid rgba(129, 140, 248, 0.15);">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 relative" style="background: rgba(129, 140, 248, 0.1);">
                        <div class="absolute inset-0 rounded-xl animate-pulse" style="background: rgba(129, 140, 248, 0.1);"></div>
                        <svg class="w-5 h-5 text-indigo-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold" style="color: var(--aurora-accent);">Vérification en cours</h3>
                        <p class="text-xs font-medium mt-0.5" style="color: #64748b;">L'administrateur examine votre dossier</p>
                    </div>
                </div>

                {{-- Step 3: Pending --}}
                <div class="flex items-start gap-4 p-4 rounded-2xl" style="background: rgba(148, 163, 184, 0.05); border: 1px solid rgba(148, 163, 184, 0.1);">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(148, 163, 184, 0.08);">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold" style="color: #94a3b8;">Activation du compte</h3>
                        <p class="text-xs font-medium mt-0.5" style="color: #cbd5e1;">Accès complet à la plateforme</p>
                    </div>
                </div>
            </div>

            {{-- Info Box --}}
            <div class="p-5 rounded-2xl mb-8 animate-fade-in-up" style="animation-delay: 0.4s; background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.1);">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-xs font-bold mb-1" style="color: #92400e;">Délai de traitement</p>
                        <p class="text-xs font-medium leading-relaxed" style="color: #a16207;">
                            La validation prend généralement entre <strong>24 à 48 heures</strong>. Vous recevrez une notification par email une fois votre compte activé.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="space-y-3 animate-fade-in-up" style="animation-delay: 0.5s;">
                <a href="/" class="aurora-btn-primary flex items-center justify-center gap-3 group w-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="relative z-10">Retour à l'accueil</span>
                </a>

                <form method="POST" action="{{ route('auth.logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-4 px-6 rounded-2xl text-sm font-bold transition-all duration-300 hover:bg-slate-50 cursor-pointer border-[1.5px] border-slate-200 text-slate-500 hover:text-slate-700 hover:border-slate-300">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right Section: Visual Panel --}}
    <div class="hidden lg:flex flex-1 auth-visual-panel items-center justify-center p-10 xl:p-20">
        <div class="dot-grid"></div>
        
        {{-- Dynamic Orbs --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-15%] left-[-10%] w-[65%] h-[65%] rounded-full mix-blend-screen filter blur-[120px] animate-blob" style="background: rgba(129, 140, 248, 0.1);"></div>
            <div class="absolute bottom-[-15%] right-[-10%] w-[60%] h-[60%] rounded-full mix-blend-screen filter blur-[100px] animate-blob animation-delay-2000" style="background: rgba(99, 102, 241, 0.08);"></div>
        </div>

        <div class="relative z-10 w-full max-w-2xl">
            {{-- Main Glass Card --}}
            <div class="glass-card p-8 lg:p-10 xl:p-12 animate-pulse-glow">
                <div class="mb-8">
                    <span class="inline-flex items-center px-4 py-2 text-[10px] font-black rounded-full mb-6 uppercase tracking-[0.2em] text-white" style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover)); box-shadow: 0 6px 20px rgba(129, 140, 248, 0.3);">
                        <span class="w-1.5 h-1.5 bg-white rounded-full mr-2 animate-pulse"></span>
                        En attente de validation
                    </span>
                    <h2 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-white leading-tight" style="font-family: 'Outfit', sans-serif;">
                        Bientôt
                        <span style="background: linear-gradient(135deg, #a5b4fc, #818cf8, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            opérationnel.
                        </span>
                    </h2>
                </div>
                
                {{-- Benefits --}}
                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-4 p-4 rounded-2xl" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(129, 140, 248, 0.15);">
                            <svg class="w-5 h-5" style="color: var(--aurora-accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-sm">Badge Vérifié</h3>
                            <p class="text-xs" style="color: var(--aurora-text-secondary);">Gagnez la confiance des clients</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-4 rounded-2xl" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(99, 102, 241, 0.15);">
                            <svg class="w-5 h-5" style="color: #a5b4fc;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-sm">Accès Premium</h3>
                            <p class="text-xs" style="color: var(--aurora-text-secondary);">Outils professionnels complets</p>
                        </div>
                    </div>
                </div>

                {{-- Social Proof --}}
                <div class="flex items-center gap-4 pt-5 xl:pt-6" style="border-top: 1px solid rgba(255,255,255,0.06);">
                    <div class="flex -space-x-3 flex-shrink-0">
                        @for ($i = 10; $i <= 13; $i++)
                            <img src="https://i.pravatar.cc/100?u={{ $i }}" class="w-8 h-8 xl:w-10 xl:h-10 rounded-full shadow-xl" style="border: 2px solid var(--aurora-bg);" alt="User">
                        @endfor
                    </div>
                    <p class="text-[10px] xl:text-xs font-bold uppercase tracking-wider" style="color: var(--aurora-text-secondary);">
                        Rejoignez +500 professionnels vérifiés.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
