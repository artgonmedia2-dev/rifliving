@props([
    'headers' => [],
    'items' => [],
])

<div class="overflow-x-auto custom-scrollbar -mx-4 sm:mx-0">
    <div class="inline-block min-w-full align-middle">
        <div class="overflow-hidden border border-[var(--aurora-border)] sm:rounded-2xl">
            <table class="min-w-full divide-y divide-[var(--aurora-divider)]">
                <thead class="bg-slate-50">
                    <tr>
                        @foreach($headers as $header)
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-[0.15em]">
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--aurora-divider)] bg-white">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            {{ $row($item) }}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headers) }}" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Aucun enregistrement trouvé</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
