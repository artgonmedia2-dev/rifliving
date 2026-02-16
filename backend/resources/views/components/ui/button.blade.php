@props([
    'variant' => 'primary',
    'size' => 'md',
    'loading' => false,
    'icon' => null,
    'tag' => 'button',
])

@php
    $baseStyles = "inline-flex items-center justify-center gap-2 font-bold transition-all disabled:opacity-50 disabled:cursor-not-allowed active:scale-[0.98]";
    
    $variants = [
        'primary' => "bg-gradient-to-br from-[var(--aurora-primary)] to-[var(--aurora-primary-hover)] text-white shadow-lg shadow-indigo-100/50 hover:shadow-xl hover:shadow-indigo-200/50",
        'secondary' => "bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 hover:border-slate-300",
        'danger' => "bg-red-50 text-red-600 border border-red-100 hover:bg-red-100",
        'ghost' => "bg-transparent text-slate-500 hover:bg-slate-100 hover:text-slate-700",
    ];

    $sizes = [
        'xs' => "px-2.5 py-1.5 text-[10px] uppercase tracking-widest rounded-lg",
        'sm' => "px-3.5 py-2 text-xs rounded-xl",
        'md' => "px-5 py-2.5 text-sm rounded-xl",
        'lg' => "px-8 py-3.5 text-base rounded-2xl",
    ];

    $classes = "{$baseStyles} {$variants[$variant]} {$sizes[$size]}";
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <svg class="{{ $size === 'xs' ? 'w-3 h-3' : 'w-5 h-5' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
        </svg>
    @endif
    
    <span>{{ $slot }}</span>
</{{ $tag }}>
