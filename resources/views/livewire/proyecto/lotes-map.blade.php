<div class="relative">
    <div class="mb-6 flex gap-4 text-sm font-medium">
        <div class="flex items-center"><span class="w-4 h-4 rounded-md bg-green-100 border border-green-300 mr-2"></span> Libre</div>
        <div class="flex items-center"><span class="w-4 h-4 rounded-md bg-yellow-100 border border-yellow-300 mr-2"></span> Reservado</div>
        <div class="flex items-center"><span class="w-4 h-4 rounded-md bg-blue-100 border border-blue-300 mr-2"></span> Financiamiento</div>
        <div class="flex items-center"><span class="w-4 h-4 rounded-md bg-red-100 border border-red-300 mr-2"></span> Vendido</div>
    </div>

    @forelse($lotesGrouped as $manzana => $lotes)
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-700 mb-4 border-b border-gray-200 pb-2">Manzana {{ $manzana }}</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                @foreach($lotes as $lote)
                    @php
                        $bgColor = match($lote->estado) {
                            'Libre' => 'bg-green-50 border-green-300 text-green-700 hover:bg-green-100',
                            'Reservado' => 'bg-yellow-50 border-yellow-300 text-yellow-700 hover:bg-yellow-100',
                            'Financiamiento' => 'bg-blue-50 border-blue-300 text-blue-700 hover:bg-blue-100',
                            'Vendido' => 'bg-red-50 border-red-300 text-red-700 hover:bg-red-100',
                            default => 'bg-gray-50 border-gray-300 text-gray-700',
                        };
                    @endphp
                    <button wire:click="selectLote({{ $lote->id }})" class="border-2 rounded-xl p-3 flex flex-col items-center justify-center transition-all transform hover:scale-105 shadow-sm {{ $bgColor }}">
                        <span class="text-lg font-bold">{{ $lote->numero }}</span>
                        <span class="text-[10px] uppercase font-semibold mt-1 tracking-wider">{{ $lote->estado }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <p class="text-gray-500">No hay lotes registrados en este proyecto.</p>
        </div>
    @endforelse

    <!-- Modal Detalles de Lote -->
    @if($showModal && $loteSeleccionado)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="text-xl font-bold text-gray-800">Lote {{ $loteSeleccionado->manzana }} - {{ $loteSeleccionado->numero }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="block text-sm font-semibold text-gray-500">Estado</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium mt-1
                                {{ $loteSeleccionado->estado == 'Libre' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $loteSeleccionado->estado == 'Reservado' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $loteSeleccionado->estado == 'Financiamiento' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $loteSeleccionado->estado == 'Vendido' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $loteSeleccionado->estado }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold text-gray-500">Precio Inicial</span>
                            <span class="block text-lg font-bold text-gray-800">$ {{ number_format($loteSeleccionado->precio_inicial, 2) }}</span>
                        </div>
                        <div>
                            <span class="block text-sm font-semibold text-gray-500">Metraje</span>
                            <span class="block font-medium text-gray-800">{{ number_format($loteSeleccionado->metraje, 2) }} m²</span>
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <button wire:click="closeModal" class="px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cerrar</button>
                    @if($loteSeleccionado->estado == 'Libre')
                        <a href="#" class="px-4 py-2 bg-yellow-500 text-white rounded-lg font-medium shadow-sm hover:bg-yellow-600 transition-colors">Reservar Lote</a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
