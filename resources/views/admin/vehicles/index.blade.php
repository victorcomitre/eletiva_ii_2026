<x-layouts.admin header="Veículos">
    <div class="flex justify-between items-center mb-6">
        <p class="text-[var(--color-ink-faint)] text-sm">{{ $vehicles->total() }} veículos cadastrados</p>
        <a href="{{ route('admin.vehicles.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] text-sm font-semibold hover:shadow-lg hover:shadow-[var(--color-brand)]/25 transition-all">
            + Novo Veículo
        </a>
    </div>

    <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 overflow-hidden">
        @if($vehicles->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Veículo</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Categoria</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Placa</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Diária</th>
                            <th class="px-5 py-3 text-center text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Status</th>
                            <th class="px-5 py-3 text-right text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($vehicles as $vehicle)
                            <tr class="hover:bg-white/[0.02] transition">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-10 rounded-lg bg-[var(--color-surface-overlay)] overflow-hidden flex-shrink-0 border border-white/5">
                                            @if($vehicle->image)
                                                <img src="{{ asset('storage/' . $vehicle->image) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center"><svg class="w-5 h-5 text-[var(--color-ink-faint)]/30" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg></div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold">{{ $vehicle->full_name }}</p>
                                            <p class="text-[11px] text-[var(--color-ink-faint)]">{{ $vehicle->year }} · {{ $vehicle->color }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-[var(--color-ink-muted)]">{{ $vehicle->category->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-[var(--color-ink-faint)] font-mono text-xs">{{ $vehicle->plate }}</td>
                                <td class="px-5 py-3 font-semibold text-gradient">{{ $vehicle->formatted_price }}</td>
                                <td class="px-5 py-3 text-center">
                                    @if($vehicle->is_available)
                                        <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded-lg text-[11px] font-semibold">Ativo</span>
                                    @else
                                        <span class="bg-red-500/10 text-red-400 border border-red-500/20 px-2 py-0.5 rounded-lg text-[11px] font-semibold">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right space-x-3">
                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-[var(--color-brand)] hover:underline text-xs font-semibold">Editar</a>
                                    <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" class="inline" onsubmit="return confirm('Excluir este veículo?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400/70 hover:text-red-400 text-xs font-semibold">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-3 border-t border-white/5">{{ $vehicles->links() }}</div>
        @else
            <div class="p-10 text-center text-[var(--color-ink-faint)] text-sm">Nenhum veículo cadastrado.</div>
        @endif
    </div>
</x-layouts.admin>
