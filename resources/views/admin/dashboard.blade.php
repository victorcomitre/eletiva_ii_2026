<x-layouts.admin header="Dashboard">
    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8 stagger">
        <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-5 animate-fade-up">
            <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Veículos na Frota</p>
            <p class="text-3xl font-bold">{{ $stats['total_vehicles'] }}</p>
            <p class="text-xs text-emerald-400 mt-1">{{ $stats['available_vehicles'] }} disponíveis</p>
        </div>
        <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-5 animate-fade-up">
            <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Total de Reservas</p>
            <p class="text-3xl font-bold">{{ $stats['total_reservations'] }}</p>
            <p class="text-xs text-yellow-400 mt-1">{{ $stats['pending_reservations'] }} pendentes</p>
        </div>
        <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-5 animate-fade-up">
            <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Reservas Ativas</p>
            <p class="text-3xl font-bold">{{ $stats['active_reservations'] }}</p>
            <p class="text-xs text-[var(--color-ink-faint)] mt-1">{{ $stats['total_clients'] }} clientes</p>
        </div>
        <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-5 animate-fade-up animate-glow">
            <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Receita Total</p>
            <p class="text-3xl font-bold text-gradient">R$ {{ number_format($stats['revenue'], 2, ',', '.') }}</p>
            <p class="text-xs text-[var(--color-ink-faint)] mt-1">{{ $stats['total_categories'] }} categorias</p>
        </div>
    </div>

    {{-- Recent Reservations --}}
    <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 animate-fade-up" style="animation-delay: 300ms;">
        <div class="p-5 border-b border-white/5 flex items-center justify-between">
            <h2 class="text-base font-bold">Reservas Recentes</h2>
            <a href="{{ route('admin.reservations.index') }}" class="text-xs text-[var(--color-brand)] hover:underline font-semibold">Ver todas</a>
        </div>

        @if($recent_reservations->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/5">
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Cliente</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Veículo</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Período</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Valor</th>
                            <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @php
                            $statusColors = [
                                'pending'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                'confirmed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                'active'    => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                'completed' => 'bg-white/5 text-[var(--color-ink-faint)] border-white/10',
                                'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                            ];
                        @endphp
                        @foreach($recent_reservations as $reservation)
                            <tr class="hover:bg-white/[0.02] transition">
                                <td class="px-5 py-3.5 font-medium">{{ $reservation->user->name }}</td>
                                <td class="px-5 py-3.5 text-[var(--color-ink-muted)]">{{ $reservation->vehicle->full_name }}</td>
                                <td class="px-5 py-3.5 text-[var(--color-ink-faint)] text-xs">{{ $reservation->pickup_date->format('d/m') }} — {{ $reservation->return_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 font-semibold">{{ $reservation->formatted_total }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold border {{ $statusColors[$reservation->status] ?? '' }}">{{ $reservation->status_label }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-10 text-center text-[var(--color-ink-faint)] text-sm">Nenhuma reserva ainda.</div>
        @endif
    </div>
</x-layouts.admin>
