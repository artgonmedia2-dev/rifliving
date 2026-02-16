@props(['user' => null, 'size' => 'h-8 w-8'])

@php
    $name = $user?->name ?? 'U';
    $initials = collect(explode(' ', $name))
        ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->take(2)
        ->join('');
    
    // Generate a consistent color based on user name
    $colors = [
        'bg-indigo-100 text-indigo-600',
        'bg-emerald-100 text-emerald-600',
        'bg-amber-100 text-amber-600',
        'bg-rose-100 text-rose-600',
        'bg-sky-100 text-sky-600',
        'bg-violet-100 text-violet-600',
        'bg-teal-100 text-teal-600',
        'bg-orange-100 text-orange-600',
    ];
    $colorIndex = $user ? (crc32($user->name) % count($colors)) : 0;
    $colorClass = $colors[abs($colorIndex)];
@endphp

@if($user && $user->avatar_url ?? false)
    <img src="{{ $user->avatar_url }}" 
         alt="{{ $name }}" 
         class="{{ $size }} rounded-full object-cover ring-2 ring-white shadow-sm"
         title="{{ $name }}">
@else
    <div class="{{ $size }} {{ $colorClass }} rounded-full flex items-center justify-center ring-2 ring-white shadow-sm font-black text-[60%] uppercase tracking-wide"
         title="{{ $name }}">
        {{ $initials }}
    </div>
@endif
