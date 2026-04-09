<x-layouts.admin header="Categorias">
    <div class="flex justify-between items-center mb-6">
        <p class="text-[var(--color-ink-faint)] text-sm">{{ $categories->count() }} categorias cadastradas</p>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] text-sm font-semibold hover:shadow-lg hover:shadow-[var(--color-brand)]/25 transition-all">
            + Nova Categoria
        </a>
    </div>

    <div class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 overflow-hidden">
        @if($categories->count())
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Nome</th>
                        <th class="px-5 py-3 text-left text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Descrição</th>
                        <th class="px-5 py-3 text-center text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Veículos</th>
                        <th class="px-5 py-3 text-right text-[10px] uppercase tracking-wider text-[var(--color-ink-faint)] font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($categories as $category)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-5 py-3.5 font-semibold">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 text-[var(--color-ink-muted)] text-xs max-w-xs truncate">{{ $category->description ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="feature-pill px-2 py-0.5 rounded-md text-[11px] font-semibold">{{ $category->vehicles_count }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-[var(--color-brand)] hover:underline text-xs font-semibold">Editar</a>
                                @if($category->vehicles_count === 0)
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Excluir esta categoria?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-400/70 hover:text-red-400 text-xs font-semibold">Excluir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="p-10 text-center text-[var(--color-ink-faint)] text-sm">Nenhuma categoria cadastrada.</div>
        @endif
    </div>
</x-layouts.admin>
