<div>
    {{-- Premium Admin Login - Aurora Design System --}}
    <div class="min-h-screen relative overflow-hidden" style="background: #ffffff;">
        
        <div class="relative z-10 min-h-screen flex flex-col lg:flex-row">
            
            {{-- Left Section: Login Form --}}
            <div class="w-full lg:w-[46%] xl:w-[43%] flex items-center justify-center px-5 sm:px-8 lg:px-16 py-8 sm:py-12 lg:py-0" style="background: #ffffff;">
                <div class="w-full max-w-[400px] space-y-6 sm:space-y-8">
                    
                    {{-- Logo Section --}}
                    <div class="animate-fade-in-up" style="animation-delay: 0s;">
                        <div class="flex items-center justify-center lg:justify-start gap-3 group cursor-pointer">
                            <div class="relative">
                                <div class="absolute inset-0 rounded-xl blur-lg opacity-30 group-hover:opacity-50 transition-opacity duration-500" style="background: var(--aurora-accent);"></div>
                                <div class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-105" style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover));">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            </div>
                            <span class="text-xl sm:text-2xl font-bold tracking-tight" style="font-family: 'Outfit', sans-serif; color: #1e293b;">
                                Rif<span style="color: var(--aurora-accent);">living</span>
                            </span>
                        </div>
                    </div>

                    {{-- Welcome Section --}}
                    <div class="space-y-2 sm:space-y-3 animate-fade-in-up text-center lg:text-left" style="animation-delay: 0.1s;">
                        <h2 class="text-3xl sm:text-4xl font-bold tracking-tight" style="font-family: 'Outfit', sans-serif; color: #0f172a;">
                            Connexion
                        </h2>
                        <p class="text-sm sm:text-base font-medium" style="color: #64748b;">
                            Accédez à votre espace de gestion immobilière.
                        </p>
                    </div>

                    {{-- Notifications --}}
                    <div>
                        @livewire(\Filament\Livewire\Notifications::class)
                    </div>

                    {{-- Login Form --}}
                    <div class="login-form-container animate-fade-in-up" style="animation-delay: 0.2s;">
                        <form wire:submit="authenticate" class="space-y-5">
                            {{ $this->form }}
                            
                            <div class="filament-form-actions pt-1">
                                <x-filament::button 
                                    type="submit" 
                                    size="lg" 
                                    class="w-full"
                                >
                                    Se connecter
                                </x-filament::button>
                            </div>
                        </form>
                    </div>

                    {{-- Links Section --}}
                    <div class="space-y-4 sm:space-y-5 pt-1 animate-fade-in-up" style="animation-delay: 0.3s;">
                        {{-- Forgot Password --}}
                        <div class="flex items-center justify-center">
                            <a href="{{ route('auth.password.request') }}" class="aurora-link text-sm">
                                Mot de passe oublié ?
                            </a>
                        </div>

                        {{-- Divider --}}
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full" style="border-top: 1px solid #e2e8f0;"></div>
                            </div>
                            <div class="relative flex justify-center">
                                <span class="px-4 text-xs font-bold uppercase tracking-widest" style="background: #ffffff; color: #94a3b8;">
                                    ou
                                </span>
                            </div>
                        </div>

                        {{-- Register Link --}}
                        <div class="text-center">
                            <span class="text-sm" style="color: #64748b;">
                                Pas encore de compte ?
                            </span>
                            <a href="{{ route('auth.register') }}" class="aurora-link text-sm ml-1">
                                Créer un compte
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Section: Visual Showcase --}}
            <div class="hidden lg:flex flex-1 auth-visual-panel items-center justify-center">
                <div class="dot-grid"></div>
                
                {{-- Animated Orbs --}}
                <div class="absolute inset-0 overflow-hidden pointer-events-none">
                    <div class="absolute top-[-15%] right-[-10%] w-[60%] h-[60%] rounded-full mix-blend-screen filter blur-[120px] animate-blob" style="background: rgba(129, 140, 248, 0.12);"></div>
                    <div class="absolute bottom-[-15%] left-[-10%] w-[55%] h-[55%] rounded-full mix-blend-screen filter blur-[100px] animate-blob animation-delay-2000" style="background: rgba(99, 102, 241, 0.1);"></div>
                    <div class="absolute top-1/3 left-1/4 w-[40%] h-[40%] rounded-full mix-blend-screen filter blur-[80px] animate-blob animation-delay-4000" style="background: rgba(165, 180, 252, 0.06);"></div>
                </div>

                <div class="relative z-10 w-full max-w-2xl px-8 lg:px-10 xl:px-16">
                    {{-- Main Glass Card --}}
                    <div class="glass-card p-8 lg:p-10 xl:p-12 animate-pulse-glow">
                        <div class="space-y-8 lg:space-y-10">
                            {{-- Badge --}}
                            <div class="inline-flex items-center gap-3">
                                <div class="w-12 h-12 xl:w-14 xl:h-14 rounded-2xl flex items-center justify-center shadow-lg animate-float" style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover)); box-shadow: 0 8px 30px rgba(129, 140, 248, 0.3);">
                                    <svg class="w-6 h-6 xl:w-7 xl:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span class="px-4 py-2 rounded-full text-[10px] xl:text-xs font-bold uppercase tracking-wider" style="background: rgba(129, 140, 248, 0.12); border: 1px solid rgba(129, 140, 248, 0.15); color: #a5b4fc;">
                                    Plateforme Premium
                                </span>
                            </div>
                            
                            {{-- Heading --}}
                            <div class="space-y-4">
                                <h2 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-white leading-tight" style="font-family: 'Outfit', sans-serif;">
                                    L'immobilier<br/>
                                    <span style="background: linear-gradient(135deg, #a5b4fc, #818cf8, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                        Réinventé
                                    </span>
                                </h2>
                                <p class="text-sm xl:text-base leading-relaxed max-w-lg" style="color: var(--aurora-text-secondary);">
                                    Une suite complète d'outils puissants pour gérer vos biens, vos agents et vos clients.
                                </p>
                            </div>

                            {{-- Stats Grid --}}
                            <div class="grid grid-cols-3 gap-4 xl:gap-6 pt-6 xl:pt-8" style="border-top: 1px solid rgba(255,255,255,0.06);">
                                <div class="aurora-stat text-center">
                                    <div class="stat-value text-2xl xl:text-3xl font-bold text-white transition-all duration-300">100%</div>
                                    <div class="text-[10px] xl:text-xs font-semibold mt-1 xl:mt-1.5 uppercase tracking-wider" style="color: var(--aurora-text-secondary);">Sécurisé</div>
                                </div>
                                <div class="aurora-stat text-center">
                                    <div class="stat-value text-2xl xl:text-3xl font-bold text-white transition-all duration-300">24/7</div>
                                    <div class="text-[10px] xl:text-xs font-semibold mt-1 xl:mt-1.5 uppercase tracking-wider" style="color: var(--aurora-text-secondary);">Disponibilité</div>
                                </div>
                                <div class="aurora-stat text-center">
                                    <div class="stat-value text-2xl xl:text-3xl font-bold text-white transition-all duration-300">5K+</div>
                                    <div class="text-[10px] xl:text-xs font-semibold mt-1 xl:mt-1.5 uppercase tracking-wider" style="color: var(--aurora-text-secondary);">Utilisateurs</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Mini Cards --}}
                    <div class="absolute -bottom-4 -left-4 glass-card p-3 xl:p-4 animate-float hidden xl:flex items-center gap-3" style="animation-delay: 1s;">
                        <div class="w-9 h-9 xl:w-10 xl:h-10 rounded-xl flex items-center justify-center" style="background: rgba(129, 140, 248, 0.15);">
                            <svg class="w-4 h-4 xl:w-5 xl:h-5" style="color: var(--aurora-accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-white">+23%</div>
                            <div class="text-[10px] font-medium" style="color: var(--aurora-text-secondary);">Ce mois</div>
                        </div>
                    </div>

                    <div class="absolute -top-4 -right-4 glass-card p-3 xl:p-4 animate-float hidden xl:flex items-center gap-3" style="animation-delay: 2.5s;">
                        <div class="w-9 h-9 xl:w-10 xl:h-10 rounded-xl flex items-center justify-center" style="background: rgba(99, 102, 241, 0.15);">
                            <svg class="w-4 h-4 xl:w-5 xl:h-5" style="color: #a5b4fc;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-white">Nador</div>
                            <div class="text-[10px] font-medium" style="color: var(--aurora-text-secondary);">Tendance</div>
                        </div>
                    </div>
                </div>

                {{-- Copyright --}}
                <div class="absolute bottom-6 text-center w-full text-[10px] xl:text-xs font-medium" style="color: var(--aurora-text-secondary); opacity: 0.5;">
                    &copy; {{ date('Y') }} Rifliving Inc. Tous droits réservés.
                </div>
            </div>
        </div>
    </div>
</div>
