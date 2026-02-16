<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 transition-all hover:opacity-80">
    @php
        $platformLogo = \App\Models\Setting::getSetting('platform_logo');
    @endphp
    @if($platformLogo)
        <img src="{{ Storage::url($platformLogo) }}" alt="Logo" class="h-10 w-auto object-contain">
    @else
        <div class="w-10 h-10 flex items-center justify-center rounded-xl shadow-lg shadow-indigo-100/50" style="background: linear-gradient(135deg, var(--aurora-primary), var(--aurora-primary-hover));">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
        </div>
    @endif
    <div class="flex flex-col">
        <span class="text-xl font-black tracking-tight text-[var(--aurora-text)]" style="font-family: 'Outfit', sans-serif;">
            Rif<span class="text-[var(--aurora-primary)]">living</span>
        </span>
        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 -mt-1">Intelligence</span>
    </div>
</a>
