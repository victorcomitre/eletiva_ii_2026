<x-layouts.app title="Entrar — LocaFácil">
    <div class="min-h-[75vh] flex items-center justify-center px-5 py-12 relative">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-[var(--color-brand)]/5 rounded-full blur-[120px]"></div>

        <div class="w-full max-w-md relative z-10 animate-fade-up">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold">Bem-vindo de volta</h2>
                <p class="text-[var(--color-ink-faint)] text-sm mt-2">Acesse sua conta para fazer reservas</p>
            </div>

            <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-8">
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]"
                               placeholder="seu@email.com">
                        @error('email')
                            <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Senha</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition placeholder-[var(--color-ink-faint)]"
                               placeholder="••••••••">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="rounded bg-[var(--color-surface-overlay)] border-white/10 text-[var(--color-brand)] focus:ring-[var(--color-brand)]/25">
                        <label for="remember" class="ml-2 text-sm text-[var(--color-ink-muted)]">Lembrar de mim</label>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] font-bold text-sm hover:shadow-xl hover:shadow-[var(--color-brand)]/30 transition-all">
                        Entrar
                    </button>
                </form>
            </div>

            <p class="text-center text-sm text-[var(--color-ink-faint)] mt-6">
                Não tem conta? <a href="{{ route('register') }}" class="text-[var(--color-brand)] hover:underline font-semibold">Cadastre-se</a>
            </p>
        </div>
    </div>
</x-layouts.app>
