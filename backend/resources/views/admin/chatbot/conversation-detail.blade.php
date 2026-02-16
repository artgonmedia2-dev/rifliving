@extends('layouts.dashboard')

@section('title', 'Conversation #' . $conversation->id)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.chatbot.conversations') }}" class="p-2 hover:bg-[var(--aurora-surface-hover)] rounded-lg transition-colors">
            <svg class="w-5 h-5 text-[var(--aurora-text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-[var(--aurora-text)]" style="font-family: var(--font-heading)">Conversation #{{ $conversation->id }}</h1>
            <p class="text-sm text-[var(--aurora-text-secondary)]">{{ $conversation->user->name ?? 'Inconnu' }} ({{ $conversation->user->role ?? '—' }}) • {{ $conversation->created_at->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="aurora-card p-4 flex items-center gap-6 text-sm">
        <div>
            <span class="text-[var(--aurora-text-secondary)]">Statut :</span>
            <span class="font-medium {{ $conversation->status === 'active' ? 'text-emerald-600' : 'text-slate-500' }}">{{ ucfirst($conversation->status) }}</span>
        </div>
        <div>
            <span class="text-[var(--aurora-text-secondary)]">Messages :</span>
            <span class="font-medium">{{ $conversation->messages->count() }}</span>
        </div>
        @if($conversation->satisfaction_rating)
        <div>
            <span class="text-[var(--aurora-text-secondary)]">Note :</span>
            <span class="font-medium text-amber-500">{{ $conversation->satisfaction_rating }}/5 ⭐</span>
        </div>
        @endif
        @if($conversation->feedback)
        <div>
            <span class="text-[var(--aurora-text-secondary)]">Feedback :</span>
            <span class="font-medium">{{ $conversation->feedback }}</span>
        </div>
        @endif
    </div>

    {{-- Messages --}}
    <div class="aurora-card p-6 space-y-4">
        @foreach($conversation->messages as $msg)
        <div class="flex gap-3 {{ $msg->sender === 'user' ? 'justify-end' : '' }}">
            @if($msg->sender === 'bot')
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-sm shrink-0">🤖</div>
            @endif
            <div class="max-w-[80%]">
                <div class="{{ $msg->sender === 'user' ? 'bg-indigo-50 text-indigo-900' : 'bg-slate-50 text-slate-700' }} rounded-2xl px-4 py-3 text-sm">
                    {!! \Illuminate\Support\Str::markdown($msg->content) !!}
                </div>
                <div class="flex items-center gap-2 mt-1 {{ $msg->sender === 'user' ? 'justify-end' : '' }}">
                    <span class="text-[10px] text-slate-400">{{ $msg->created_at->format('H:i') }}</span>
                    @if($msg->intent_matched)
                    <code class="text-[10px] bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded">{{ $msg->intent_matched }}</code>
                    @endif
                    @if($msg->confidence)
                    <span class="text-[10px] text-slate-400">{{ round($msg->confidence * 100) }}%</span>
                    @endif
                </div>
            </div>
            @if($msg->sender === 'user')
            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-sm shrink-0">👤</div>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection
