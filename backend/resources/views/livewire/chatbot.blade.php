<div 
    x-data="{ 
        showRating: false,
        rated: false,
    }"
    x-init="
        $wire.on('chatbot-scroll-bottom', () => {
            $nextTick(() => {
                const container = $refs.chatMessages;
                if (container) container.scrollTop = container.scrollHeight;
            });
        });
        $wire.on('chatbot-rated', () => {
            rated = true;
            setTimeout(() => { showRating = false; rated = false; }, 2000);
        });
    "
    class="fixed bottom-6 right-6 z-[9999] flex flex-col items-end gap-3"
    wire:ignore.self
>
    {{-- ═══════════ Chat Window ═══════════ --}}
    @if($isOpen)
    <div 
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="chatbot-window w-[380px] max-w-[calc(100vw-2rem)] h-[560px] max-h-[calc(100vh-8rem)] rounded-2xl overflow-hidden flex flex-col"
        style="box-shadow: 0 25px 60px -15px rgba(99, 102, 241, 0.25), 0 0 0 1px rgba(129, 140, 248, 0.1);"
    >
        {{-- Header --}}
        <div class="chatbot-header px-5 py-4 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-lg">
                        🤖
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-400 rounded-full border-2 border-indigo-600"></span>
                </div>
                <div>
                    <h3 class="font-semibold text-white text-sm">Rifi - Assistant IA</h3>
                    <p class="text-xs text-indigo-200">En ligne • Répond instantanément</p>
                </div>
            </div>
            <div class="flex items-center gap-1">
                {{-- Rating Button --}}
                <button 
                    @click="showRating = !showRating" 
                    class="p-2 text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors"
                    title="Évaluer la conversation"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </button>
                {{-- Reset Button --}}
                <button 
                    wire:click="resetConversation" 
                    class="p-2 text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors"
                    title="Nouvelle conversation"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
                {{-- Close Button --}}
                <button 
                    wire:click="closeChat" 
                    class="p-2 text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Rating Panel --}}
        <div x-show="showRating" x-transition class="px-5 py-3 bg-indigo-50 border-b border-indigo-100 shrink-0">
            <p class="text-xs font-medium text-indigo-700 mb-2">Comment évaluez-vous cette conversation ?</p>
            @if(!$isOpen)
            @else
            <div class="flex gap-1">
                @for($i = 1; $i <= 5; $i++)
                <button 
                    wire:click="rateConversation({{ $i }})"
                    class="p-1.5 hover:bg-indigo-100 rounded-lg transition-colors group"
                >
                    <svg class="w-6 h-6 text-indigo-300 group-hover:text-amber-400 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </button>
                @endfor
            </div>
            <p x-show="rated" x-transition class="text-xs text-emerald-600 mt-1 font-medium">✓ Merci pour votre avis !</p>
            @endif
        </div>

        {{-- Messages Area --}}
        <div 
            x-ref="chatMessages" 
            class="flex-1 overflow-y-auto p-4 space-y-4 bg-gradient-to-b from-slate-50 to-white chatbot-scrollbar"
        >
            @forelse($messages as $index => $msg)
                @if($msg['sender'] === 'bot')
                    {{-- Bot Message --}}
                    <div class="flex gap-2.5 max-w-[90%]" wire:key="msg-{{ $index }}">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs shrink-0 mt-1 shadow-md">
                            🤖
                        </div>
                        <div>
                            <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm border border-slate-100 text-sm text-slate-700 leading-relaxed chatbot-prose">
                                {!! \Illuminate\Support\Str::markdown($msg['content']) !!}
                            </div>
                            {{-- Actions --}}
                            @if(!empty($msg['actions']))
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach($msg['actions'] as $action)
                                <a 
                                    href="{{ $action['url'] ?? '#' }}" 
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium bg-indigo-50 text-indigo-700 rounded-full hover:bg-indigo-100 transition-colors border border-indigo-100"
                                >
                                    {{ $action['label'] }}
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                @endforeach
                            </div>
                            @endif
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $msg['time'] }}</span>
                        </div>
                    </div>
                @else
                    {{-- User Message --}}
                    <div class="flex justify-end" wire:key="msg-{{ $index }}">
                        <div class="max-w-[80%]">
                            <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-2xl rounded-tr-sm px-4 py-3 shadow-md text-sm leading-relaxed">
                                {{ $msg['content'] }}
                            </div>
                            <span class="text-[10px] text-slate-400 mt-1 block text-right">{{ $msg['time'] }}</span>
                        </div>
                    </div>
                @endif
            @empty
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center h-full text-center py-8">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center text-3xl mb-4 shadow-inner">
                        🤖
                    </div>
                    <h4 class="font-semibold text-slate-700 text-sm">Bienvenue !</h4>
                    <p class="text-xs text-slate-500 mt-1 max-w-[220px]">Je suis Rifi, votre assistant. Posez-moi vos questions !</p>
                </div>
            @endforelse

            {{-- Typing Indicator --}}
            @if($isTyping)
            <div class="flex gap-2.5 max-w-[90%]">
                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xs shrink-0">
                    🤖
                </div>
                <div class="bg-white rounded-2xl rounded-tl-sm px-4 py-3 shadow-sm border border-slate-100">
                    <div class="flex gap-1 items-center">
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Suggestions --}}
        @if(!empty($suggestions))
        <div class="px-4 py-2.5 bg-slate-50/80 border-t border-slate-100 shrink-0">
            <div class="flex gap-1.5 overflow-x-auto pb-1 chatbot-scrollbar-x">
                @foreach($suggestions as $suggestion)
                <button 
                    wire:click="selectSuggestion('{{ addslashes($suggestion['message']) }}')"
                    class="shrink-0 px-3 py-1.5 text-xs font-medium bg-white text-indigo-700 rounded-full hover:bg-indigo-50 transition-all border border-indigo-100 hover:border-indigo-200 hover:shadow-sm whitespace-nowrap"
                >
                    {{ $suggestion['label'] }}
                </button>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Input Area --}}
        <div class="px-4 py-3 bg-white border-t border-slate-100 shrink-0">
            <form wire:submit.prevent="sendMessage" class="flex items-center gap-2">
                <input 
                    wire:model="userMessage"
                    type="text" 
                    placeholder="Tapez votre message..."
                    class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-300 transition-all"
                    autocomplete="off"
                    x-on:keydown.enter="$wire.sendMessage()"
                >
                <button 
                    type="submit"
                    class="shrink-0 w-10 h-10 flex items-center justify-center bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl hover:from-indigo-600 hover:to-indigo-700 transition-all shadow-md hover:shadow-lg active:scale-95"
                    wire:loading.attr="disabled"
                >
                    <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <svg wire:loading class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </button>
            </form>
            <p class="text-[10px] text-slate-400 text-center mt-1.5">Propulsé par <span class="font-semibold text-indigo-500">Rifi AI</span> • Rifliving</p>
        </div>
    </div>
    @endif

    {{-- ═══════════ Floating Button ═══════════ --}}
    <button 
        wire:click="toggleChat"
        class="chatbot-fab group relative w-14 h-14 rounded-full flex items-center justify-center text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-110 active:scale-95"
        style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);"
    >
        {{-- Pulse ring --}}
        <span class="absolute inset-0 rounded-full bg-indigo-500 animate-ping opacity-20"></span>
        
        {{-- Icon --}}
        @if($isOpen)
            <svg class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        @else
            <svg class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        @endif
        
        {{-- Tooltip --}}
        <span class="absolute right-full mr-3 px-3 py-1.5 bg-slate-900 text-white text-xs font-medium rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-lg">
            Assistant Rifi 🤖
        </span>
    </button>
</div>
