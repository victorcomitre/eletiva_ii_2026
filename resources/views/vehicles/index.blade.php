<x-layouts.app title="Frota — LocaFácil">
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-white border-b border-gray-200">
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 py-20 sm:py-28 text-center sm:text-left">
            <div class="max-w-3xl mx-auto sm:mx-0">
                <p class="text-gray-500 text-sm font-semibold tracking-widest uppercase mb-4 animate-fade-up">Aluguel de veículos premium</p>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold leading-[1.1] tracking-tight animate-fade-up text-gray-900" style="animation-delay: 80ms;">
                    Seu trajeto começa <br class="hidden sm:block">
                    <span class="text-black">aqui.</span>
                </h1>
                <p class="text-gray-500 text-lg mt-6 max-w-lg mx-auto sm:mx-0 animate-fade-up" style="animation-delay: 160ms;">
                    Escolha entre os melhores veículos com diárias que cabem no seu bolso. Reserve online em poucos cliques de forma simples e rápida.
                </p>
            </div>

            {{-- Search --}}
            <form method="GET" action="{{ route('vehicles.index') }}" class="mt-10 max-w-xl mx-auto sm:mx-0 animate-fade-up" style="animation-delay: 240ms;">
                <div class="flex bg-gray-50 border border-gray-200 rounded-xl overflow-hidden p-1 shadow-sm focus-within:border-gray-400 transition-colors">
                    <div class="flex-1 flex items-center gap-3 px-4">
                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por marca ou modelo..."
                               class="w-full py-3 bg-transparent outline-none text-sm text-gray-900 placeholder-gray-400">
                    </div>
                    <button type="submit" class="px-6 py-3 rounded-lg bg-gray-900 text-white font-medium text-sm hover:bg-gray-800 transition-colors">
                        Pesquisar
                    </button>
                </div>
            </form>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-10 bg-gray-50">
        {{-- Filters --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10 animate-fade-in">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('vehicles.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('category') ? 'bg-gray-900 text-white' : 'text-gray-600 bg-white border border-gray-200 hover:border-gray-300 hover:text-gray-900' }}">
                    Todos
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('vehicles.index', ['category' => $cat->id, 'search' => request('search')]) }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('category') == $cat->id ? 'bg-gray-900 text-white' : 'text-gray-600 bg-white border border-gray-200 hover:border-gray-300 hover:text-gray-900' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div>
                <select onchange="window.location.href=this.value"
                        class="text-sm bg-white border border-gray-200 rounded-lg px-4 py-2.5 text-gray-600 outline-none appearance-none cursor-pointer hover:border-gray-300 transition-colors w-full sm:w-auto shadow-sm">
                    <option value="{{ route('vehicles.index', array_merge(request()->query(), ['sort' => ''])) }}">Mais recentes</option>
                    <option value="{{ route('vehicles.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Menor preço</option>
                    <option value="{{ route('vehicles.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Maior preço</option>
                    <option value="{{ route('vehicles.index', array_merge(request()->query(), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mais novos</option>
                </select>
            </div>
        </div>

        {{-- Grid --}}
        @if($vehicles->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 stagger">
                @foreach($vehicles as $vehicle)
                    <a href="{{ route('vehicles.show', $vehicle) }}"
                       class="group bg-white rounded-xl border border-gray-200 overflow-hidden card-lift animate-fade-up">
                        {{-- Image --}}
                        <div class="aspect-[16/10] bg-gray-100 overflow-hidden relative">
                            @if($vehicle->image)
                                <img src="{{ asset('storage/' . $vehicle->image) }}" alt="{{ $vehicle->full_name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/>
                                    </svg>
                                </div>
                            @endif
                            {{-- Category badge overlaid --}}
                            <div class="absolute top-3 left-3">
                                <span class="bg-white/90 backdrop-blur-sm border border-gray-200/50 px-2.5 py-1 rounded-md text-[11px] font-semibold text-gray-700 uppercase tracking-wider">
                                    {{ $vehicle->category->name ?? 'Sem categoria' }}
                                </span>
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="p-5">
                            <h3 class="text-base font-semibold text-gray-900 group-hover:text-black transition-colors">
                                {{ $vehicle->full_name }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">{{ $vehicle->year }} · {{ $vehicle->color }}</p>

                            {{-- Features --}}
                            <div class="flex items-center gap-2 mt-4 flex-wrap">
                                <span class="bg-gray-50 border border-gray-100 px-2 py-1 rounded-md text-[11px] font-medium text-gray-600">
                                    {{ $vehicle->transmission === 'automatic' ? 'Automático' : 'Manual' }}
                                </span>
                                <span class="bg-gray-50 border border-gray-100 px-2 py-1 rounded-md text-[11px] font-medium text-gray-600">
                                    {{ $vehicle->doors }}P · {{ $vehicle->seats }} lug.
                                </span>
                                @if($vehicle->air_conditioning)
                                    <span class="bg-gray-50 border border-gray-100 px-2 py-1 rounded-md text-[11px] font-medium text-gray-600">A/C</span>
                                @endif
                            </div>

                            {{-- Price --}}
                            <div class="h-px bg-gray-100 mt-5 mb-4"></div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-lg font-bold text-gray-900">{{ $vehicle->formatted_price }}</p>
                                    <p class="text-[10px] uppercase tracking-wider text-gray-400 mt-0.5">por dia</p>
                                </div>
                                <span class="text-sm text-black font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center gap-1">
                                    Ver Detalhes
                                    <svg class="w-4 h-4 translate-y-[0.5px] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $vehicles->withQueryString()->links() }}
            </div>
        @else
            <div class="text-center py-24 bg-white rounded-2xl border border-gray-200 animate-fade-in">
                <div class="w-16 h-16 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900">Nenhum veículo encontrado</h3>
                <p class="text-gray-500 text-sm mt-1">Tente ajustar os filtros de busca para encontrar o que precisa.</p>
            </div>
        @endif
    </div>
</x-layouts.app>
