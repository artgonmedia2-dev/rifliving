@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Lead Intelligence CRM</h1>
            <p class="text-slate-500 font-medium">Gérez vos prospects qualifiés par l'IA et accélérez vos ventes.</p>
        </div>
        
        <div class="flex gap-3">
            <div class="px-4 py-2 bg-red-50 text-red-600 rounded-2xl border border-red-100 flex items-center gap-2">
                <span class="w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
                <span class="text-xs font-black uppercase tracking-wider">{{ $stats['hot'] }} Hot Leads</span>
            </div>
            <div class="px-4 py-2 bg-amber-50 text-amber-600 rounded-2xl border border-amber-100 font-black text-xs uppercase tracking-wider">
                {{ $stats['warm'] }} Warm
            </div>
        </div>
    </div>

    <!-- Pipeline View -->
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                <h2 class="text-xl font-black text-slate-800">Pipeline de Conversion</h2>
                <div class="flex gap-2">
                    <button class="p-2 hover:bg-white rounded-xl transition-colors"><svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0l-3.75-3.75M17.25 21L21 17.25"/></svg></button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase font-bold tracking-widest leading-loose border-b border-slate-50">
                            <th class="px-8 py-4">Prospect</th>
                            <th class="px-8 py-4">Score IA</th>
                            <th class="px-8 py-4">Signaux d'Intention</th>
                            <th class="px-8 py-4">Classification</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($leads as $lead)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-black text-slate-400 text-xs">
                                        {{ strtoupper(substr($lead->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $lead->user->name }}</div>
                                        <div class="text-xs text-slate-400">Dernière activité: {{ $lead->updated_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="text-lg font-black text-slate-800">{{ $lead->score }}</div>
                                    <div class="flex-1 w-24 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div class="h-full {{ $lead->score >= 70 ? 'bg-red-500' : ($lead->score >= 30 ? 'bg-amber-500' : 'bg-slate-400') }}" style="width: {{ $lead->score }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($lead->intent_signals as $type => $data)
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[9px] font-bold rounded-lg uppercase">
                                            {{ str_replace('_', ' ', $type) }} ({{ $data['count'] }})
                                        </span>
                                        @if($loop->iteration >= 3) @break @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                    {{ $lead->classification === 'hot' ? 'bg-red-100 text-red-600' : 
                                       ($lead->classification === 'warm' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500') }}">
                                    {{ $lead->classification }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('chat.show', $lead->user_id) }}" class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    </a>
                                    <button class="p-2 bg-slate-50 text-slate-400 rounded-xl hover:bg-slate-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-8 bg-slate-50/30 border-t border-slate-50">
                {{ $leads->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
