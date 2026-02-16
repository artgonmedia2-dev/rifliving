@extends('layouts.dashboard')

@section('title', 'Demandes d\'Upgrade')

@section('content')
    <div class="mb-8 items-end justify-between md:flex gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 leading-tight">Demandes d'Upgrade</h1>
            <p class="text-gray-600 font-medium">Validez les demandes de passage Premium / Pro</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <a href="{{ route('admin.subscriptions.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-2xl font-black text-sm hover:bg-gray-200 transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Abonnements
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 mb-4 border border-amber-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">En attente</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['pending'] }}</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 mb-4 border border-emerald-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Approuvées</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['approved'] }}</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center text-red-600 mb-4 border border-red-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Refusées</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['rejected'] }}</h3>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="bg-white rounded-3xl p-2 shadow-sm border border-gray-100 mb-6 inline-flex gap-1">
        <a href="{{ route('admin.upgrade-requests.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest {{ !request('status') || request('status') === 'pending' ? 'bg-amber-500 text-white' : 'text-gray-500 hover:bg-gray-50' }} transition-all">
            En attente ({{ $stats['pending'] }})
        </a>
        <a href="{{ route('admin.upgrade-requests.index', ['status' => 'approved']) }}" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest {{ request('status') === 'approved' ? 'bg-emerald-500 text-white' : 'text-gray-500 hover:bg-gray-50' }} transition-all">
            Approuvées
        </a>
        <a href="{{ route('admin.upgrade-requests.index', ['status' => 'rejected']) }}" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest {{ request('status') === 'rejected' ? 'bg-red-500 text-white' : 'text-gray-500 hover:bg-gray-50' }} transition-all">
            Refusées
        </a>
    </div>

    {{-- Requests List --}}
    <div class="space-y-4">
        @forelse($requests as $req)
            <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100 hover:shadow-lg transition-all">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    {{-- User Info --}}
                    <div class="flex items-start gap-4 flex-1">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg font-black text-white shrink-0
                            {{ $req->target_plan === 'premium' ? 'bg-indigo-600' : 'bg-purple-600' }}">
                            {{ strtoupper(substr($req->user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-black text-gray-900 truncate">{{ $req->user->name }}</h3>
                            <p class="text-[10px] font-bold text-gray-500">{{ $req->user->email }}</p>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider {{ $req->user_role === 'proprietaire' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                    {{ $req->user_role }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider {{ $req->target_plan === 'premium' ? 'bg-indigo-100 text-indigo-700' : 'bg-purple-100 text-purple-700' }}">
                                    → Plan {{ $req->target_plan }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider bg-gray-100 text-gray-600">
                                    {{ $req->payment_method === 'bank_transfer' ? 'Virement' : ($req->payment_method === 'cash' ? 'Espèces' : 'Chèque') }}
                                </span>
                            </div>
                            @if($req->user_message)
                                <p class="mt-3 text-xs font-semibold text-gray-500 italic">"{{ $req->user_message }}"</p>
                            @endif
                            @if($req->payment_proof)
                                <a href="{{ Storage::url($req->payment_proof) }}" target="_blank" class="inline-flex items-center gap-1.5 mt-2 text-[10px] font-black text-indigo-600 uppercase tracking-wider hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                    Voir la preuve
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Actions / Status --}}
                    <div class="flex items-center gap-3 shrink-0">
                        @if($req->status === 'pending')
                            <form action="{{ route('admin.upgrade-requests.approve', $req->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-emerald-700 active:scale-[.97] transition-all shadow-lg shadow-emerald-600/20">
                                    ✓ Approuver
                                </button>
                            </form>
                            <form action="{{ route('admin.upgrade-requests.reject', $req->id) }}" method="POST" class="inline" onsubmit="return confirm('Refuser cette demande ?');">
                                @csrf
                                <button type="submit" class="px-6 py-3 bg-red-50 text-red-600 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-red-100 active:scale-[.97] transition-all">
                                    ✕ Refuser
                                </button>
                            </form>
                        @elseif($req->status === 'approved')
                            <span class="px-4 py-2 rounded-xl bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest">
                                ✓ Approuvée le {{ $req->processed_at?->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="px-4 py-2 rounded-xl bg-red-100 text-red-700 text-[10px] font-black uppercase tracking-widest">
                                ✕ Refusée le {{ $req->processed_at?->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Timestamp --}}
                <div class="mt-4 text-[10px] font-bold text-gray-400">
                    Demande soumise le {{ $req->created_at->format('d/m/Y à H:i') }}
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-16 shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-lg font-black text-gray-900 mb-2">Aucune demande</h3>
                <p class="text-sm text-gray-500 font-medium">Les demandes d'upgrade des utilisateurs apparaîtront ici.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($requests->hasPages())
        <div class="mt-8">
            {{ $requests->appends(request()->query())->links() }}
        </div>
    @endif

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div id="flash-success" class="fixed bottom-6 right-6 max-w-md p-4 rounded-2xl bg-emerald-600 text-white text-sm font-bold shadow-2xl shadow-emerald-600/30 z-50 flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
        <script>setTimeout(() => document.getElementById('flash-success')?.remove(), 5000);</script>
    @endif
@endsection
