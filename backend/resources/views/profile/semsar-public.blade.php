@extends('layouts.app')

@section('title', 'Profil de ' . $semsar->name)

@section('content')
<div class="min-h-screen pb-20">
    {{-- Semsar Hero Header --}}
    <div class="relative py-16 mb-12 overflow-hidden">
        {{-- Background Accents --}}
        <div class="absolute top-0 right-0 -mr-32 -mt-32 w-[30rem] h-[30rem] bg-indigo-50/40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-96 h-96 bg-indigo-50/40 rounded-full blur-3xl"></div>

        <div class="relative px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-10">
            <div class="relative group">
                <div class="w-36 h-36 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-[2.5rem] p-1 shadow-2xl shadow-indigo-100 group-hover:rotate-6 transition-transform">
                    <div class="w-full h-full bg-white rounded-[2.3rem] flex items-center justify-center overflow-hidden">
                        <span class="text-5xl font-black text-indigo-600 uppercase">{{ substr($semsar->name, 0, 1) }}</span>
                    </div>
                </div>
                @if($semsar->is_verified)
                    <div class="absolute -bottom-2 -right-2 bg-indigo-600 text-white p-2.5 rounded-2xl shadow-xl border-4 border-white">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left flex-1">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mb-4">
                    <h1 class="text-5xl font-black text-slate-900 tracking-tight">{{ $semsar->name }}</h1>
                    <span class="px-5 py-1.5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-full shadow-lg">Semsar Certifié</span>
                </div>
                
                <div class="flex flex-wrap justify-center md:justify-start items-center gap-6 mb-8 text-slate-500 font-bold">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $semsar->email }}
                    </div>
                    @if($semsar->phone)
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $semsar->phone }}
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-center md:justify-start gap-8 py-6 border-t border-slate-100">
                    <div>
                        <div class="flex items-center gap-1 mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-2 text-2xl font-black text-slate-900">{{ number_format($averageRating, 1) }}</span>
                        </div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest text-center md:text-left">{{ $totalReviews }} évaluations clients</p>
                    </div>
                    <div class="h-12 w-px bg-slate-100 hidden sm:block"></div>
                    <div class="hidden sm:block">
                        <div class="text-2xl font-black text-slate-900">{{ $semsar->listings()->where('status', 'active')->count() }}</div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Biens Actifs</p>
                    </div>
                </div>
            </div>

            @auth
                @if(auth()->id() !== $semsar->id)
                    <div class="w-full md:w-auto">
                        <a href="{{ route('chat.show', $semsar->id) }}" class="inline-flex items-center justify-center gap-3 w-full md:w-auto bg-slate-900 text-white font-black px-10 py-5 rounded-[2rem] hover:bg-slate-800 transition-all shadow-2xl shadow-slate-200 uppercase tracking-widest text-sm active:scale-95">
                            Contacter l'expert
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Reviews List --}}
            <div class="lg:col-span-2 space-y-10">
                <div class="flex items-center gap-4 mb-2">
                    <div class="w-1.5 h-8 bg-indigo-600 rounded-full"></div>
                    <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tight">Expériences Clients</h2>
                </div>

                @if($semsar->reviews->count() > 0)
                    <div class="space-y-6">
                        @foreach($semsar->reviews as $review)
                            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm relative group overflow-hidden">
                                <div class="flex items-start justify-between mb-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-indigo-600 font-black text-xl border border-slate-100">
                                            {{ substr($review->client->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900 uppercase tracking-wider text-sm">{{ $review->client->name }}</p>
                                            <p class="text-xs text-slate-400 font-bold tracking-widest">{{ $review->created_at->format('d F Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 px-3 py-1 bg-yellow-50 rounded-xl text-yellow-600 font-black text-sm">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        {{ $review->rating }}
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="text-slate-600 font-medium italic leading-relaxed text-lg border-l-4 border-slate-100 pl-6 ml-1">"{{ $review->comment }}"</p>
                                @endif
                                <div class="absolute bottom-0 right-0 w-24 h-24 bg-blue-50/20 rounded-tl-full blur-2xl -mr-12 -mb-12 pointer-events-none"></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-[2.5rem] p-16 text-center border border-slate-100 shadow-sm border-dashed">
                        <p class="text-slate-400 font-bold uppercase tracking-[0.2em]">Aucun avis publié pour le moment</p>
                    </div>
                @endif
            </div>

            {{-- Post Review Card --}}
            <div class="space-y-8">
                @auth
                    @if(auth()->user()->role === 'client' && auth()->id() !== $semsar->id)
                        <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 border border-slate-100 shadow-xl shadow-slate-200/50 sticky top-28">
                            <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tight mb-2">Noter l'expérience</h2>
                            <p class="text-slate-500 font-medium mb-8 text-sm leading-relaxed">Partagez votre avis pour aider la communauté Rifliving.</p>
                            
                            <form method="POST" action="{{ route('semsar.review.store', $semsar->id) }}" class="space-y-6">
                                @csrf
                                <div class="space-y-3">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Attribution des étoiles</label>
                                    <div class="flex justify-between items-center bg-slate-50 p-4 rounded-2xl border border-slate-100" id="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <button type="button" onclick="setRating({{ $i }})" class="star-rating w-10 h-10 text-slate-200 hover:text-yellow-400 hover:scale-125 transition-all outline-none focus:outline-none" data-rating="{{ $i }}">
                                                <svg class="w-full h-full" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="rating-input" required>
                                </div>

                                <div class="space-y-2">
                                    <textarea name="comment" rows="4" placeholder="Qu'avez-vous pensé du service de {{ $semsar->name }} ?"
                                        class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-slate-900 font-medium placeholder:text-slate-300"></textarea>
                                </div>

                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl shadow-xl shadow-blue-200 transition-all uppercase tracking-widest text-xs active:scale-95">
                                    Publier l'avis
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
                
                <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white">
                    <h3 class="text-xl font-black uppercase tracking-tight mb-4">Pourquoi Semsar Certifié ?</h3>
                    <ul class="space-y-4">
                        <li class="flex gap-3 text-sm font-medium text-slate-300">
                            <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Identité vérifiée par document officiel (CIN).
                        </li>
                        <li class="flex gap-3 text-sm font-medium text-slate-300">
                            <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Historique des transactions positif.
                        </li>
                        <li class="flex gap-3 text-sm font-medium text-slate-300">
                            <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Expert reconnu de la région du Rif.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function setRating(rating) {
        document.getElementById('rating-input').value = rating;
        document.querySelectorAll('.star-rating').forEach((star, index) => {
            if (index < rating) {
                star.classList.replace('text-slate-200', 'text-yellow-400');
            } else {
                star.classList.replace('text-yellow-400', 'text-slate-200');
            }
        });
    }
</script>
@endsection
