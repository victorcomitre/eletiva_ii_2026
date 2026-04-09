<x-layouts.app :title="$vehicle->full_name . ' — LocaFácil'">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-8">
        <a href="{{ route('vehicles.index') }}" class="inline-flex items-center gap-1.5 text-sm text-[var(--color-ink-faint)] hover:text-[var(--color-brand)] transition mb-8 group">
            <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Voltar à frota
        </a>

        <div class="grid lg:grid-cols-5 gap-8 animate-fade-up">
            {{-- Image — 3 cols --}}
            <div class="lg:col-span-3">
                <div class="aspect-[16/10] bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 overflow-hidden relative">
                    @if($vehicle->image)
                        <img src="{{ asset('storage/' . $vehicle->image) }}" alt="{{ $vehicle->full_name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-28 h-28 text-[var(--color-ink-faint)]/20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="feature-pill px-3 py-1.5 rounded-xl text-xs font-semibold uppercase tracking-wider backdrop-blur-sm">
                            {{ $vehicle->category->name ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Info — 2 cols --}}
            <div class="lg:col-span-2 flex flex-col">
                <div class="animate-fade-up" style="animation-delay: 100ms;">
                    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">
                        {{ $vehicle->full_name }}
                    </h1>
                    <p class="text-[var(--color-ink-faint)] mt-2">{{ $vehicle->year }} · {{ $vehicle->color }} · Placa {{ $vehicle->plate }}</p>
                </div>

                {{-- Features Grid --}}
                <div class="grid grid-cols-2 gap-3 mt-8 animate-fade-up" style="animation-delay: 200ms;">
                    <div class="bg-[var(--color-surface-raised)] rounded-xl border border-white/5 p-4">
                        <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Transmissão</p>
                        <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $vehicle->transmission === 'automatic' ? 'Automático' : 'Manual' }}</p>
                    </div>
                    <div class="bg-[var(--color-surface-raised)] rounded-xl border border-white/5 p-4">
                        <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Combustível</p>
                        <p class="text-sm font-semibold text-[var(--color-ink)]">
                            {{ ['gasoline' => 'Gasolina', 'ethanol' => 'Etanol', 'flex' => 'Flex', 'diesel' => 'Diesel', 'electric' => 'Elétrico'][$vehicle->fuel_type] ?? $vehicle->fuel_type }}
                        </p>
                    </div>
                    <div class="bg-[var(--color-surface-raised)] rounded-xl border border-white/5 p-4">
                        <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Portas / Lugares</p>
                        <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $vehicle->doors }}P · {{ $vehicle->seats }} lugares</p>
                    </div>
                    <div class="bg-[var(--color-surface-raised)] rounded-xl border border-white/5 p-4">
                        <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Ar-condicionado</p>
                        <p class="text-sm font-semibold {{ $vehicle->air_conditioning ? 'text-emerald-400' : 'text-red-400' }}">
                            {{ $vehicle->air_conditioning ? 'Sim' : 'Não' }}
                        </p>
                    </div>
                </div>

                {{-- Price + CTA --}}
                <div class="mt-auto pt-8 animate-fade-up" style="animation-delay: 300ms;">
                    <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-6 animate-glow">
                        <div class="flex items-end justify-between mb-5">
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] mb-1">Diária a partir de</p>
                                <p class="text-4xl font-bold text-gradient">{{ $vehicle->formatted_price }}</p>
                            </div>
                        </div>

                        @auth
                            @if(auth()->user()->isClient())
                                <a href="{{ route('client.reservations.create', $vehicle) }}"
                                   class="block w-full text-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                                    Reservar agora
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="block w-full text-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                                Faça login para reservar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- Reviews --}}
        @if($vehicle->reviews->count())
            <div class="mt-14 animate-fade-up" style="animation-delay: 400ms;">
                <h2 class="text-xl font-bold mb-6">
                    Avaliações <span class="text-[var(--color-ink-faint)] font-normal text-base">({{ $vehicle->reviews->count() }})</span>
                </h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach($vehicle->reviews as $review)
                        <div class="bg-[var(--color-surface-raised)] rounded-xl border border-white/5 p-5">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-[var(--color-surface-overlay)] border border-white/5 flex items-center justify-center text-xs font-bold text-[var(--color-brand)]">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-sm">{{ $review->user->name }}</span>
                                </div>
                                <div class="flex items-center gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-[var(--color-brand)]' : 'text-[var(--color-ink-faint)]/30' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            @if($review->comment)
                                <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
