<x-layouts.admin header="Reservas">
    {{-- Filters --}}
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('admin.reservations.index') }}"
           class="px-3 py-1.5 rounded-full text-xs font-medium {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border border-gray-300' }}">
            Todas
        </a>
        @foreach(['pending' => 'Pendentes', 'confirmed' => 'Confirmadas', 'active' => 'Ativas', 'completed' => 'Concluídas', 'cancelled' => 'Canceladas'] as $key => $label)
            <a href="{{ route('admin.reservations.index', ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-full text-xs font-medium {{ request('status') === $key ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border border-gray-300' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($reservations->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3 text-left">#</th>
                            <th class="px-5 py-3 text-left">Cliente</th>
                            <th class="px-5 py-3 text-left">Veículo</th>
                            <th class="px-5 py-3 text-left">Período</th>
                            <th class="px-5 py-3 text-left">Valor</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($reservations as $reservation)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 text-gray-400 text-xs">#{{ $reservation->id }}</td>
                                <td class="px-5 py-3">
                                    <p class="font-medium text-gray-700">{{ $reservation->user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $reservation->user->email }}</p>
                                </td>
                                <td class="px-5 py-3 text-gray-600">{{ $reservation->vehicle->full_name }}</td>
                                <td class="px-5 py-3 text-gray-500 text-xs">
                                    {{ $reservation->pickup_date->format('d/m/Y') }}<br>
                                    {{ $reservation->return_date->format('d/m/Y') }}
                                    <span class="text-gray-400">({{ $reservation->total_days }}d)</span>
                                </td>
                                <td class="px-5 py-3 font-medium text-gray-700">{{ $reservation->formatted_total }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $reservation->status_color }}">
                                        {{ $reservation->status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-blue-600 hover:underline text-xs">Detalhes</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-3 border-t border-gray-100">
                {{ $reservations->withQueryString()->links() }}
            </div>
        @else
            <div class="p-8 text-center text-gray-400 text-sm">Nenhuma reserva encontrada.</div>
        @endif
    </div>
</x-layouts.admin>
