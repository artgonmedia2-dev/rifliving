@props([
    'type' => 'info',
])

@php
    $types = [
        'success' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
        'warning' => 'bg-amber-50 text-amber-600 border-amber-100',
        'error' => 'bg-red-50 text-red-600 border-red-100',
        'info' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
        'premium' => 'premium-badge',
    ];

    $classes = "inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border " . ($types[$type] ?? $types['info']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
