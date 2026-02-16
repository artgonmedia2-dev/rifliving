<div class="h-[calc(100vh-12rem)] flex flex-col bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-[var(--aurora-border)] overflow-hidden relative" 
     x-data="{ 
        typing: false, 
        timeout: null,
        scrollToBottom() { 
            const container = this.$refs.messagesContainer;
            container.scrollTop = container.scrollHeight;
        }
     }"
     x-init="scrollToBottom(); $watch('messages', () => $nextTick(() => scrollToBottom()))">
     
    {{-- Background Accent --}}
    <div class="absolute top-0 right-0 w-64 h-64 bg-[var(--aurora-primary-glow)] rounded-full blur-3xl -mr-32 -mt-32 opacity-20 pointer-events-none"></div>

    {{-- Header --}}
    <div class="px-6 sm:px-8 py-5 bg-white/60 backdrop-blur-md border-b border-[var(--aurora-border)] flex items-center justify-between relative z-20">
        <div class="flex items-center gap-4">
            <a href="{{ route('chat.index') }}" class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-900 hover:text-white transition-all group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="relative">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg overflow-hidden" 
                     style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover));">
                    @if($otherUser->avatar_path)
                        <img src="{{ Storage::url($otherUser->avatar_path) }}" class="w-full h-full object-cover">
                    @else
                        {{ substr($otherUser->name, 0, 1) }}
                    @endif
                </div>
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-4 border-white rounded-full"></div>
            </div>
            <div>
                <h2 class="text-xl font-bold text-[var(--aurora-text)] tracking-tight" style="font-family: 'Outfit', sans-serif;">{{ $otherUser->name }}</h2>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">En ligne</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($otherUser->phone)
                <a href="{{ route('chat.whatsapp', $otherUser->id) }}" class="hidden sm:flex items-center gap-2 bg-green-50 text-green-600 px-5 py-2.5 rounded-xl font-black uppercase tracking-widest text-[10px] hover:bg-green-600 hover:text-white transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    WhatsApp
                </a>
            @endif
        </div>
    </div>

    {{-- Listing Context --}}
    @if($listing)
        <div class="px-6 sm:px-8 py-3.5 bg-slate-50 border-b border-[var(--aurora-border)] flex items-center justify-between group cursor-pointer hover:bg-slate-100/80 transition-colors">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl overflow-hidden bg-white border border-[var(--aurora-border)] shadow-sm">
                    @if(!empty($listing->photos))
                        <img src="{{ $listing->photos[0] }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Référence de l'annonce</p>
                    <h3 class="text-xs font-black text-[var(--aurora-text)] line-clamp-1 group-hover:text-[var(--aurora-primary)] transition-colors">{{ $listing->title }}</h3>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm font-black text-[var(--aurora-primary)] tabular-nums">{{ number_format($listing->price, 0, ',', ' ') }} DH</p>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $listing->city }}</p>
            </div>
        </div>
    @endif

    {{-- Messages Area --}}
    <div x-ref="messagesContainer" class="flex-1 overflow-y-auto p-6 sm:p-8 space-y-6 bg-[#fafafa]">
        @php $lastDate = null; @endphp
        @foreach($messages as $msg)
            @php $currentDate = $msg->created_at->format('d/m/Y'); @endphp
            @if($currentDate !== $lastDate)
                <div class="flex justify-center my-8">
                    <span class="px-4 py-1.5 bg-white border border-[var(--aurora-border)] rounded-full text-[9px] font-black text-slate-400 uppercase tracking-widest shadow-sm">{{ $msg->created_at->translatedFormat('d F Y') }}</span>
                </div>
                @php $lastDate = $currentDate; @endphp
            @endif

            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }} group items-end gap-3">
                @if($msg->sender_id !== auth()->id())
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-[10px] uppercase overflow-hidden shadow-md" 
                         style="background: linear-gradient(135deg, var(--aurora-accent), var(--aurora-accent-hover));">
                        @if($otherUser->avatar_path)
                            <img src="{{ Storage::url($otherUser->avatar_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ substr($otherUser->name, 0, 1) }}
                        @endif
                    </div>
                @endif

                <div class="max-w-[80%] sm:max-w-[70%] space-y-2">
                    <div class="relative p-4 sm:p-5 rounded-[2rem] shadow-sm {{ $msg->sender_id === auth()->id() ? 'bg-slate-900 text-white rounded-br-lg sm:rounded-br-[2rem] sm:mr-1' : 'bg-white text-slate-700 border border-[var(--aurora-border)] rounded-bl-lg sm:rounded-bl-[2rem] sm:ml-1' }}">
                        @if($msg->attachment_path)
                            <div class="mb-3 rounded-2xl overflow-hidden bg-slate-800/20">
                                @if(str_contains($msg->attachment_type, 'image'))
                                    <div class="aspect-video relative group/img">
                                        <img src="{{ Storage::url($msg->attachment_path) }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center">
                                            <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" class="p-3 bg-white rounded-full text-slate-900 shadow-xl scale-90 group-hover/img:scale-100 transition-transform">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="p-4 flex items-center gap-3 bg-slate-50 border border-[var(--aurora-border)] rounded-2xl">
                                        <div class="w-10 h-10 bg-[var(--aurora-primary-glow)] text-[var(--aurora-primary)] rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-black text-slate-900 truncate">Document PDF</p>
                                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Voir le fichier</p>
                                        </div>
                                        <a href="{{ Storage::url($msg->attachment_path) }}" target="_blank" class="p-2 bg-white rounded-lg text-slate-300 hover:text-[var(--aurora-primary)] transition-colors border border-[var(--aurora-border)] shadow-sm">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <p class="text-sm font-semibold leading-relaxed">{{ $msg->message }}</p>
                        <div class="absolute {{ $msg->sender_id === auth()->id() ? 'left-[-4rem]' : 'right-[-4rem]' }} bottom-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-[10px] font-black text-slate-300 tabular-nums uppercase truncate">{{ $msg->created_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Typing Indicator --}}
        <div class="flex justify-start items-center gap-3 transition-opacity duration-300" :class="typing ? 'opacity-100' : 'opacity-0 pointer-events-none'">
            <div class="w-9 h-9 bg-slate-100 rounded-xl"></div>
            <div class="bg-white border border-[var(--aurora-border)] px-5 py-4 rounded-2xl rounded-bl-lg shadow-sm">
                <div class="flex gap-1.5">
                    <span class="w-1.5 h-1.5 bg-[var(--aurora-primary)]/40 rounded-full animate-bounce [animation-duration:1s]"></span>
                    <span class="w-1.5 h-1.5 bg-[var(--aurora-primary)]/40 rounded-full animate-bounce [animation-duration:1s] [animation-delay:0.2s]"></span>
                    <span class="w-1.5 h-1.5 bg-[var(--aurora-primary)]/40 rounded-full animate-bounce [animation-duration:1s] [animation-delay:0.4s]"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Input Area --}}
    <div class="px-6 sm:px-8 py-6 bg-white border-t border-[var(--aurora-border)] relative z-20">
        @if($attachment)
            <div class="mb-4 p-4 bg-[var(--aurora-primary-glow)] rounded-2xl border border-[var(--aurora-primary)]/20 flex items-center justify-between animate-fade-in">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 bg-[var(--aurora-primary)] rounded-xl flex items-center justify-center text-white shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 00-5.656-5.656l-6.415 6.414a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </div>
                    <div class="truncate">
                        <p class="text-[9px] font-black text-[var(--aurora-primary)] uppercase tracking-widest">Fichier prêt à l'envoi</p>
                        <p class="text-xs font-black text-slate-700 truncate">{{ $attachment->getClientOriginalName() }}</p>
                    </div>
                </div>
                <button wire:click="$set('attachment', null)" class="w-8 h-8 rounded-full border border-[var(--aurora-primary)]/20 flex items-center justify-center text-[var(--aurora-primary)] hover:bg-white transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <form wire:submit.prevent="sendMessage" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 relative group">
                <input type="text" 
                       wire:model="messageText" 
                       placeholder="Écrivez votre message..." 
                       class="w-full px-8 py-5 bg-slate-50 border-2 border-transparent rounded-[2.5rem] focus:bg-white focus:border-[var(--aurora-primary)] focus:outline-none transition-all text-slate-900 font-bold placeholder:text-slate-300"
                       @keydown="
                            if (!typing) { typing = true; }
                            clearTimeout(timeout);
                            timeout = setTimeout(() => { typing = false }, 3000);
                       ">
                
                <label class="absolute right-4 top-1/2 -translate-y-1/2 cursor-pointer p-2.5 bg-white rounded-xl shadow-sm border border-[var(--aurora-border)] text-slate-400 hover:text-[var(--aurora-primary)] transition-all active:scale-90">
                    <input type="file" wire:model="attachment" class="hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 00-5.656-5.656l-6.415 6.414a6 6 0 108.486 8.486L20.5 13"/></svg>
                </label>
            </div>

            <button type="submit" 
                    class="bg-slate-900 hover:bg-slate-800 text-white font-black px-12 py-5 rounded-[2.5rem] shadow-xl shadow-slate-200 transition-all uppercase tracking-widest text-[11px] active:scale-95 flex items-center justify-center gap-3 group"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Envoyer</span>
                <span wire:loading>...</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 group-hover:-translate-y-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
    </div>
</div>
