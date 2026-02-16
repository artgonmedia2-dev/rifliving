@extends('layouts.dashboard')

@section('title', 'Chatbot — Conversations')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[var(--aurora-text)]" style="font-family: var(--font-heading)">💬 Conversations du chatbot</h1>
            <p class="text-sm text-[var(--aurora-text-secondary)] mt-1">Historique de toutes les conversations utilisateur</p>
        </div>
        <a href="{{ route('admin.chatbot.index') }}" class="aurora-btn-outline px-4 py-2 text-sm">← Base de connaissances</a>
    </div>

    <div class="aurora-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[var(--aurora-surface-hover)]">
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Utilisateur</th>
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Rôle</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Messages</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Statut</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Note</th>
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Date</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Détails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--aurora-divider)]">
                    @forelse($conversations as $conv)
                    <tr class="hover:bg-[var(--aurora-surface-hover)] transition-colors">
                        <td class="px-4 py-3 font-medium text-[var(--aurora-text)]">{{ $conv->user->name ?? 'Inconnu' }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-medium bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full">{{ $conv->user->role ?? '—' }}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-medium">{{ $conv->messages_count }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($conv->status === 'active')
                                <span class="inline-flex items-center gap-1 text-xs text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">● Actif</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">● Fermé</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($conv->satisfaction_rating)
                                <span class="text-amber-500 font-medium">{{ $conv->satisfaction_rating }}/5 ⭐</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-[var(--aurora-text-secondary)] text-xs">{{ $conv->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.chatbot.conversation-detail', $conv) }}" class="text-indigo-500 hover:text-indigo-700">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-[var(--aurora-text-secondary)]">Aucune conversation</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[var(--aurora-divider)]">
            {{ $conversations->links() }}
        </div>
    </div>
</div>
@endsection
