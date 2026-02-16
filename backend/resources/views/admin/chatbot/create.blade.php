@extends('layouts.dashboard')

@section('title', 'Chatbot — Nouvelle entrée')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.chatbot.index') }}" class="p-2 hover:bg-[var(--aurora-surface-hover)] rounded-lg transition-colors">
            <svg class="w-5 h-5 text-[var(--aurora-text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-[var(--aurora-text)]" style="font-family: var(--font-heading)">Nouvelle entrée de connaissance</h1>
    </div>

    <form method="POST" action="{{ route('admin.chatbot.store') }}" class="aurora-card p-6 space-y-5">
        @csrf
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Intent *</label>
                <input type="text" name="intent" value="{{ old('intent') }}" class="aurora-input w-full" placeholder="booking.create" required>
                <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Identifiant unique (ex: booking.create)</p>
                @error('intent') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Catégorie *</label>
                <input type="text" name="category" value="{{ old('category') }}" class="aurora-input w-full" placeholder="booking" list="categories" required>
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
            <input type="text" name="keywords" value="{{ old('keywords') }}" class="aurora-input w-full" placeholder="réserver, visite, rendez-vous" required>
            @error('keywords') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Question type *</label>
            <input type="text" name="question" value="{{ old('question') }}" class="aurora-input w-full" placeholder="Comment demander une visite ?" required>
            @error('question') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Réponse * <span class="font-normal text-[var(--aurora-text-secondary)]">(Markdown supporté)</span></label>
            <textarea name="answer" rows="6" class="aurora-input w-full" placeholder="Réponse en markdown..." required>{{ old('answer') }}</textarea>
            @error('answer') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Rôles cibles</label>
                <div class="flex flex-wrap gap-3 mt-1">
                    @foreach(['client', 'semsar', 'proprietaire', 'admin'] as $role)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="role_targets[]" value="{{ $role }}" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        {{ ucfirst($role) }}
                    </label>
                    @endforeach
                </div>
                <p class="text-xs text-[var(--aurora-text-secondary)] mt-1">Laisser vide = tous les rôles</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Priorité</label>
                <input type="number" name="priority" value="{{ old('priority', 5) }}" min="0" max="100" class="aurora-input w-full">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-[var(--aurora-text)] mb-1.5">Actions suggérées <span class="font-normal text-[var(--aurora-text-secondary)]">(JSON)</span></label>
            <textarea name="suggested_actions" rows="2" class="aurora-input w-full font-mono text-xs" placeholder='[{"label":"Voir annonces","url":"/listings"}]'>{{ old('suggested_actions') }}</textarea>
        </div>

        <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Active
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[var(--aurora-divider)]">
            <a href="{{ route('admin.chatbot.index') }}" class="aurora-btn-outline px-6 py-2 text-sm">Annuler</a>
            <button type="submit" class="aurora-btn px-6 py-2 text-sm">Créer</button>
        </div>
    </form>
</div>
@endsection
