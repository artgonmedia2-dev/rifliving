@extends('layouts.dashboard')

@section('title', 'Chatbot — Base de connaissances')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[var(--aurora-text)]" style="font-family: var(--font-heading)">🤖 Chatbot Rifi — Base de connaissances</h1>
            <p class="text-sm text-[var(--aurora-text-secondary)] mt-1">Gérez les réponses et le comportement de l'assistant IA</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.chatbot.conversations') }}" class="aurora-btn-outline px-4 py-2 text-sm">💬 Conversations</a>
            <a href="{{ route('admin.chatbot.create') }}" class="aurora-btn px-4 py-2 text-sm">+ Nouvelle entrée</a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="aurora-card p-4 text-center">
            <p class="text-2xl font-bold text-[var(--aurora-primary)]">{{ $stats['total_entries'] }}</p>
            <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Entrées</p>
        </div>
        <div class="aurora-card p-4 text-center">
            <p class="text-2xl font-bold text-emerald-500">{{ $stats['active_entries'] }}</p>
            <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Actives</p>
        </div>
        <div class="aurora-card p-4 text-center">
            <p class="text-2xl font-bold text-blue-500">{{ $stats['total_conversations'] }}</p>
            <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Conversations</p>
        </div>
        <div class="aurora-card p-4 text-center">
            <p class="text-2xl font-bold text-purple-500">{{ $stats['total_messages'] }}</p>
            <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Messages</p>
        </div>
        <div class="aurora-card p-4 text-center">
            <p class="text-2xl font-bold text-amber-500">{{ $stats['avg_rating'] ? number_format($stats['avg_rating'], 1) : '—' }}</p>
            <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Note moyenne</p>
        </div>
    </div>

    {{-- Search & Filters --}}
    <div class="aurora-card p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une entrée..." class="aurora-input flex-1">
            <select name="category" class="aurora-select w-full sm:w-48">
                <option value="">Toutes catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
            <button type="submit" class="aurora-btn px-6 py-2 text-sm">Filtrer</button>
        </form>
    </div>

    {{-- Entries Table --}}
    <div class="aurora-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-[var(--aurora-surface-hover)]">
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Intent</th>
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Question</th>
                        <th class="text-left px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Catégorie</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Rôles</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Hits</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Statut</th>
                        <th class="text-center px-4 py-3 font-semibold text-[var(--aurora-text-secondary)]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--aurora-divider)]">
                    @forelse($entries as $entry)
                    <tr class="hover:bg-[var(--aurora-surface-hover)] transition-colors">
                        <td class="px-4 py-3">
                            <code class="text-xs bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded">{{ $entry->intent }}</code>
                        </td>
                        <td class="px-4 py-3 max-w-xs truncate text-[var(--aurora-text)]">{{ Str::limit($entry->question, 50) }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-medium bg-slate-100 px-2 py-0.5 rounded-full">{{ ucfirst($entry->category) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($entry->role_targets)
                                @foreach($entry->role_targets as $role)
                                    <span class="text-xs bg-purple-50 text-purple-700 px-1.5 py-0.5 rounded">{{ $role }}</span>
                                @endforeach
                            @else
                                <span class="text-xs text-slate-400">Tous</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center font-medium text-[var(--aurora-text)]">{{ $entry->hit_count }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($entry->is_active)
                                <span class="inline-flex w-2 h-2 bg-emerald-500 rounded-full"></span>
                            @else
                                <span class="inline-flex w-2 h-2 bg-slate-300 rounded-full"></span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.chatbot.edit', $entry) }}" class="text-indigo-500 hover:text-indigo-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.chatbot.destroy', $entry) }}" onsubmit="return confirm('Supprimer cette entrée ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-[var(--aurora-text-secondary)]">Aucune entrée trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[var(--aurora-divider)]">
            {{ $entries->links() }}
        </div>
    </div>
</div>
@endsection
