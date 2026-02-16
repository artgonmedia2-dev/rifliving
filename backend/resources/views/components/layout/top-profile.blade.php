<div class="flex items-center gap-4">
    <a href="{{ route('chat.index') }}" class="relative p-2 text-slate-400 hover:text-[var(--aurora-primary)] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        @php
            $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
        @endphp
        @if($unreadCount > 0)
            <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center border-2 border-[var(--aurora-surface)]">{{ $unreadCount }}</span>
        @endif
    </a>
    <a href="{{ route('profile.show') }}" class="flex items-center gap-3 p-1 rounded-full hover:bg-slate-50 transition-all border border-transparent hover:border-slate-100">
        <div class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-100 text-[var(--aurora-primary)] font-bold text-xs">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <span class="hidden sm:block text-sm font-bold text-slate-600">{{ auth()->user()->name }}</span>
    </a>
</div>
