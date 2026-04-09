<x-layouts.app :title="'Reservar ' . $vehicle->full_name . ' — LocaFácil'">
    <div class="max-w-3xl mx-auto px-5 sm:px-8 py-10">
        <a href="{{ route('vehicles.show', $vehicle) }}" class="inline-flex items-center gap-1.5 text-sm text-[var(--color-ink-faint)] hover:text-[var(--color-brand)] transition mb-8 group">
            <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Voltar ao veículo
        </a>

        <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 overflow-hidden animate-fade-up">
            {{-- Vehicle summary --}}
            <div class="flex items-center gap-4 p-6 border-b border-white/5 bg-[var(--color-surface-overlay)]">
                <div class="w-24 h-18 rounded-xl bg-[var(--color-surface)] overflow-hidden flex-shrink-0 border border-white/5">
                    @if($vehicle->image)
                        <img src="{{ asset('storage/' . $vehicle->image) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-9 h-9 text-[var(--color-ink-faint)]/30" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                        </div>
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-bold">{{ $vehicle->full_name }}</h2>
                    <p class="text-sm text-[var(--color-ink-faint)]">{{ $vehicle->category->name ?? '-' }} · {{ $vehicle->year }}</p>
                </div>
                <div class="ml-auto text-right">
                    <p class="text-2xl font-bold text-gradient">{{ $vehicle->formatted_price }}</p>
                    <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)]">por dia</p>
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('client.reservations.store') }}" class="p-6 space-y-6">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                <h3 class="text-lg font-bold">Selecione o período</h3>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="pickup_date" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Retirada</label>
                        <input type="date" name="pickup_date" id="pickup_date" value="{{ old('pickup_date') }}"
                               min="{{ date('Y-m-d') }}" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition">
                        @error('pickup_date')
                            <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="return_date" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Devolução</label>
                        <input type="date" name="return_date" id="return_date" value="{{ old('return_date') }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition">
                        @error('return_date')
                            <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Observações (opcional)</label>
                    <textarea name="notes" id="notes" rows="3" placeholder="Ex: preciso de cadeirinha infantil..."
                              class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition resize-none placeholder-[var(--color-ink-faint)]">{{ old('notes') }}</textarea>
                </div>

                {{-- Price Preview --}}
                <div class="bg-[var(--color-brand)]/5 rounded-2xl p-6 border border-[var(--color-brand)]/10">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--color-brand)] mb-4">Resumo da Reserva</h4>
                    <div class="flex justify-between text-sm text-[var(--color-ink-muted)] mb-2">
                        <span>Diária</span>
                        <span class="font-medium text-[var(--color-ink)]">{{ $vehicle->formatted_price }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-[var(--color-ink-muted)] mb-2">
                        <span>Dias</span>
                        <span class="font-medium text-[var(--color-ink)]" id="totalDays">—</span>
                    </div>
                    <div class="sep my-3"></div>
                    <div class="flex justify-between items-end">
                        <span class="text-sm font-semibold text-[var(--color-ink)]">Total estimado</span>
                        <span class="text-2xl font-bold text-gradient" id="totalPrice">—</span>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                    Confirmar Reserva
                </button>
            </form>
        </div>
    </div>

    <script>
        const dailyPrice = {{ $vehicle->daily_price }};
        const pickupInput = document.getElementById('pickup_date');
        const returnInput = document.getElementById('return_date');
        const totalDaysEl = document.getElementById('totalDays');
        const totalPriceEl = document.getElementById('totalPrice');

        function calculate() {
            if (pickupInput.value && returnInput.value) {
                const pickup = new Date(pickupInput.value);
                const returnD = new Date(returnInput.value);
                const diffMs = returnD - pickup;
                const days = Math.max(1, Math.ceil(diffMs / (1000 * 60 * 60 * 24)));

                if (days > 0) {
                    totalDaysEl.textContent = days + (days === 1 ? ' dia' : ' dias');
                    const total = (days * dailyPrice).toFixed(2).replace('.', ',');
                    totalPriceEl.textContent = 'R$ ' + total;
                } else {
                    totalDaysEl.textContent = '—';
                    totalPriceEl.textContent = '—';
                }
            }
        }

        pickupInput.addEventListener('change', function() {
            const next = new Date(this.value);
            next.setDate(next.getDate() + 1);
            returnInput.min = next.toISOString().split('T')[0];
            calculate();
        });
        returnInput.addEventListener('change', calculate);
    </script>
</x-layouts.app>
