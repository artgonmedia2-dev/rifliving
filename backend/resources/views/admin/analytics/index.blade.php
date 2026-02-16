@extends('layouts.dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Business Intelligence</h1>
            <p class="text-slate-500 font-medium">Insights stratégiques et performance de la plateforme.</p>
        </div>

        <!-- Filtres -->
        <form action="{{ route('admin.analytics.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
            <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="text-sm border-none focus:ring-0 text-slate-600 font-bold">
            <span class="text-slate-300">→</span>
            <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="text-sm border-none focus:ring-0 text-slate-600 font-bold">
            <button type="submit" class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>

    <!-- Key Metrics Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-indigo-600 to-violet-700 p-6 rounded-3xl text-white shadow-xl shadow-indigo-100">
            <p class="text-indigo-100 text-xs font-bold uppercase tracking-wider mb-1">Vues de Biens</p>
            <h3 class="text-3xl font-black mb-2">{{ number_format($funnel['views']) }}</h3>
            <div class="flex items-center text-xs text-indigo-200">
                <span class="font-bold">Total visites uniques</span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Leads (Visites)</p>
            <h3 class="text-3xl font-black text-slate-800 mb-2">{{ number_format($funnel['leads']) }}</h3>
            <div class="text-xs text-slate-400 font-medium">Conversion: <span class="text-indigo-600 font-bold">{{ $funnel['conversion_rate'] }}%</span></div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Conversions</p>
            <h3 class="text-3xl font-black text-slate-800 mb-2">{{ number_format($funnel['conversions']) }}</h3>
            <div class="text-xs text-slate-400 font-medium">Fermeture: <span class="text-emerald-600 font-bold">{{ $funnel['lead_to_conversion'] }}%</span></div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Insights IA</p>
            <h3 class="text-3xl font-black text-slate-800 mb-2">{{ count($insights) }}</h3>
            <div class="text-xs text-slate-400 font-medium">Alertes en attente</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Funnel Intelligence -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-black text-slate-800">Entonnoir de Conversion</h2>
                    <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-full uppercase">30 derniers jours</span>
                </div>
                <div class="h-64">
                    <canvas id="funnelChart"></canvas>
                </div>
            </div>

            <!-- Property Performance -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 flex items-center justify-between">
                    <h2 class="text-xl font-black text-slate-800">Performance des Biens</h2>
                    <button class="text-xs font-bold text-indigo-600 hover:underline">Voir tout</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 text-slate-400 text-[10px] uppercase font-bold tracking-widest leading-loose">
                                <th class="px-8 py-4">Annonce</th>
                                <th class="px-8 py-4 text-center">Engagement</th>
                                <th class="px-8 py-4 text-right">Leads</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($propertyPerformance as $p)
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-8 py-5">
                                    <div class="font-bold text-slate-700 truncate max-w-xs">{{ $p['title'] }}</div>
                                    <div class="text-xs text-slate-400">{{ $p['views'] }} vues</div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex flex-col items-center">
                                        <div class="w-32 bg-slate-100 h-2 rounded-full overflow-hidden mb-1">
                                            <div class="bg-gradient-to-r from-indigo-500 to-violet-500 h-full" style="width: {{ $p['engagement_score'] * 5 }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-500">{{ $p['engagement_score'] }}% score</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-right font-black text-slate-800">{{ $p['leads'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Analytics -->
        <div class="space-y-8">
            <!-- Market Demand -->
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h2 class="text-lg font-black text-slate-800 mb-6">Demande du Marché</h2>
                <div class="space-y-6">
                    @foreach($marketDemand as $d)
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-slate-600">{{ $d->city }}</span>
                            <span class="text-xs font-black text-indigo-600">{{ number_format($d->count) }}</span>
                        </div>
                        <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-indigo-500 h-full" style="width: {{ ($d->count / $marketDemand->first()->count) * 100 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Actionable Insights -->
            <div class="bg-slate-900 p-8 rounded-3xl text-white shadow-xl">
                <h2 class="text-lg font-black mb-6">Decision Intelligence</h2>
                <div class="space-y-4">
                    @foreach($insights as $insight)
                    <div class="p-4 rounded-2xl {{ $insight['type'] === 'warning' ? 'bg-amber-500/10 border border-amber-500/20' : 'bg-indigo-500/10 border border-indigo-500/20' }}">
                        <div class="flex gap-3">
                            <div class="flex-shrink-0 mt-1">
                                @if($insight['type'] === 'warning')
                                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                @else
                                <svg class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V7h2v2z"/></svg>
                                @endif
                            </div>
                            <div>
                                <p class="text-[11px] font-black uppercase tracking-widest opacity-60 mb-1">{{ $insight['title'] }}</p>
                                <p class="text-xs leading-relaxed opacity-90">{{ $insight['message'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('funnelChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Vues', 'Favoris', 'Leads (Contacts)', 'Conversions'],
            datasets: [{
                data: [{{ $funnel['views'] }}, {{ $funnel['views'] * 0.15 }}, {{ $funnel['leads'] }}, {{ $funnel['conversions'] }}],
                backgroundColor: [
                    'rgba(99, 102, 241, 0.1)',
                    'rgba(139, 92, 246, 0.1)',
                    'rgba(167, 139, 250, 0.2)',
                    'rgba(16, 185, 129, 0.3)'
                ],
                borderColor: [
                    '#6366f1',
                    '#8b5cf6',
                    '#a78bfa',
                    '#10b981'
                ],
                borderWidth: 2,
                borderRadius: 15,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { display: false },
                    ticks: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { weight: 'bold', size: 10 }, color: '#94a3b8' }
                }
            }
        }
    });
</script>
@endpush
@endsection
