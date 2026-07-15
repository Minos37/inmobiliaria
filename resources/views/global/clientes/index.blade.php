<x-app-layout>
    @section('title', 'Directorio Global de Clientes')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Directorio Global de Clientes</h2>
        <p class="text-gray-500 text-sm mt-1">Busca y gestiona clientes en todos los proyectos a los que tienes acceso.</p>
    </div>

    <!-- Filtros -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
        <form action="{{ route('global.clientes') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar por Nombre o DNI</label>
                <div class="relative">
                    <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Ej: Juan Perez, 12345678" class="w-full pl-10 rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>
            
            <div class="w-full md:w-1/4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Proyecto</label>
                <select name="proyecto_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                    <option value="">Todos los proyectos</option>
                    @foreach($proyectos as $p)
                        <option value="{{ $p->id }}" {{ request('proyecto_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="w-full md:w-1/4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado de Venta</label>
                <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                    <option value="">Todos los estados</option>
                    <option value="financiamiento" {{ request('estado') == 'financiamiento' ? 'selected' : '' }}>Financiamiento</option>
                    <option value="reservado" {{ request('estado') == 'reservado' ? 'selected' : '' }}>Reservado</option>
                    <option value="contado" {{ request('estado') == 'contado' ? 'selected' : '' }}>Al Contado</option>
                    <option value="desistido" {{ request('estado') == 'desistido' ? 'selected' : '' }}>Desistido</option>
                </select>
            </div>
            
            <div>
                <button type="submit" class="w-full md:w-auto px-6 py-2 bg-gray-800 text-white rounded-lg font-medium shadow-sm hover:bg-gray-700 transition-colors h-[42px]">
                    Buscar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Cliente / Contacto</th>
                        <th class="px-6 py-4">Proyecto / Lote</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Asesor</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($clientes as $cliente)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800 uppercase">{{ $cliente->nombres }} {{ $cliente->apellidos }}</div>
                            <div class="text-xs text-gray-500 flex items-center gap-2 mt-1">
                                <span>DNI: {{ $cliente->dni }}</span>
                                <span>&middot;</span>
                                <span><svg class="w-3 h-3 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg> {{ $cliente->telefono ?? '--' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-blue-600">{{ $cliente->proyecto->nombre }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                @if($cliente->lote)
                                    Mz {{ $cliente->lote->manzana }} Lt {{ $cliente->lote->numero }}
                                @else
                                    <span class="italic text-gray-400">Sin Lote</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badgeColors = [
                                    'financiamiento' => 'bg-blue-100 text-blue-800',
                                    'reservado' => 'bg-purple-100 text-purple-800',
                                    'contado' => 'bg-green-100 text-green-800',
                                    'desistido' => 'bg-red-100 text-red-800',
                                ];
                                $badge = $badgeColors[$cliente->estado] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge }}">
                                {{ ucfirst($cliente->estado) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600">
                            {{ $cliente->asesor->name ?? '--' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('proyecto.clientes.show', [$cliente->proyecto->slug, $cliente->id]) }}" class="inline-flex items-center justify-center px-3 py-1 text-xs font-medium text-indigo-600 bg-indigo-50 rounded hover:bg-indigo-100 transition-colors">
                                Ver Detalle
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 bg-gray-50">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <p>No se encontraron clientes que coincidan con la búsqueda.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($clientes->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $clientes->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
