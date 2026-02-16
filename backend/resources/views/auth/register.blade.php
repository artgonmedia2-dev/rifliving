@extends('layouts.guest')

@section('content')
<div class="flex flex-col lg:flex-row min-h-screen" style="background: #ffffff;">
    {{-- Left Section: Register Form --}}
    <div class="w-full lg:w-[480px] xl:w-[520px] flex flex-col justify-center px-5 sm:px-8 lg:px-14 py-8 sm:py-10 overflow-y-auto" style="background: #ffffff;">
        <div class="max-w-[420px] w-full mx-auto">
            {{-- Logo --}}
            <div class="mb-6 sm:mb-8 animate-fade-in-up">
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

            {{-- Header --}}
            <div class="mb-5 sm:mb-7 animate-fade-in-up" style="animation-delay: 0.1s;">
                <h1 class="text-2xl sm:text-3xl font-bold mb-1.5 sm:mb-2 tracking-tight leading-tight" style="font-family: 'Outfit', sans-serif; color: #0f172a;">Créez votre compte</h1>
                <p class="text-sm sm:text-base font-medium" style="color: #64748b;">Rejoignez l'élite de l'immobilier au Maroc.</p>
            </div>

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-5 aurora-alert-danger">
                    <ul class="list-disc list-inside text-sm font-semibold space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('auth.register') }}" class="space-y-3.5 sm:space-y-4 animate-fade-in-up" style="animation-delay: 0.2s;" enctype="multipart/form-data">
                @csrf

                {{-- Nom complet --}}
                <div class="space-y-1.5">
                    <label class="aurora-label">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="aurora-input"
                           placeholder="Ex: Ahmed Alami">
                </div>

                {{-- Email --}}
                <div class="space-y-1.5">
                    <label class="aurora-label">Email professionnel</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="aurora-input"
                           placeholder="ahmed@example.com">
                </div>

                {{-- Password fields — stack on mobile, side by side on sm+ --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="aurora-label">Mot de passe</label>
                        <input type="password" name="password" required
                               class="aurora-input"
                               placeholder="••••••••">
                    </div>

                    <div class="space-y-1.5">
                        <label class="aurora-label">Confirmation</label>
                        <input type="password" name="password_confirmation" required
                               class="aurora-input"
                               placeholder="••••••••">
                    </div>
                </div>

                {{-- Phone + Role — stack on mobile, side by side on sm+ --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="aurora-label">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}"
                               class="aurora-input"
                               placeholder="06 00 00 00 00">
                    </div>

                    <div class="space-y-1.5">
                        <label class="aurora-label">Type de compte</label>
                        <select name="role" required id="role-select"
                                class="aurora-input aurora-select cursor-pointer">
                            <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Client</option>
                            <option value="proprietaire" {{ old('role') === 'proprietaire' ? 'selected' : '' }}>Propriétaire</option>
                            <option value="semsar" {{ old('role') === 'semsar' ? 'selected' : '' }}>Semsar</option>
                        </select>
                    </div>
                </div>

                {{-- Dynamic CIN Section for Semsars --}}
                <div id="cin-section" class="hidden space-y-3 pt-1">
                    <div class="p-4 sm:p-5 rounded-2xl space-y-3 sm:space-y-4" style="background: rgba(129, 140, 248, 0.05); border: 1px solid rgba(129, 140, 248, 0.1);">
                        <h3 class="text-[0.65rem] font-bold uppercase tracking-widest" style="color: var(--aurora-accent);">
                            <svg class="w-3.5 h-3.5 inline -mt-0.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Document de vérification
                        </h3>
                        <div class="grid grid-cols-1 gap-3">
                            <div class="space-y-1.5">
                                <label class="aurora-label text-[0.6rem]">Numéro CIN</label>
                                <input type="text" name="cin_number" value="{{ old('cin_number') }}"
                                       class="aurora-input" style="padding: 0.75rem 1rem;"
                                       placeholder="Ex: AB123456">
                            </div>
                            <div class="space-y-1.5">
                                <label class="aurora-label text-[0.6rem]">Fichier CIN (PDF/JPG)</label>
                                <input type="file" name="cin_file" accept=".pdf,.jpg,.jpeg,.png"
                                       class="aurora-input cursor-pointer text-xs file:hidden" style="padding: 0.65rem 1rem;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2 sm:pt-3">
                    <button type="submit" class="aurora-btn-primary flex items-center justify-center gap-3 group">
                        <span class="relative z-10 text-sm sm:text-base">Créer mon compte</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>

                {{-- Divider --}}
                <div class="relative py-3 sm:py-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full" style="border-top: 1px solid #e2e8f0;"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="px-4 text-[0.6rem] font-bold uppercase tracking-widest" style="background: #ffffff; color: #94a3b8;">
                            S'inscrire avec
                        </span>
                    </div>
                </div>

                {{-- Social Buttons --}}
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" class="aurora-social-btn">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-4 h-4" alt="Google">
                        <span class="text-sm">Google</span>
                    </button>
                    <button type="button" class="aurora-social-btn">
                        <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" class="w-4 h-4" alt="Facebook">
                        <span class="text-sm">Facebook</span>
                    </button>
                </div>
            </form>

            {{-- Footer --}}
            <p class="mt-5 sm:mt-7 text-center text-sm font-medium animate-fade-in-up" style="color: #64748b; animation-delay: 0.3s;">
                Vous avez déjà un compte ? 
                <a href="{{ route('login') }}" class="aurora-link font-bold">Se connecter</a>
            </p>
        </div>
    </div>

    {{-- Right Section: Brand Identity --}}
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
                        Expérience Immersive
                    </span>
                    <h2 class="text-3xl lg:text-4xl xl:text-5xl font-bold text-white leading-tight" style="font-family: 'Outfit', sans-serif;">
                        Redéfinissez votre futur
                        <span style="background: linear-gradient(135deg, #a5b4fc, #818cf8, #6366f1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            immobilier.
                        </span>
                    </h2>
                </div>
                
                {{-- Feature Cards --}}
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-8 xl:mb-10">
                    <div class="aurora-feature-card">
                        <div class="icon-wrap w-10 h-10 xl:w-12 xl:h-12 rounded-xl flex items-center justify-center mb-3 xl:mb-4" style="background: rgba(129, 140, 248, 0.15);">
                            <svg class="w-5 h-5 xl:w-6 xl:h-6" style="color: var(--aurora-accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="font-bold text-white mb-1.5 text-sm xl:text-base" style="font-family: 'Outfit', sans-serif;">Premium Local</h3>
                        <p class="text-xs leading-relaxed" style="color: var(--aurora-text-secondary);">Le meilleur de Nador et Al Hoceima à portée de clic.</p>
                    </div>
                    <div class="aurora-feature-card">
                        <div class="icon-wrap w-10 h-10 xl:w-12 xl:h-12 rounded-xl flex items-center justify-center mb-3 xl:mb-4" style="background: rgba(99, 102, 241, 0.15);">
                            <svg class="w-5 h-5 xl:w-6 xl:h-6" style="color: #a5b4fc;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <h3 class="font-bold text-white mb-1.5 text-sm xl:text-base" style="font-family: 'Outfit', sans-serif;">Smart Search</h3>
                        <p class="text-xs leading-relaxed" style="color: var(--aurora-text-secondary);">Algorithmes avancés pour trouver la perle rare.</p>
                    </div>
                </div>

                {{-- Social Proof --}}
                <div class="flex items-center gap-4 pt-5 xl:pt-6" style="border-top: 1px solid rgba(255,255,255,0.06);">
                    <div class="flex -space-x-3 flex-shrink-0">
                        @for ($i = 5; $i <= 8; $i++)
                            <img src="https://i.pravatar.cc/100?u={{ $i }}" class="w-8 h-8 xl:w-10 xl:h-10 rounded-full shadow-xl" style="border: 2px solid var(--aurora-bg);" alt="User">
                        @endfor
                    </div>
                    <p class="text-[10px] xl:text-xs font-bold uppercase tracking-wider" style="color: var(--aurora-text-secondary);">
                        Rejoignez +5,000 membres actifs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    select option {
        background: #ffffff;
        color: #0f172a;
    }

    /* Ensure form is scrollable on short mobile screens */
    @media (max-height: 700px) {
        .auth-form-section,
        .w-full.lg\:w-\[480px\] {
            justify-content: flex-start !important;
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }
    }

    /* Tighten spacing on small screens */
    @media (max-width: 639px) {
        .aurora-input {
            padding: 0.8rem 1rem !important;
            font-size: 0.9rem !important;
        }
        .aurora-btn-primary {
            padding: 0.9rem 1.25rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role-select');
        if (roleSelect) {
            roleSelect.addEventListener('change', function() {
                const cinSection = document.getElementById('cin-section');
                if (this.value === 'semsar') {
                    cinSection.classList.remove('hidden');
                    cinSection.style.animation = 'fadeInUp 0.4s ease forwards';
                    cinSection.querySelector('input[name="cin_number"]').required = true;
                } else {
                    cinSection.classList.add('hidden');
                    cinSection.style.animation = '';
                    cinSection.querySelector('input[name="cin_number"]').required = false;
                }
            });

            // Trigger on page load if old value was semsar
            if (roleSelect.value === 'semsar') {
                roleSelect.dispatchEvent(new Event('change'));
            }
        }
    });
</script>
@endpush
