<x-layouts.app title="Minhas Reservas — LocaFácil">
    <div class="max-w-5xl mx-auto px-5 sm:px-8 py-10">
        <h1 class="text-3xl font-bold mb-8 animate-fade-up">Minhas Reservas</h1>

        @if($reservations->count())
            <div class="space-y-4 stagger">
                @foreach($reservations as $reservation)
                    <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-5 animate-fade-up card-lift">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-20 h-16 rounded-xl bg-[var(--color-surface-overlay)] overflow-hidden flex-shrink-0 border border-white/5">
                                    @if($reservation->vehicle->image)
                                        <img src="{{ asset('storage/' . $reservation->vehicle->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-7 h-7 text-[var(--color-ink-faint)]/30" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="font-bold text-[var(--color-ink)]">{{ $reservation->vehicle->full_name }}</h3>
                                    <p class="text-sm text-[var(--color-ink-faint)] mt-0.5">
                                        {{ $reservation->pickup_date->format('d/m/Y') }}
                                        <svg class="w-3 h-3 inline-block mx-1 text-[var(--color-brand)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        {{ $reservation->return_date->format('d/m/Y') }}
                                        · {{ $reservation->total_days }} {{ $reservation->total_days == 1 ? 'dia' : 'dias' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-5">
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gradient">{{ $reservation->formatted_total }}</p>
                                    @php
                                        $statusColors = [
                                            'pending'   => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                            'confirmed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                            'active'    => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                            'completed' => 'bg-[var(--color-ink-faint)]/10 text-[var(--color-ink-faint)] border-white/5',
                                            'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                        ];
                                    @endphp
                                    <span class="inline-block px-2.5 py-0.5 rounded-lg text-[11px] font-semibold border mt-1 {{ $statusColors[$reservation->status] ?? '' }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </div>

                                @if($reservation->canBeCancelledByClient())
                                    <form method="POST" action="{{ route('client.reservations.cancel', $reservation) }}"
                                          onsubmit="return confirm('Tem certeza que deseja cancelar esta reserva?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-red-400/70 hover:text-red-400 text-xs font-semibold transition px-3 py-1.5 rounded-lg hover:bg-red-500/10">
                                            Cancelar
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $reservations->links() }}
            </div>
        @else
            <div class="text-center py-24 animate-fade-in">
                <div class="w-20 h-20 rounded-full bg-[var(--color-surface-raised)] border border-white/5 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-[var(--color-ink-faint)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[var(--color-ink)]">Nenhuma reserva ainda</h3>
                <p class="text-[var(--color-ink-faint)] text-sm mt-2 mb-6">Explore nossa frota e faça sua primeira reserva!</p>
                <a href="{{ route('vehicles.index') }}" class="inline-block px-6 py-3 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                    Explorar Frota
                </a>
            </div>
        @endif
    </div>
</x-layouts.app>
