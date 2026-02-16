<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="relative p-2.5 bg-white rounded-2xl border border-slate-100 shadow-sm text-slate-400 hover:text-blue-600 hover:shadow-md transition-all active:scale-95 group">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 w-5 h-5 bg-red-500 text-white text-[9px] font-black rounded-full border-4 border-white flex items-center justify-center -mr-1.5 -mt-1.5 shadow-sm animate-pulse">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    {{-- Dropdown Tray --}}
    <div x-show="open" 
         @click.away="open = false"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute right-0 mt-4 w-80 bg-white/90 backdrop-blur-xl rounded-[2.5rem] border border-white/60 shadow-2xl shadow-blue-900/10 z-50 overflow-hidden">
        
        <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-white/50">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-tighter">Notifications</h3>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-[9px] font-black text-blue-600 uppercase tracking-widest hover:underline">Tout marquer lu</button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto divide-y divide-slate-50">
            @forelse($notifications as $notif)
                <div wire:click="markAsRead('{{ $notif->id }}')" 
                    class="p-5 hover:bg-slate-50 transition-colors cursor-pointer group {{ $notif->unread() ? 'bg-blue-50/30' : '' }}">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 
                            {{ $notif->data['type'] === 'booking_created' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                            @if($notif->data['type'] === 'booking_created')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-700 leading-tight mb-1 group-hover:text-blue-600 transition-colors">{{ $notif->data['message'] }}</p>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        @if($notif->unread())
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Aucune alerte</p>
                </div>
            @endforelse
        </div>

        <a href="#" class="block p-4 bg-slate-50 text-center text-[10px] font-black text-slate-500 hover:text-blue-600 uppercase tracking-widest transition-colors">
            Voir tout l'historique
        </a>
    </div>
    <audio id="notification-sound" src="/sounds/notification.mp3" preload="auto"></audio>

    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('play-notification-sound', () => {
                const audio = document.getElementById('notification-sound');
                if (audio) {
                    audio.currentTime = 0;
                    audio.play().catch(e => console.log('Autoplay blocked'));
                }
            });
        });
    </script>
</div>
