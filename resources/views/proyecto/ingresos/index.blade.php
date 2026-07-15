<x-app-layout>
    @section('title', 'Ingresos - ' . $proyecto->nombre)

    <div class="mb-6">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Ingresos del Proyecto</h2>
                <p class="text-gray-500 text-sm mt-1">Cobranzas automáticas y registros manuales</p>
            </div>
            <div>
                <button onclick="document.getElementById('modal-crear-ingreso').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-green-500 to-teal-500 text-white rounded-lg shadow-sm hover:from-green-400 hover:to-teal-400 font-medium transition-all">
                    + Registrar Ingreso Manual
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col">
                <span class="text-sm font-semibold text-gray-500 mb-2">Total Ingresos Registrados</span>
                <span class="text-3xl font-bold text-green-600">$ {{ number_format($totalIngresos, 2) }}</span>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Fecha</th>
                            <th class="px-6 py-4">Concepto</th>
                            <th class="px-6 py-4">Notas</th>
                            <th class="px-6 py-4 text-right">Monto ($)</th>
                            <th class="px-6 py-4 text-center">Comprobante</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ingresos as $ingreso)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-800 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($ingreso->fecha)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-gray-800">
                                {{ $ingreso->concepto }}
                                @if($ingreso->pago_id)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-800">Automático</span>
                                @else
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800">Manual</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs truncate max-w-xs">
                                {{ $ingreso->notas ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-green-600">
                                {{ number_format($ingreso->monto, 2) }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($ingreso->archivo)
                                    <a href="{{ Storage::url($ingreso->archivo) }}" target="_blank" class="text-teal-600 hover:text-teal-800 font-medium text-xs underline">Ver Archivo</a>
                                @else
                                    <span class="text-gray-400 text-xs">Sin archivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(!$ingreso->pago_id)
                                <form action="{{ route('proyecto.ingresos.destroy', [$proyecto->slug, $ingreso->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este ingreso?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-xs">Eliminar</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                                No hay ingresos registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($ingresos->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $ingresos->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Registrar Ingreso Manual -->
    <div id="modal-crear-ingreso" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Registrar Ingreso Manual</h3>
                <button onclick="document.getElementById('modal-crear-ingreso').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form action="{{ route('proyecto.ingresos.store', $proyecto->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Concepto</label>
                        <input type="text" name="concepto" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                            <input type="date" name="fecha" required value="{{ now()->format('Y-m-d') }}" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Monto ($)</label>
                            <input type="number" step="0.01" name="monto" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Comprobante (Opcional)</label>
                        <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                        <textarea name="notas" rows="2" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500"></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="document.getElementById('modal-crear-ingreso').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-green-500 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-green-400 hover:to-teal-400">Guardar Ingreso</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
