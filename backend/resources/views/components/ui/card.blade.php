@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
    'glass' => true,
])

<div {{ $attributes->merge(['class' => ($glass ? 'glass-card' : 'bg-white border text-slate-800 shadow-sm border-slate-200') . ' overflow-hidden flex flex-col']) }}>
    @if($title || $subtitle || isset($header))
        <div class="px-6 py-4 border-b border-[var(--aurora-divider)] flex items-center justify-between gap-4">
            <div>
                @if($title)
                    <h3 class="text-sm font-black uppercase tracking-widest text-[var(--aurora-text)]">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-xs font-semibold text-slate-400 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if(isset($header))
                <div>{{ $header }}</div>
            @endif
        </div>
    @endif

    <div class="{{ $padding }} flex-1">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-6 py-4 bg-slate-50/50 border-t border-[var(--aurora-divider)]">
            {{ $footer }}
        </div>
    @endif
</div>
