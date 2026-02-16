@extends('admin.layout')

@section('title', 'Gestion des Abonnements')

@section('content')
    <div class="mb-8 items-end justify-between md:flex gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-900 leading-tight">Centre de Facturation</h1>
            <p class="text-gray-600 font-medium">Gestion des plans Premium et abonnements Pro Semsar</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <button onclick="document.getElementById('create-subscription-modal').classList.remove('hidden')" 
                class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Nouvel Abonnement
            </button>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-4 border border-blue-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Abonnements Actifs</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['active'] ?? 0 }}</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 mb-4 border border-purple-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">C.A Mensuel (Est.)</p>
            <h3 class="text-2xl font-black text-gray-900">4,500 DH</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 mb-4 border border-emerald-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Semsars Pro</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['semsars_pro'] ?? 0 }}</h3>
        </div>
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-4 border border-blue-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Proprios Premium</p>
            <h3 class="text-2xl font-black text-gray-900">{{ $stats['proprietaires_premium'] ?? 0 }}</h3>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-3xl p-4 shadow-sm border border-gray-100 mb-6">
        <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="relative md:col-span-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, email..." class="block w-full px-4 py-3 border-transparent bg-gray-50 rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-blue-500 transition-all">
            </div>
            <select name="role" class="block w-full px-3 py-3 border-transparent bg-gray-50 rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">Tous rôles</option>
                <option value="proprietaire" {{ request('role') === 'proprietaire' ? 'selected' : '' }}>Propriétaires</option>
                <option value="semsar" {{ request('role') === 'semsar' ? 'selected' : '' }}>Semsars</option>
            </select>
            <select name="plan_type" class="block w-full px-3 py-3 border-transparent bg-gray-50 rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">Tous plans</option>
                <option value="gratuit" {{ request('plan_type') === 'gratuit' ? 'selected' : '' }}>Gratuit</option>
                <option value="premium" {{ request('plan_type') === 'premium' ? 'selected' : '' }}>Premium</option>
                <option value="pro" {{ request('plan_type') === 'pro' ? 'selected' : '' }}>Pro</option>
            </select>
            <select name="status" class="block w-full px-3 py-3 border-transparent bg-gray-50 rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                <option value="">Tous statuts</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expiré</option>
            </select>
            <button type="submit" class="w-full py-3 bg-gray-900 text-white rounded-2xl font-bold text-sm hover:bg-black transition-all">
                Rechercher
            </button>
        </form>
    </div>

    {{-- Subscriptions Table --}}
    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-50">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Abonné</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Plan & Prix</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Validité</th>
                        <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Statut</th>
                        <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @forelse($subscriptions as $subscription)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-black text-gray-900">{{ $subscription->user->name }}</span>
                                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">{{ $subscription->user_role }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black uppercase tracking-wider
                                        {{ $subscription->plan_type === 'premium' ? 'text-blue-600' : ($subscription->plan_type === 'pro' ? 'text-purple-600' : 'text-gray-400') }}">
                                        Plan {{ $subscription->plan_type }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-500">{{ number_format($subscription->price, 0) }} DH</span>
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <div class="text-[10px] font-bold text-gray-500 uppercase">
                                    Début: {{ $subscription->starts_at?->format('d/m/Y') ?? '-' }}<br>
                                    Fin: {{ $subscription->ends_at?->format('d/m/Y') ?? 'Permanent' }}
                                </div>
                            </td>
                            <td class="px-6 py-6 whitespace-nowrap">
                                <span class="px-3 py-1 text-[10px] font-black rounded-lg uppercase tracking-wider
                                    {{ $subscription->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $subscription->status }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button onclick="editSubscription({{ $subscription->id }})" class="p-2 bg-gray-50 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.subscriptions.destroy', $subscription->id) }}" method="POST" onsubmit="return confirm('Supprimer cet abonnement ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-400 hover:text-red-600 rounded-xl transition-all">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center text-gray-400 font-bold">Aucun abonnement enregistré</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Creation - Aura Styled --}}
    <div id="create-subscription-modal" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm overflow-y-auto h-full w-full z-50 p-4">
        <div class="relative top-10 mx-auto p-8 border-none w-full max-w-2xl shadow-[0_32px_64px_-16px_rgba(0,0,0,0.3)] rounded-[2.5rem] bg-white">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-black text-gray-900">Nouvel Abonnement</h3>
                    <p class="text-gray-500 font-medium text-sm">Affecter un plan à un utilisateur</p>
                </div>
                <button onclick="document.getElementById('create-subscription-modal').classList.add('hidden')" class="p-2 bg-gray-100 text-gray-400 hover:text-gray-600 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form action="{{ route('admin.subscriptions.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Bénéficiaire</label>
                        <select name="user_id" required class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="">Sélectionner un utilisateur</option>
                            @foreach(\App\Models\User::whereIn('role', ['proprietaire', 'semsar'])->get() as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }}) • {{ ucfirst($user->role) }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Rôle Cible</label>
                        <select name="user_role" required class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="proprietaire">Propriétaire</option>
                            <option value="semsar">Semsar</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Plan</label>
                        <select name="plan_type" required class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="premium">Premium (Propriétaires)</option>
                            <option value="pro">Pro (Semsars)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Date Début</label>
                        <input type="date" name="starts_at" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Date Fin (Optionnel)</label>
                        <input type="date" name="ends_at" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Prix (DH)</label>
                        <input type="number" name="price" placeholder="0.00" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Méthode</label>
                        <select name="payment_method" class="w-full px-5 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-700 focus:ring-2 focus:ring-blue-500 transition-all">
                            <option value="cash">Espèces</option>
                            <option value="bank_transfer">Virement</option>
                            <option value="check">Chèque</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex justify-end gap-4 pt-6">
                    <button type="button" onclick="document.getElementById('create-subscription-modal').classList.add('hidden')" class="px-6 py-4 bg-gray-100 text-gray-600 rounded-2xl font-black text-sm hover:bg-gray-200 transition-all">
                        Annuler
                    </button>
                    <button type="submit" class="px-8 py-4 bg-blue-600 text-white rounded-2xl font-black text-sm hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/30">
                        Créer l'abonnement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editSubscription(id) {
            alert('L\'édition sera disponible dans la prochaine version du module Aura Billing.');
        }
    </script>
@endsection
