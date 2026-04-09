<x-layouts.admin header="Detalhes da Reserva #{{ $reservation->id }}">
    <div class="max-w-3xl">
        <a href="{{ route('admin.reservations.index') }}" class="text-sm text-blue-600 hover:underline mb-6 inline-block">&larr; Voltar</a>

        <div class="grid md:grid-cols-2 gap-6">
            {{-- Reservation Info --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informações da Reserva</h3>

                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd><span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $reservation->status_color }}">{{ $reservation->status_label }}</span></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Retirada</dt>
                        <dd class="font-medium text-gray-700">{{ $reservation->pickup_date->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Devolução</dt>
                        <dd class="font-medium text-gray-700">{{ $reservation->return_date->format('d/m/Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Total de dias</dt>
                        <dd class="font-medium text-gray-700">{{ $reservation->total_days }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-3">
                        <dt class="text-gray-500 font-medium">Valor Total</dt>
                        <dd class="text-lg font-bold text-blue-600">{{ $reservation->formatted_total }}</dd>
                    </div>
                </dl>

                @if($reservation->notes)
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-400 mb-1">Observações:</p>
                        <p class="text-sm text-gray-600">{{ $reservation->notes }}</p>
                    </div>
                @endif

                {{-- Status Update --}}
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-sm font-medium text-gray-700 mb-2">Alterar Status</p>
                    <form method="POST" action="{{ route('admin.reservations.updateStatus', $reservation) }}" class="flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white outline-none">
                            @foreach(['pending' => 'Pendente', 'confirmed' => 'Confirmada', 'active' => 'Em andamento', 'completed' => 'Concluída', 'cancelled' => 'Cancelada'] as $val => $label)
                                <option value="{{ $val }}" {{ $reservation->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                            Salvar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Client & Vehicle Info --}}
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Cliente</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Nome</dt>
                            <dd class="font-medium text-gray-700">{{ $reservation->user->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">E-mail</dt>
                            <dd class="text-gray-700">{{ $reservation->user->email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Telefone</dt>
                            <dd class="text-gray-700">{{ $reservation->user->phone ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">CPF</dt>
                            <dd class="text-gray-700">{{ $reservation->user->cpf ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Veículo</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Veículo</dt>
                            <dd class="font-medium text-gray-700">{{ $reservation->vehicle->full_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Categoria</dt>
                            <dd class="text-gray-700">{{ $reservation->vehicle->category->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Placa</dt>
                            <dd class="text-gray-700 font-mono">{{ $reservation->vehicle->plate }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Diária</dt>
                            <dd class="text-gray-700">{{ $reservation->vehicle->formatted_price }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
