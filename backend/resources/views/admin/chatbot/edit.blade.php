@extends('layouts.dashboard')

@section('title', 'Chatbot — Modifier entrée')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.chatbot.index') }}" class="p-2 hover:bg-[var(--aurora-surface-hover)] rounded-lg transition-colors">
            <svg class="w-5 h-5 text-[var(--aurora-text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-[var(--aurora-text)]" style="font-family: var(--font-heading)">Modifier : {{ $chatbot->intent }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.chatbot.update', $chatbot) }}" class="aurora-card p-6 space-y-5">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Intent *</label>
                <input type="text" name="intent" value="{{ old('intent', $chatbot->intent) }}" class="aurora-input w-full" required>
                @error('intent') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Catégorie *</label>
                <input type="text" name="category" value="{{ old('category', $chatbot->category) }}" class="aurora-input w-full" list="categories" required>
                <datalist id="categories">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
                @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Mots-clés * <span class="font-normal text-[var(--aurora-text-secondary)]">(séparés par des virgules)</span></label>
            <input type="text" name="keywords" value="{{ old('keywords', implode(', ', $chatbot->keywords ?? [])) }}" class="aurora-input w-full" required>
            @error('keywords') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Question type *</label>
            <input type="text" name="question" value="{{ old('question', $chatbot->question) }}" class="aurora-input w-full" required>
            @error('question') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Réponse * <span class="font-normal text-[var(--aurora-text-secondary)]">(Markdown supporté)</span></label>
            <textarea name="answer" rows="6" class="aurora-input w-full" required>{{ old('answer', $chatbot->answer) }}</textarea>
            @error('answer') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Rôles cibles</label>
                <div class="flex flex-wrap gap-3 mt-1">
                    @foreach(['client', 'semsar', 'proprietaire', 'admin'] as $role)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="role_targets[]" value="{{ $role }}" {{ in_array($role, $chatbot->role_targets ?? []) ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        {{ ucfirst($role) }}
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Priorité</label>
                <input type="number" name="priority" value="{{ old('priority', $chatbot->priority) }}" min="0" max="100" class="aurora-input w-full">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Actions suggérées <span class="font-normal text-[var(--aurora-text-secondary)]">(JSON)</span></label>
            <textarea name="suggested_actions" rows="2" class="aurora-input w-full font-mono text-xs">{{ old('suggested_actions', $chatbot->suggested_actions ? json_encode($chatbot->suggested_actions, JSON_UNESCAPED_UNICODE) : '') }}</textarea>
        </div>

        <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ $chatbot->is_active ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Active
            </label>
            <span class="text-xs text-[var(--aurora-text-secondary)]">• {{ $chatbot->hit_count }} hits</span>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[var(--aurora-divider)]">
            <a href="{{ route('admin.chatbot.index') }}" class="aurora-btn-outline px-6 py-2 text-sm">Annuler</a>
            <button type="submit" class="aurora-btn px-6 py-2 text-sm">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
