@extends('layouts.dashboard')

@section('title', 'Gestion des Utilisateurs')

@section('breadcrumbs')
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-slate-400">Administration</span>
    </li>
    <li class="flex items-center">
        <svg class="h-5 w-5 flex-shrink-0 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" /></svg>
        <span class="ml-2 text-xs font-bold uppercase tracking-widest text-[var(--aurora-primary)]">Utilisateurs</span>
    </li>
@endsection

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-black text-[var(--aurora-text)] leading-tight">Annuaire des Utilisateurs</h1>
            <p class="text-slate-500 font-medium">Administration et modération des membres de la plateforme</p>
        </div>
        <div class="flex gap-3">
            <x-ui.badge type="info" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full mr-2"></span>
                {{ $users->total() }} Total
            </x-ui.badge>
            <x-ui.badge type="warning" class="px-4 py-2 border-slate-200">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-2 animate-pulse"></span>
                {{ $users->where('role', 'semsar')->where('is_verified', false)->count() }} À Vérifier
            </x-ui.badge>
        </div>
    </div>

    {{-- Filters --}}
    <x-ui.card padding="p-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher nom, email, ID..." 
                       class="aurora-input pl-11 !py-3">
            </div>
            
            <div class="md:col-span-2">
                <select name="role" class="aurora-input aurora-select !py-3">
                    <option value="">Tous les rôles</option>
                    <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Clients</option>
                    <option value="semsar" {{ request('role') === 'semsar' ? 'selected' : '' }}>Semsars</option>
                    <option value="proprietaire" {{ request('role') === 'proprietaire' ? 'selected' : '' }}>Propriétaires</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admins</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="aurora-input aurora-select !py-3">
                    <option value="">Tous les statuts</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Vérifiés</option>
                    <option value="unverified" {{ request('status') === 'unverified' ? 'selected' : '' }}>En attente</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <x-ui.button type="submit" class="w-full !py-3">
                    Filtrer
                </x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- Users List --}}
    <x-ui.card padding="p-0" glass="false">
        <div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
                    <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach(['Membre', 'Contact', 'Rôle', 'Activité', 'Actions'] as $header)
                                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">{{ $header }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                            @forelse($users as $user)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="relative">
                                                <div class="w-12 h-12 rounded-2xl bg-[var(--aurora-primary-glow)] flex items-center justify-center font-black text-lg text-[var(--aurora-primary)] border border-[var(--aurora-primary-glow)] group-hover:rotate-3 transition-transform">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                @if($user->is_verified)
                                                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center text-white">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-[var(--aurora-text)] group-hover:text-[var(--aurora-primary)] transition-colors">{{ $user->name }}</p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">ID: #{{ $user->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="text-sm font-bold text-slate-600">{{ $user->email }}</p>
                                        <p class="text-[10px] font-semibold text-slate-400">{{ $user->phone ?? 'Sans téléphone' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <x-ui.badge type="{{ $user->role === 'admin' ? 'premium' : ($user->role === 'semsar' ? 'info' : ($user->role === 'proprietaire' ? 'success' : 'info')) }}">
                                            {{ $user->role }}
                                        </x-ui.badge>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex items-center gap-2">
                                                <span class="w-1 h-1 bg-emerald-400 rounded-full"></span>
                                                <span class="text-[10px] font-black text-slate-400 uppercase">{{ $user->listings_count }} Annonces</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="w-1 h-1 bg-indigo-400 rounded-full"></span>
                                                <span class="text-[10px] font-black text-slate-400 uppercase">{{ $user->bookings_count }} Réservations</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-2 text-slate-400">
                                            <x-ui.button variant="secondary" size="xs" tag="a" href="{{ route('admin.users.show', $user->id) }}" icon="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            
                                            @if($user->role === 'semsar' && !$user->is_verified)
                                                <form method="POST" action="{{ route('admin.users.verify', $user->id) }}" class="inline">
                                                    @csrf
                                                    <x-ui.button type="submit" variant="ghost" size="xs" class="!bg-amber-50 !text-amber-500 hover:!bg-amber-100" icon="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Confirmer la suspension ?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <x-ui.button type="submit" variant="danger" size="xs" icon="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucun utilisateur trouvé</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-[var(--aurora-divider)]">
                {{ $users->links() }}
            </div>
        @endif
    </x-ui.card>
</div>
@endsection
