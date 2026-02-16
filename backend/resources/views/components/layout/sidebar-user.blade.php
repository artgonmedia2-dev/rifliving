<div class="flex items-center gap-3 mb-4">
    <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-[var(--aurora-primary)] text-white font-black text-sm shadow-sm">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-bold truncate text-[var(--aurora-text)]">{{ auth()->user()->name }}</p>
        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ auth()->user()->role }}</p>
    </div>
</div>
<form method="POST" action="{{ route('auth.logout') }}">
    @csrf
    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-black uppercase tracking-widest bg-slate-100 hover:bg-red-50 hover:text-red-500 transition-all rounded-xl border border-slate-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
        Déconnexion
    </button>
</form>
