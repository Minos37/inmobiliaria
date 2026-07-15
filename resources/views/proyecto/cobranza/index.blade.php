<x-app-layout>
    @section('title', 'Cobranza - ' . $proyecto->nombre)

    <div class="mb-6">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Control de Cobranzas</h2>
                <p class="text-gray-500 text-sm mt-1">Gestión de cuotas y cronogramas de pagos</p>
            </div>
            <div>
                <button onclick="document.getElementById('modal-generar-cronograma').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg shadow-sm hover:from-blue-500 hover:to-teal-400 font-medium transition-all">
                    Generar Cronograma
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
            <form action="{{ route('proyecto.cobranza', $proyecto->slug) }}" method="GET" class="flex gap-4 items-end">
                <div class="w-1/3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por Cliente</label>
                    <select name="cliente" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                        <option value="">Todos los clientes</option>
                        @foreach($clientes as $c)
                            <option value="{{ $c->id }}" {{ request('cliente') == $c->id ? 'selected' : '' }}>
                                {{ $c->apellidos }}, {{ $c->nombres }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="w-1/4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Estado de Cuota</label>
                    <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm">
                        <option value="">Predeterminado (Pendientes / Historial de Cliente)</option>
                        <option value="todos" {{ request('estado') == 'todos' ? 'selected' : '' }}>Todos los estados</option>
                        <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="atrasado" {{ request('estado') == 'atrasado' ? 'selected' : '' }}>Atrasado</option>
                        <option value="reservado" {{ request('estado') == 'reservado' ? 'selected' : '' }}>Reservado</option>
                        <option value="amortizacion" {{ request('estado') == 'amortizacion' ? 'selected' : '' }}>Amortización</option>
                        <option value="pagado" {{ request('estado') == 'pagado' ? 'selected' : '' }}>Pagado</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg font-medium shadow-sm hover:bg-gray-700 transition-colors">
                        Filtrar
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Tabla de Cuotas -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-center w-12">#</th>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4">F. Límite</th>
                            <th class="px-6 py-4 text-right">Monto</th>
                            <th class="px-6 py-4 text-center">Estado</th>
                            <th class="px-6 py-4 w-1/3">Notas</th>
                            <th class="px-6 py-4 text-center">Comprobante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($cuotas as $cuota)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center text-gray-600 font-semibold">
                                {{ $cuota->numero_cuota }}
                            </td>
                            <td class="px-6 py-4 text-gray-800">
                                {{ $cuota->fecha_pago ? \Carbon\Carbon::parse($cuota->fecha_pago)->format('d/m/Y') : '--' }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $vencimiento = \Carbon\Carbon::parse($cuota->fecha_vencimiento);
                                    $esAtrasado = $cuota->estado !== 'pagado' && $vencimiento->isPast();
                                @endphp
                                <span class="{{ $esAtrasado ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                    {{ $vencimiento->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-gray-800 whitespace-nowrap">
                                S/ {{ number_format($cuota->monto, 2) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $estadoStr = strtolower($cuota->estado);
                                    $badgeClass = 'bg-gray-100 text-gray-800';
                                    if ($estadoStr == 'pagado') $badgeClass = 'bg-green-100 text-green-800';
                                    elseif ($estadoStr == 'amortizacion') $badgeClass = 'bg-blue-100 text-blue-800';
                                    elseif ($estadoStr == 'reservado') $badgeClass = 'bg-purple-100 text-purple-800';
                                    elseif ($estadoStr == 'pendiente') $badgeClass = 'bg-yellow-100 text-yellow-800';
                                    elseif ($estadoStr == 'atrasado') $badgeClass = 'bg-red-100 text-red-800';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    {{ ucfirst($cuota->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">
                                {{ $cuota->notas ?? '--' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($cuota->estado != 'pagado' && $cuota->estado != 'amortizacion' && $cuota->estado != 'reservado' && $cuota->estado != 'pagado')
                                <button onclick="abrirModalPago({{ $cuota->id }}, {{ $cuota->monto }})" class="px-3 py-1 bg-teal-50 text-teal-600 border border-teal-200 rounded-lg text-xs font-semibold hover:bg-teal-100 transition-colors">
                                    Registrar Pago
                                </button>
                                @else
                                    @if($cuota->comprobante)
                                        <a href="{{ Storage::url($cuota->comprobante) }}" target="_blank" class="text-teal-600 hover:text-teal-800 font-medium text-xs underline block mb-1">Ver Archivo</a>
                                    @endif
                                    @php
                                        // Fetch the corresponding pago for the PDF
                                        $pagoAsociado = \App\Models\Pago::where('cliente_id', $cuota->cliente_id)
                                            ->where('lote_id', $cuota->lote_id)
                                            ->where('fecha_inicio', $cuota->fecha_vencimiento)
                                            ->first();
                                    @endphp
                                    @if($pagoAsociado)
                                        <a href="{{ route('proyecto.pagos.recibo', [$proyecto->slug, $pagoAsociado->id]) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium text-xs underline">Recibo PDF</a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                No hay cuotas que coincidan con los filtros.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($cuotas->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $cuotas->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Generar Cronograma -->
    <div id="modal-generar-cronograma" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Generar Cronograma</h3>
                <button onclick="document.getElementById('modal-generar-cronograma').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-600 mb-4">Selecciona un cliente para generar automáticamente su cronograma de pagos basado en los datos de la venta (precio, cuotas, monto mensual).</p>
                
                <form id="form-cronograma" method="POST" onsubmit="this.action = '{{ url('proyecto') }}/{{ $proyecto->slug }}/cobranza/' + document.getElementById('select-cliente-cronograma').value + '/generar'">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cliente (Solo estado: Financiamiento)</label>
                            <select id="select-cliente-cronograma" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                <option value="">-- Seleccionar --</option>
                                @foreach($clientes as $c)
                                    <option value="{{ $c->id }}">{{ $c->apellidos }}, {{ $c->nombres }} ({{ $c->numero_cuotas }} cuotas)</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de la Primera Cuota</label>
                            <input type="date" name="fecha_inicio" required value="{{ now()->addMonth()->format('Y-m-d') }}" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('modal-generar-cronograma').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                <button type="submit" form="form-cronograma" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Generar</button>
            </div>
        </div>
    </div>

    <!-- Modal Registrar Pago -->
    <div id="modal-registrar-pago" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Registrar Pago</h3>
                <button onclick="document.getElementById('modal-registrar-pago').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <form id="form-pago" action="{{ route('proyecto.pagos.store', $proyecto->slug) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="cronograma_id" id="input_cronograma_id">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Monto a Pagar (S/)</label>
                            <input type="number" step="0.01" name="monto" id="input_monto" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 bg-gray-50 font-bold text-gray-800">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de Pago</label>
                                <input type="date" name="fecha_pago" required value="{{ now()->format('Y-m-d') }}" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Pago</label>
                                <select name="estado_pago" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                    <option value="pagado">Pago Completo / Contado</option>
                                    <option value="amortizacion">Amortización / Adelanto</option>
                                    <option value="reservado">Reserva Inicial</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comprobante / Voucher (Opcional)</label>
                            <input type="file" name="archivo_comprobante" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notas / Detalles del Pago</label>
                            <textarea name="notas" rows="3" placeholder="Ej: Abono realizado en efectivo. Deuda anterior: 50,000" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('modal-registrar-pago').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                <button type="submit" form="form-pago" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Registrar Pago</button>
            </div>
        </div>
    </div>

    <script>
        function abrirModalPago(cronogramaId, monto) {
            document.getElementById('input_cronograma_id').value = cronogramaId;
            document.getElementById('input_monto').value = monto;
            document.getElementById('modal-registrar-pago').classList.remove('hidden');
        }
    </script>
</x-app-layout>
