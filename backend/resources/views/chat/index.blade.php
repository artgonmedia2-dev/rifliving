@extends('layouts.app')

@section('title', 'Messagerie Premium - Rifliving')

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        {{-- Header Page --}}
        <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="text-4xl font-black text-slate-900 mb-2 tracking-tight">Messagerie</h1>
                <p class="text-slate-500 font-medium text-lg">Gérez vos conversations avec les experts du Rif.</p>
            </div>
            <div class="flex items-center gap-4 p-2 bg-white rounded-2xl border border-slate-100 shadow-sm">
                <span class="px-4 py-2 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-xl">
                    {{ $conversations->sum('unread_count') }} Non-lus
                </span>
                <div class="w-px h-6 bg-slate-100"></div>
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Canal Chiffré</p>
            </div>
        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden relative">
            {{-- Background Accent --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-50/30 rounded-full blur-3xl -mr-32 -mt-32"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 min-h-[650px] relative z-10">
                {{-- Sidebar: Conversations List --}}
                <div class="lg:col-span-4 border-r border-slate-50 overflow-y-auto bg-slate-50/30">
                    <div class="p-8 border-b border-slate-50 bg-white/50 backdrop-blur-sm sticky top-0 z-20">
                        <div class="relative group">
                            <input type="text" placeholder="Rechercher un contact..." 
                                class="w-full pl-12 pr-6 py-4 bg-slate-100/50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:outline-none transition-all text-xs font-bold placeholder:text-slate-400">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-50">
                        @forelse($conversations as $conv)
                            <a href="{{ route('chat.show', $conv['user']->id) }}" 
                                class="flex items-center gap-4 p-6 transition-all hover:bg-white group relative {{ request()->route('userId') == $conv['user']->id ? 'bg-white' : '' }}">
                                
                                @if(request()->route('userId') == $conv['user']->id)
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-indigo-600 rounded-r-full"></div>
                                @endif

                                <div class="relative flex-shrink-0">
                                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-100 group-hover:rotate-3 transition-transform">
                                        {{ substr($conv['user']->name, 0, 1) }}
                                    </div>
                                    @if($conv['unread_count'] > 0)
                                        <div class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white text-[10px] font-black rounded-full border-4 border-white flex items-center justify-center ring-4 ring-red-50 shadow-sm animate-pulse">
                                            {{ $conv['unread_count'] }}
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <h3 class="text-sm font-black text-slate-900 truncate uppercase tracking-tight">{{ $conv['user']->name }}</h3>
                                        <span class="text-[9px] font-black text-slate-300 uppercase tabular-nums">{{ $conv['last_message']->created_at->format('H:i') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-medium text-slate-500 truncate pr-4">
                                            @if($conv['last_message']->sender_id === auth()->id())
                                                <span class="text-indigo-500 font-black mr-1">Vous:</span>
                                            @endif
                                            {{ $conv['last_message']->message ?: 'Fichier envoyé' }}
                                        </p>
                                        @if($conv['last_message']->is_read && $conv['last_message']->sender_id === auth()->id())
                                            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="p-12 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6 text-slate-200">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                </div>
                                <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Silence radio...</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Main Content Window: Empty State or Active Conversation --}}
                <div class="lg:col-span-8 bg-[#fafafa] hidden lg:flex flex-col items-center justify-center p-12 overflow-hidden relative">
                    {{-- Decorative Blur --}}
                    <div class="absolute bottom-[-10%] left-[-10%] w-96 h-96 bg-indigo-50/50 rounded-full blur-3xl"></div>

                    <div class="relative z-10 text-center max-w-sm">
                        <div class="w-32 h-32 bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-200/50 flex items-center justify-center mx-auto mb-10 text-indigo-600 rotate-3 animate-bounce">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <h2 class="text-3xl font-black text-slate-900 mb-4 tracking-tight">Vos discussions</h2>
                        <p class="text-slate-500 font-medium mb-12">Sélectionnez une conversation dans la liste de gauche pour commencer à discuter avec vos contacts.</p>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Sécurisé</p>
                            </div>
                            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm text-center">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Temps Réel</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
