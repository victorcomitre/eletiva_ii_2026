<x-layouts.admin :header="$category->exists ? 'Editar Categoria' : 'Nova Categoria'">
    <div class="max-w-xl">
        <form method="POST"
              action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              class="bg-[var(--color-surface-raised)] rounded-2xl border border-white/5 p-6 space-y-5">
            @csrf
            @if($category->exists) @method('PUT') @endif

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Nome</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition">
                @error('name') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-faint)] mb-2">Descrição</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-3 bg-[var(--color-surface-overlay)] border border-white/5 rounded-xl text-sm text-[var(--color-ink)] outline-none focus:border-[var(--color-brand)]/50 focus:ring-1 focus:ring-[var(--color-brand)]/25 transition resize-none">{{ old('description', $category->description) }}</textarea>
                @error('description') <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[var(--color-brand)] to-[var(--color-brand-dark)] text-[var(--color-surface)] text-sm font-semibold hover:shadow-lg hover:shadow-[var(--color-brand)]/25 transition-all">
                    {{ $category->exists ? 'Salvar' : 'Criar Categoria' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-[var(--color-ink-muted)] border border-white/10 hover:bg-white/5 transition">Cancelar</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
