<x-app-layout>
    @section('title', 'Clientes - ' . $proyecto->nombre)

    <div class="mb-6">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Cartera de Clientes</h2>
                <p class="text-gray-500 text-sm mt-1">Gestión de clientes y prospectos de {{ $proyecto->nombre }}</p>
            </div>
            <div>
                <button onclick="document.getElementById('modal-crear-cliente').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg shadow-sm hover:from-blue-500 hover:to-teal-400 font-medium transition-all">
                    + Registrar Cliente
                </button>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Contacto</th>
                            <th class="px-6 py-4">Lote Asignado</th>
                            <th class="px-6 py-4">Estado</th>
                            <th class="px-6 py-4">Asesor</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($clientes as $cliente)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800">{{ $cliente->apellidos }}, {{ $cliente->nombres }}</div>
                                <div class="text-xs text-gray-500">DNI: {{ $cliente->dni }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <div>{{ $cliente->telefono ?? 'S/N' }}</div>
                                <div class="text-xs text-gray-500">{{ $cliente->email }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">
                                @if($cliente->lote)
                                    Mz. {{ $cliente->lote->manzana }} - Lote {{ $cliente->lote->numero }}
                                @else
                                    <span class="text-gray-400 italic">Sin Lote</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $cliente->estado == 'financiamiento' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $cliente->estado == 'reservado' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $cliente->estado == 'contado' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $cliente->estado == 'desistido' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($cliente->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 text-xs">
                                {{ $cliente->asesor->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-center space-x-3">
                                @if($cliente->estado == 'financiamiento')
                                    <a href="{{ route('proyecto.cobranza', $proyecto->slug) }}?cliente={{ $cliente->id }}" class="text-teal-500 hover:text-teal-700 font-medium text-xs">Cobranza</a>
                                @endif
                                <a href="{{ route('proyecto.clientes.show', [$proyecto->slug, $cliente->id]) }}" class="text-indigo-500 hover:text-indigo-700 font-medium text-xs">Detalle</a>
                                <button onclick="abrirModalEditar({{ $cliente->id }}, '{{ addslashes($cliente->nombres) }}', '{{ addslashes($cliente->apellidos) }}', '{{ $cliente->dni }}', '{{ $cliente->telefono }}', '{{ addslashes($cliente->direccion) }}', '{{ $cliente->estado }}', '{{ $cliente->lote_id }}', {{ $cliente->precio_lote ?? 0 }}, {{ $cliente->numero_cuotas ?? 0 }}, {{ $cliente->cuota_mensual ?? 0 }}, {{ $cliente->asesor_id ?? 'null' }})" class="text-blue-500 hover:text-blue-700 font-medium text-xs">Editar</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                No hay clientes registrados en este proyecto.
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
    </div>

    <!-- Modal Crear Cliente -->
    <div id="modal-crear-cliente" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Registrar Cliente y Venta</h3>
                <button onclick="document.getElementById('modal-crear-cliente').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-6">
                <form id="form-cliente" action="{{ route('proyecto.clientes.store', $proyecto->slug) }}" method="POST">
                    @csrf
                    
                    <h4 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Datos Personales</h4>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombres</label>
                            <input type="text" name="nombres" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos</label>
                            <input type="text" name="apellidos" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
                            <input type="text" name="dni" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                            <input type="text" name="telefono" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                            <input type="text" name="direccion" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>

                    <h4 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Datos de la Venta</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Estado de Venta</label>
                            <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                <option value="reservado">Reservado</option>
                                <option value="financiamiento">Financiamiento (Letras)</option>
                                <option value="contado">Al Contado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asesor Responsable</label>
                            <select name="asesor_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500" required>
                                <option value="">-- Seleccionar Asesor --</option>
                                @foreach($asesores as $asesor)
                                    <option value="{{ $asesor->id }}" {{ auth()->id() == $asesor->id ? 'selected' : '' }}>{{ $asesor->name }} ({{ $asesor->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asignar Lote</label>
                            <select name="lote_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                <option value="">-- Seleccionar Lote (Opcional) --</option>
                                @foreach($lotes as $lote)
                                    <option value="{{ $lote->id }}">Mz. {{ $lote->manzana }} - Lote {{ $lote->numero }} (${{ $lote->precio_inicial }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Acordado</label>
                            <input type="number" step="0.01" name="precio_lote" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Número de Cuotas</label>
                            <input type="number" name="numero_cuotas" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cuota Mensual ($)</label>
                            <input type="number" step="0.01" name="cuota_mensual" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('modal-crear-cliente').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                <button type="submit" form="form-cliente" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Registrar Venta</button>
            </div>
        </div>
    </div>

    <!-- Modal Editar Cliente -->
    <div id="modal-editar-cliente" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Editar Cliente</h3>
                <button onclick="cerrarModalEditar()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-6">
                <form id="form-editar-cliente" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h4 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Datos Personales</h4>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombres</label>
                            <input type="text" id="edit_nombres" name="nombres" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos</label>
                            <input type="text" id="edit_apellidos" name="apellidos" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
                            <input type="text" id="edit_dni" name="dni" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                            <input type="text" id="edit_telefono" name="telefono" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                            <input type="text" id="edit_direccion" name="direccion" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>

                    <h4 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Datos de la Venta</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Estado de Venta</label>
                            <select id="edit_estado" name="estado" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                <option value="reservado">Reservado</option>
                                <option value="financiamiento">Financiamiento (Letras)</option>
                                <option value="contado">Al Contado</option>
                                <option value="desistido">Desistido / Anulado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asesor Responsable</label>
                            <select id="edit_asesor_id" name="asesor_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500" required>
                                <option value="">-- Seleccionar Asesor --</option>
                                @foreach($asesores as $asesor)
                                    <option value="{{ $asesor->id }}">{{ $asesor->name }} ({{ $asesor->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Asignar Lote</label>
                            <select id="edit_lote_id" name="lote_id" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                <option value="">-- Seleccionar Lote (Opcional) --</option>
                                @foreach($proyecto->lotes as $lote)
                                    <option value="{{ $lote->id }}">Mz. {{ $lote->manzana }} - Lote {{ $lote->numero }} (${{ $lote->precio_inicial }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Acordado</label>
                            <input type="number" step="0.01" id="edit_precio_lote" name="precio_lote" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Número de Cuotas</label>
                            <input type="number" id="edit_numero_cuotas" name="numero_cuotas" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cuota Mensual ($)</label>
                            <input type="number" step="0.01" id="edit_cuota_mensual" name="cuota_mensual" value="0" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="cerrarModalEditar()" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                <button type="submit" form="form-editar-cliente" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Guardar Cambios</button>
            </div>
        </div>
    </div>

    <script>
        function abrirModalEditar(clienteId, nombres, apellidos, dni, telefono, direccion, estado, lote_id, precio_lote, num_cuotas, cuota_mensual, asesor_id) {
            document.getElementById('edit_nombres').value = nombres;
            document.getElementById('edit_apellidos').value = apellidos;
            document.getElementById('edit_dni').value = dni;
            document.getElementById('edit_telefono').value = telefono || '';
            document.getElementById('edit_direccion').value = direccion || '';
            document.getElementById('edit_estado').value = estado;
            
            document.getElementById('edit_lote_id').value = lote_id || '';
            document.getElementById('edit_precio_lote').value = precio_lote;
            document.getElementById('edit_numero_cuotas').value = num_cuotas;
            document.getElementById('edit_cuota_mensual').value = cuota_mensual;
            if (asesor_id) document.getElementById('edit_asesor_id').value = asesor_id;
            
            document.getElementById('form-editar-cliente').action = `/proyecto/{{ $proyecto->slug }}/clientes/${clienteId}`;
            
            document.getElementById('modal-editar-cliente').classList.remove('hidden');
        }

        function cerrarModalEditar() {
            document.getElementById('modal-editar-cliente').classList.add('hidden');
        }
    </script>
</x-app-layout>
