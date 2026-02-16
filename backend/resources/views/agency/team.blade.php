@extends('layouts.dashboard')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black font-display text-[var(--aurora-text)] tracking-tight">Équipe</h1>
            <p class="text-sm font-semibold text-slate-500 mt-1">
                {{ $agency->name }} · {{ $members->count() }} membres
            </p>
        </div>
        @if($canManageTeam)
            <button onclick="document.getElementById('invite-modal').classList.remove('hidden')"
                    class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/40 hover:bg-indigo-700 active:scale-[.97] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Inviter un membre
            </button>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-3 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl px-5 py-3 text-sm font-bold text-red-700">{{ session('error') }}</div>
    @endif

    {{-- Members Table --}}
    <div class="bg-white rounded-2xl border border-[var(--aurora-border)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 border-b border-[var(--aurora-border)]">
                        <th class="px-6 py-3 text-left text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Membre</th>
                        <th class="px-6 py-3 text-left text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Email</th>
                        <th class="px-6 py-3 text-left text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Rôle</th>
                        <th class="px-6 py-3 text-left text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Statut</th>
                        <th class="px-6 py-3 text-left text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Rejoint le</th>
                        @if($canManageTeam)
                            <th class="px-6 py-3 text-right text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--aurora-border)]">
                    @foreach($members as $member)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-black">
                                        {{ strtoupper(substr($member->name, 0, 2)) }}
                                    </div>
                                    <span class="text-sm font-bold text-slate-800">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-500">{{ $member->email }}</td>
                            <td class="px-6 py-4">
                                @if($canManageTeam && $member->pivot->agency_role !== 'owner' && $agencyRole === 'owner')
                                    <form method="POST" action="{{ route('agency.team.update-role', $member->id) }}" class="inline">
                                        @csrf @method('PUT')
                                        <select name="agency_role" onchange="this.form.submit()"
                                                class="text-[10px] font-extrabold uppercase tracking-widest bg-slate-100 border-0 rounded-full px-3 py-1 cursor-pointer hover:bg-indigo-50 transition-colors">
                                            @foreach(['manager', 'agent', 'assistant'] as $role)
                                                <option value="{{ $role }}" {{ $member->pivot->agency_role === $role ? 'selected' : '' }}>{{ $role }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full
                                        {{ $member->pivot->agency_role === 'owner' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $member->pivot->agency_role }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full
                                    {{ $member->pivot->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                                    {{ $member->pivot->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-400">
                                {{ \Carbon\Carbon::parse($member->pivot->created_at)->format('d/m/Y') }}
                            </td>
                            @if($canManageTeam)
                                <td class="px-6 py-4 text-right">
                                    @if($member->pivot->agency_role !== 'owner')
                                        <form method="POST" action="{{ route('agency.team.remove', $member->id) }}"
                                              onsubmit="return confirm('Retirer ce membre ?')" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[10px] font-extrabold uppercase tracking-widest text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-1.5 rounded-lg transition-all">
                                                Retirer
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-300">—</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Invite Modal --}}
@if($canManageTeam)
<div id="invite-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="document.getElementById('invite-modal').classList.add('hidden')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 space-y-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-black font-display text-slate-900">Inviter un membre</h3>
            <button onclick="document.getElementById('invite-modal').classList.add('hidden')" class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('agency.team.invite') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Email de l'utilisateur</label>
                <input type="email" name="email" required placeholder="email@exemple.com"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
            </div>
            <div>
                <label class="text-[10px] font-extrabold uppercase tracking-[.2em] text-slate-500 mb-1.5 block">Rôle dans l'agence</label>
                <select name="agency_role" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-indigo-200 focus:border-indigo-400 transition-all">
                    <option value="agent">Agent</option>
                    <option value="manager">Manager</option>
                    <option value="assistant">Assistant</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-3.5 rounded-xl text-xs font-extrabold uppercase tracking-widest shadow-lg shadow-indigo-200/40 hover:bg-indigo-700 active:scale-[.97] transition-all">
                Envoyer l'invitation
            </button>
        </form>
    </div>
</div>
@endif
@endsection
