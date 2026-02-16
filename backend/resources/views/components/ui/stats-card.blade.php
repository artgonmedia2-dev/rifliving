@props([
    'label' => null,
    'title' => null,
    'subtitle' => null,
    'value',
    'icon',
    'trend' => null,
    'trendUp' => true,
    'delay' => '0s',
    'color' => 'primary'
])

@php
    $colorClasses = [
        'primary' => ['bg' => 'var(--aurora-primary-glow)', 'text' => 'var(--aurora-primary)'],
        'success' => ['bg' => 'rgba(16, 185, 129, 0.08)', 'text' => '#10b981'],
        'warning' => ['bg' => 'rgba(245, 158, 11, 0.08)', 'text' => '#f59e0b'],
        'error'   => ['bg' => 'rgba(239, 68, 68, 0.08)', 'text' => '#ef4444'],
        'info'    => ['bg' => 'rgba(59, 130, 246, 0.08)', 'text' => '#3b82f6'],
        'purple'  => ['bg' => 'rgba(139, 92, 246, 0.08)', 'text' => '#8b5cf6'],
        'slate'   => ['bg' => 'rgba(100, 116, 139, 0.08)', 'text' => '#64748b'],
    ];

    $style = $colorClasses[$color] ?? $colorClasses['primary'];
@endphp

<div class="bg-white rounded-[2rem] p-5 sm:p-6 border border-[var(--aurora-border)] shadow-sm hover:shadow-md transition-all group animate-fade-in-up" 
     style="animation-delay: {{ $delay }};">
    
    <div class="flex items-start justify-between mb-5">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-transform group-hover:scale-110" 
             style="background: {{ $style['bg'] }}; color: {{ $style['text'] }};">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $icon }}"/>
            </svg>
        </div>
        
        @if($trend)
            <div class="scale-90 origin-top-right">
                <x-ui.badge :type="$trend === 'urgent' ? 'error' : ($trendUp ? 'success' : 'error')">
                    @if($trend !== 'urgent')
                        {{ $trendUp ? '+' : '-' }}{{ $trend }}%
                    @else
                        Urgent
                    @endif
                </x-ui.badge>
            </div>
        @endif
    </div>

    <div class="space-y-1">
        <h3 class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.15em] text-slate-400 truncate">
            {{ $label ?? $title }}
        </h3>
        <div class="text-2xl sm:text-3xl font-black tracking-tight text-[var(--aurora-text)] truncate" style="font-family: 'Outfit', sans-serif;">
            {{ $value }}
        </div>
        @if($subtitle)
            <p class="text-[9px] font-semibold text-slate-400 mt-1 truncate">{{ $subtitle }}</p>
        @endif
    </div>
</div>
