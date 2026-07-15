<x-app-layout>
    @section('title', 'Detalle de Cliente - ' . $cliente->nombres)

    <div class="mb-6">
        <!-- Breadcrumb & Botón Volver -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('proyecto.clientes.index', $proyecto->slug) }}" class="hover:text-teal-600 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Volver a Clientes
                </a>
            </div>
        </div>

        <!-- Header del Cliente -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 uppercase">{{ $cliente->nombres }} {{ $cliente->apellidos }}</h2>
                    <div class="flex items-center gap-3 mt-2 text-sm text-gray-600">
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg> {{ $proyecto->nombre }}</span>
                        <span>&middot;</span>
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg> Mz {{ $cliente->lote->manzana ?? '--' }} Lt {{ $cliente->lote->numero ?? '--' }}</span>
                        <span>&middot;</span>
                        <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg> DNI {{ $cliente->dni }}</span>
                    </div>
                </div>
                <div>
                    @php
                        $badgeColors = [
                            'financiamiento' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'reservado' => 'bg-purple-100 text-purple-800 border-purple-200',
                            'contado' => 'bg-green-100 text-green-800 border-green-200',
                            'desistido' => 'bg-red-100 text-red-800 border-red-200',
                        ];
                        $badge = $badgeColors[$cliente->estado] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                        $estadoLabels = [
                            'financiamiento' => 'Financiamiento',
                            'reservado' => 'Reservado',
                            'contado' => 'Al Contado',
                            'desistido' => 'Desistido',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-bold border {{ $badge }}">
                        {{ $estadoLabels[$cliente->estado] ?? ucfirst($cliente->estado) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Datos Personales -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Datos Personales</h3>
                <div class="grid grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Nombres completos</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->nombres }} {{ $cliente->apellidos }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">DNI</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->dni }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Teléfono</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->telefono ?? '--' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Asesor</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->asesor->name ?? '--' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Fecha de registro</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->fecha_registro ? \Carbon\Carbon::parse($cliente->fecha_registro)->format('d/m/Y') : '--' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Dirección</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->direccion ?? '--' }}</p>
                    </div>
                </div>
            </div>

            <!-- Lote y Estado de Cuenta -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Lote y Estado de Cuenta</h3>
                
                <div class="mb-4">
                    <div class="flex justify-between items-end mb-1">
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Progreso de pago</p>
                        <p class="text-sm font-bold {{ $progreso == 100 ? 'text-green-600' : 'text-blue-600' }}">{{ $progreso }}%</p>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full {{ $progreso == 100 ? 'bg-green-500' : 'bg-blue-500' }}" style="width: {{ $progreso }}%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-y-4 gap-x-6">
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Precio del lote</p>
                        <p class="text-sm font-bold text-gray-800">S/ {{ number_format($cliente->precio_lote, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Total pagado</p>
                        <p class="text-sm font-bold text-green-600">S/ {{ number_format($totalPagado, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Saldo pendiente</p>
                        <p class="text-sm font-bold {{ $saldoPendiente > 0 ? 'text-red-600' : 'text-gray-400' }}">
                            @if($saldoPendiente > 0)
                                S/ {{ number_format($saldoPendiente, 2) }}
                            @else
                                &mdash; Cancelado
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Cuota mensual</p>
                        <p class="text-sm font-medium text-gray-800">
                            @if($saldoPendiente > 0)
                                S/ {{ number_format($cliente->cuota_mensual, 2) }} ({{ $cliente->numero_cuotas }} cuotas)
                            @else
                                &mdash; Saldo cancelado
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Manzana</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->lote->manzana ?? '--' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Lote</p>
                        <p class="text-sm font-medium text-gray-800">{{ $cliente->lote->numero ?? '--' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial de Pagos -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    Historial de Pagos
                    <span class="bg-teal-100 text-teal-800 text-xs px-2 py-1 rounded-full">{{ $pagos->count() }}</span>
                </h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-y border-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-center w-12">#</th>
                            <th class="px-4 py-3">Fecha</th>
                            <th class="px-4 py-3">F. Límite</th>
                            <th class="px-4 py-3 text-right">Monto</th>
                            <th class="px-4 py-3 text-center">Estado</th>
                            <th class="px-4 py-3 w-1/3">Notas</th>
                            <th class="px-4 py-3 text-center">Comprobante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($pagos as $index => $cuota)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 text-center text-gray-600 font-semibold">
                                {{ $cuota->numero_cuota ?: ($index + 1) }}
                            </td>
                            <td class="px-4 py-4 text-gray-800 whitespace-nowrap">
                                {{ $cuota->fecha_pago ? \Carbon\Carbon::parse($cuota->fecha_pago)->format('d/m/Y') : '--' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $vencimiento = $cuota->fecha_vencimiento ? \Carbon\Carbon::parse($cuota->fecha_vencimiento) : null;
                                    $esAtrasado = $cuota->estado !== 'pagado' && $vencimiento && $vencimiento->isPast();
                                @endphp
                                <span class="{{ $esAtrasado ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                    {{ $vencimiento ? $vencimiento->format('d/m/Y') : '--' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right font-bold text-gray-800 whitespace-nowrap">
                                S/ {{ number_format($cuota->monto, 2) }}
                            </td>
                            <td class="px-4 py-4 text-center">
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
                            <td class="px-4 py-4 text-xs text-gray-600 whitespace-pre-wrap">
                                {!! nl2br(e($cuota->notas)) ?? '--' !!}
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($cuota->comprobante)
                                    <a href="{{ Storage::url($cuota->comprobante) }}" target="_blank" class="text-teal-600 hover:text-teal-800 font-medium text-xs underline block mb-1">Ver Archivo</a>
                                @endif
                                @php
                                    $pagoAsociado = \App\Models\Pago::where('cliente_id', $cuota->cliente_id)
                                        ->where('lote_id', $cuota->lote_id)
                                        ->where('fecha_inicio', $cuota->fecha_vencimiento)
                                        ->first();
                                @endphp
                                @if($pagoAsociado)
                                    <a href="{{ route('proyecto.pagos.recibo', [$proyecto->slug, $pagoAsociado->id]) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium text-xs underline">Recibo PDF</a>
                                @endif
                                
                                @if(!$cuota->comprobante && !$pagoAsociado)
                                    <span class="text-gray-400 text-xs">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                No se encontraron registros de pagos.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right text-gray-600 font-bold">Total pagado:</td>
                            <td class="px-4 py-3 text-right font-bold text-green-600 text-base">S/ {{ number_format($totalPagado, 2) }}</td>
                            <td colspan="3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
