<x-layouts.admin :header="$vehicle->exists ? 'Editar Veículo' : 'Novo Veículo'">
    <div class="max-w-2xl">
        <form method="POST"
              action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}"
              enctype="multipart/form-data"
              class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            @csrf
            @if($vehicle->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                    <input type="text" name="brand" id="brand" value="{{ old('brand', $vehicle->brand) }}" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Modelo</label>
                    <input type="text" name="model" id="model" value="{{ old('model', $vehicle->model) }}" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('model') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Ano</label>
                    <input type="number" name="year" id="year" value="{{ old('year', $vehicle->year ?? date('Y')) }}" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="plate" class="block text-sm font-medium text-gray-700 mb-1">Placa</label>
                    <input type="text" name="plate" id="plate" value="{{ old('plate', $vehicle->plate) }}" required placeholder="ABC-1234"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('plate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Cor</label>
                    <input type="text" name="color" id="color" value="{{ old('color', $vehicle->color) }}" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('color') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm bg-white">
                        <option value="">Selecione...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $vehicle->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="daily_price" class="block text-sm font-medium text-gray-700 mb-1">Diária (R$)</label>
                    <input type="number" name="daily_price" id="daily_price" step="0.01" min="1"
                           value="{{ old('daily_price', $vehicle->daily_price) }}" required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                    @error('daily_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="doors" class="block text-sm font-medium text-gray-700 mb-1">Portas</label>
                    <select name="doors" id="doors" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm bg-white">
                        @foreach([2, 4] as $d)
                            <option value="{{ $d }}" {{ old('doors', $vehicle->doors ?? 4) == $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="seats" class="block text-sm font-medium text-gray-700 mb-1">Lugares</label>
                    <select name="seats" id="seats" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm bg-white">
                        @foreach([2, 4, 5, 7, 9] as $s)
                            <option value="{{ $s }}" {{ old('seats', $vehicle->seats ?? 5) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="transmission" class="block text-sm font-medium text-gray-700 mb-1">Câmbio</label>
                    <select name="transmission" id="transmission" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm bg-white">
                        <option value="manual" {{ old('transmission', $vehicle->transmission) === 'manual' ? 'selected' : '' }}>Manual</option>
                        <option value="automatic" {{ old('transmission', $vehicle->transmission) === 'automatic' ? 'selected' : '' }}>Automático</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="fuel_type" class="block text-sm font-medium text-gray-700 mb-1">Combustível</label>
                    <select name="fuel_type" id="fuel_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm bg-white">
                        @foreach(['gasoline' => 'Gasolina', 'ethanol' => 'Etanol', 'flex' => 'Flex', 'diesel' => 'Diesel', 'electric' => 'Elétrico'] as $val => $label)
                            <option value="{{ $val }}" {{ old('fuel_type', $vehicle->fuel_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-6 pb-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="air_conditioning" value="0">
                        <input type="checkbox" name="air_conditioning" value="1"
                               {{ old('air_conditioning', $vehicle->air_conditioning ?? true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Ar-condicionado</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="hidden" name="is_available" value="0">
                        <input type="checkbox" name="is_available" value="1"
                               {{ old('is_available', $vehicle->is_available ?? true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm text-gray-700">Disponível</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Foto do Veículo</label>
                @if($vehicle->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $vehicle->image) }}" class="w-32 h-24 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                    {{ $vehicle->exists ? 'Salvar Alterações' : 'Cadastrar Veículo' }}
                </button>
                <a href="{{ route('admin.vehicles.index') }}" class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 border border-gray-300 hover:bg-gray-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-layouts.admin>
