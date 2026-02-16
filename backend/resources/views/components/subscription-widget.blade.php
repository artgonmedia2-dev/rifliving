{{-- Subscription Widget --}}
{{-- Pass: $subscriptionWidget = ['planLabel' => '...', 'used' => N, 'limit' => N, 'label' => '...', 'isPaid' => bool, 'targetPlan' => '...'] --}}
@php
    $user = auth()->user();
    $sub = $user->activeSubscription();
    $isPaid = $sub && $sub->isPremium();
    $planLabel = $user->currentPlanLabel();
    
    if ($user->role === 'proprietaire') {
        $used = \App\Models\Listing::where('user_id', $user->id)->count();
        $limit = $isPaid ? -1 : 1;
        $usageLabel = 'Annonces';
        $targetPlan = 'Premium';
        $accentColor = 'indigo';
    } elseif ($user->role === 'semsar') {
        $used = 0; // simplified
        $limit = $isPaid ? -1 : 3;
        $usageLabel = 'Leads';
        $targetPlan = 'Pro';
        $accentColor = 'purple';
    } else {
        $used = 0; $limit = 0; $usageLabel = ''; $targetPlan = ''; $accentColor = 'indigo';
    }
    
    $percent = ($limit > 0) ? min(100, ($used / $limit) * 100) : 0;
    $isMaxed = $limit > 0 && $used >= $limit;
@endphp

@if($user->role === 'proprietaire' || $user->role === 'semsar')
<div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-100 hover:shadow-lg transition-all">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $isPaid ? 'bg-' . $accentColor . '-100 text-' . $accentColor . '-600' : 'bg-slate-100 text-slate-500' }}">
                @if($isPaid)
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                @endif
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[.15em]">Mon Plan</p>
                <p class="text-sm font-black text-slate-900">{{ $planLabel }}</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest {{ $isPaid ? 'bg-' . $accentColor . '-100 text-' . $accentColor . '-700' : 'bg-slate-100 text-slate-500' }}">
            {{ $planLabel }}
        </span>
    </div>

    {{-- Usage --}}
    <div class="bg-slate-50 rounded-xl p-4 mb-4">
        <div class="flex justify-between text-[10px] font-black uppercase tracking-widest mb-2">
            <span class="text-slate-500">{{ $usageLabel }}</span>
            <span class="text-slate-400">{{ $used }} / {{ $limit === -1 ? '∞' : $limit }}</span>
        </div>
        @if($limit > 0)
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="h-2 rounded-full transition-all {{ $isMaxed ? 'bg-red-500' : ($percent >= 75 ? 'bg-amber-500' : 'bg-' . $accentColor . '-500') }}" style="width: {{ $percent }}%"></div>
            </div>
        @else
            <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="h-2 rounded-full bg-{{ $accentColor }}-500 w-1/4"></div>
            </div>
        @endif
    </div>

    {{-- CTA --}}
    @if(!$isPaid)
        <a href="{{ route('subscription.upgrade') }}" class="block w-full text-center py-3 rounded-xl bg-{{ $accentColor }}-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-{{ $accentColor }}-700 active:scale-[.97] transition-all shadow-lg shadow-{{ $accentColor }}-200/50">
            🚀 Passer au {{ $targetPlan }}
        </a>
    @else
        <a href="{{ route('subscription.my-plan') }}" class="block w-full text-center py-3 rounded-xl bg-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all">
            Gérer mon abonnement
        </a>
    @endif
</div>
@endif
