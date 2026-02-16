@extends('layouts.frontend')

@section('title', 'Passer au ' . ucfirst($targetPlan) . ' — Rifliving')

@section('content')

@php
    $accentColor = $targetPlan === 'premium' ? 'indigo' : 'purple';
    $bgGradient = $targetPlan === 'premium' 
        ? 'from-indigo-600 to-blue-700' 
        : 'from-purple-600 to-indigo-700';
@endphp

<section class="min-h-screen pt-20 pb-16 bg-slate-50 relative overflow-hidden">
    {{-- Decorative backgrounds --}}
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-{{ $accentColor }}-100/50 rounded-full blur-3xl -mr-64 -mt-32"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-100/40 rounded-full blur-3xl -ml-32 -mb-32"></div>

    <div class="max-w-6xl mx-auto px-5 sm:px-8 relative z-10">
        
        {{-- Back Link --}}
        <a href="{{ route('subscription.my-plan') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-{{ $accentColor }}-600 transition-colors text-xs font-bold uppercase tracking-widest mb-10 group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Retour au Dashboard
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- LEFT COLUMN: THE OFFER --}}
            <div class="lg:col-span-5 space-y-8">
                <div class="reveal">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-{{ $accentColor }}-100 text-{{ $accentColor }}-700 text-[10px] font-black uppercase tracking-[.2em] mb-6">
                        {{ $targetPlan === 'premium' ? '✦' : '🚀' }} Subscription Upgrade
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black font-display text-slate-900 leading-[1.1] mb-6">
                        Débloquez tout votre <span class="text-gradient">potentiel</span>
                    </h1>
                    <p class="text-lg text-slate-500 font-medium leading-relaxed mb-8">
                        Rejoignez nos membres privilégiés et profitez d'outils professionnels pour accélérer vos transactions à Al Hoceima et Nador.
                    </p>
                </div>

                {{-- Plan Card (Glassmorphism) --}}
                <div class="reveal bg-white/70 backdrop-blur-xl rounded-[2.5rem] p-8 border border-white/50 shadow-2xl shadow-{{ $accentColor }}-100/50">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Plan Sélectionné</p>
                            <h2 class="text-2xl font-black text-slate-900 capitalize">{{ $targetPlan }}</h2>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-black text-{{ $accentColor }}-600">{{ $planConfig['price'] }} <span class="text-sm">DH/mois</span></p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Facturation mensuelle</p>
                        </div>
                    </div>

                    <div class="space-y-4 mb-8">
                        @foreach($planConfig['features'] as $feature)
                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/50 border border-white hover:bg-white transition-all group">
                            <div class="w-6 h-6 rounded-lg bg-{{ $accentColor }}-50 text-{{ $accentColor }}-500 flex items-center justify-center shrink-0 group-hover:bg-{{ $accentColor }}-500 group-hover:text-white transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-sm font-bold text-slate-700 leading-tight">{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>

                    {{-- Trust Badge --}}
                    <div class="pt-6 border-t border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Activation Sécurisée</p>
                            <p class="text-xs font-bold text-slate-700">Traitée manuellement par nos experts</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: THE FORM --}}
            <div class="lg:col-span-7">
                <div class="reveal delay-200 bg-white rounded-[2.5rem] p-8 sm:p-12 shadow-2xl shadow-slate-200/50 border border-slate-100">
                    <form action="{{ route('subscription.request-upgrade') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="space-y-10">
                            {{-- Step 1: Payment Method --}}
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-xl font-black text-slate-900 mb-1">Étape 1 : Mode de Paiement</h3>
                                    <p class="text-sm text-slate-500 font-medium">Choisissez comment vous souhaitez régler votre abonnement.</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="bank_transfer" class="peer sr-only" checked required>
                                        <div class="p-6 rounded-3xl bg-slate-50 border-2 border-transparent peer-checked:border-{{ $accentColor }}-500 peer-checked:bg-{{ $accentColor }}-50/30 transition-all hover:bg-slate-100">
                                            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">🏦</div>
                                            <p class="text-xs font-black text-slate-900 uppercase tracking-widest mb-1">Virement</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">RIB sur demande</p>
                                        </div>
                                        <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                            <div class="w-5 h-5 rounded-full bg-{{ $accentColor }}-500 text-white flex items-center justify-center">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="cash" class="peer sr-only">
                                        <div class="p-6 rounded-3xl bg-slate-50 border-2 border-transparent peer-checked:border-{{ $accentColor }}-500 peer-checked:bg-{{ $accentColor }}-50/30 transition-all hover:bg-slate-100">
                                            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">💵</div>
                                            <p class="text-xs font-black text-slate-900 uppercase tracking-widest mb-1">Espèces</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">À notre agence</p>
                                        </div>
                                        <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                            <div class="w-5 h-5 rounded-full bg-{{ $accentColor }}-500 text-white flex items-center justify-center">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="payment_method" value="check" class="peer sr-only">
                                        <div class="p-6 rounded-3xl bg-slate-50 border-2 border-transparent peer-checked:border-{{ $accentColor }}-500 peer-checked:bg-{{ $accentColor }}-50/30 transition-all hover:bg-slate-100">
                                            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">📝</div>
                                            <p class="text-xs font-black text-slate-900 uppercase tracking-widest mb-1">Chèque</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Ordre Rifliving</p>
                                        </div>
                                        <div class="absolute top-3 right-3 opacity-0 peer-checked:opacity-100 transition-opacity">
                                            <div class="w-5 h-5 rounded-full bg-{{ $accentColor }}-500 text-white flex items-center justify-center">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Step 2: Payment Proof --}}
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-xl font-black text-slate-900 mb-1">Étape 2 : Justificatif</h3>
                                    <p class="text-sm text-slate-500 font-medium">Téléchargez une capture d'écran ou une photo de votre reçu.</p>
                                </div>

                                <div class="relative">
                                    <label class="group block w-full aspect-[4/1.5] sm:aspect-[4/1] rounded-[2rem] border-2 border-dashed border-slate-200 hover:border-{{ $accentColor }}-400 hover:bg-{{ $accentColor }}-50/30 transition-all cursor-pointer overflow-hidden p-6 text-center flex flex-col items-center justify-center gap-3">
                                        <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center group-hover:scale-110 transition-all">
                                            <svg class="w-7 h-7 text-{{ $accentColor }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-slate-900">Cliquez pour téléverser</p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">JPG, PNG ou PDF (max 5 Mo)</p>
                                        </div>
                                        <input type="file" name="payment_proof" accept="image/*,.pdf" class="hidden" id="proof-input">
                                        
                                        {{-- Preview state --}}
                                        <div id="preview-container" class="absolute inset-0 bg-white hidden flex items-center justify-center p-4">
                                            <img id="image-preview" src="#" class="max-h-full rounded-2xl shadow-lg border border-slate-100">
                                            <div id="pdf-preview" class="hidden flex flex-col items-center gap-2">
                                                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center">
                                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                                </div>
                                                <p id="file-name" class="text-xs font-bold text-slate-700"></p>
                                            </div>
                                            <button type="button" onclick="resetFile()" class="absolute top-4 right-4 bg-red-500 text-white p-2 rounded-full shadow-lg hover:bg-red-600 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Step 3: Message --}}
                            <div class="space-y-4">
                                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Message pour l'administrateur (Optionnel)</h3>
                                <textarea name="user_message" rows="3" placeholder="Informations complémentaires sur votre paiement..." class="w-full px-6 py-5 bg-slate-50 border border-slate-200 rounded-3xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-{{ $accentColor }}-500/10 focus:bg-white focus:border-{{ $accentColor }}-500 transition-all resize-none"></textarea>
                            </div>

                            {{-- Errors --}}
                            @if($errors->any())
                                <div class="p-6 rounded-3xl bg-red-50 border border-red-100">
                                    <div class="flex gap-3">
                                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        <div class="space-y-1">
                                            @foreach($errors->all() as $error)
                                                <p class="text-xs font-black text-red-700 uppercase tracking-wide">{{ $error }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Actions --}}
                            <div class="flex flex-col sm:flex-row items-center gap-4 pt-4">
                                <button type="submit" class="w-full py-5 rounded-3xl bg-{{ $accentColor }}-600 hover:bg-{{ $accentColor }}-700 text-white text-xs font-black uppercase tracking-[.25em] shadow-2xl shadow-{{ $accentColor }}-500/40 active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                                    Soumettre ma demande
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </button>
                                <a href="{{ route('subscription.my-plan') }}" class="w-full sm:w-auto px-10 py-5 rounded-3xl bg-white border-2 border-slate-100 text-slate-400 text-xs font-black uppercase tracking-widest hover:border-slate-200 hover:text-slate-600 transition-all text-center">
                                    Plus tard
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Help Footer --}}
                <div class="mt-8 flex items-center justify-center gap-6 opacity-60 reveal delay-400">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Activation < 24h
                    </p>
                    <div class="w-1 h-1 bg-slate-300 rounded-full"></div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                        Support Prioritaire
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    const input = document.getElementById('proof-input');
    const previewContainer = document.getElementById('preview-container');
    const imagePreview = document.getElementById('image-preview');
    const pdfPreview = document.getElementById('pdf-preview');
    const fileName = document.getElementById('file-name');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            previewContainer.classList.remove('hidden');
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    pdfPreview.classList.add('hidden');
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('hidden');
                pdfPreview.classList.remove('hidden');
                fileName.textContent = file.name;
            }
        }
    });

    function resetFile() {
        input.value = '';
        previewContainer.classList.add('hidden');
    }
</script>
@endpush

@endsection
