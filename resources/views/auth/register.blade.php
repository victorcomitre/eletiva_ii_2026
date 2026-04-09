<x-layouts.app title="Criar Conta — LocaFácil">
    <div class="min-h-[75vh] flex items-center justify-center px-5 py-12 relative">
        <div class="absolute top-0 right-1/3 w-[400px] h-[400px] bg-[var(--color-brand)]/5 rounded-full blur-[100px]"></div>

        <div class="w-full max-w-lg relative z-10 animate-fade-up">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold">Criar sua conta</h2>
                <p class="text-[var(--color-ink-faint)] text-sm mt-2">Cadastre-se para reservar veículos</p>
            </div>

            <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-8">
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Nome Completo</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                        @error('name') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                        @error('email') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Telefone</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="(11) 99999-9999"
                                   class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                        </div>
                        <div>
                            <label for="cpf" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">CPF</label>
                            <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" placeholder="000.000.000-00"
                                   class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                            @error('cpf') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Senha</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                        @error('password') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Confirmar Senha</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]">
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                        Cadastrar
                    </button>
                </form>
            </div>

            <p class="text-center text-sm text-[var(--color-ink-faint)] mt-6">
                Já tem conta? <a href="{{ route('login') }}" class="text-[var(--color-brand)] hover:underline font-semibold">Faça login</a>
            </p>
        </div>
    </div>
</x-layouts.app>
