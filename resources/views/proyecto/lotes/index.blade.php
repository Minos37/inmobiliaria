<x-app-layout>
    @section('title', 'Lotes - ' . $proyecto->nombre)

    <div class="mb-6">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Mapa de Lotes</h2>
                <p class="text-gray-500 text-sm mt-1">Explora la distribución y estado de los lotes en {{ $proyecto->nombre }}</p>
            </div>
            <div>
                <button onclick="document.getElementById('modal-crear-lote').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg shadow-sm hover:from-blue-500 hover:to-teal-400 font-medium transition-all">
                    + Añadir Lote
                </button>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            @livewire('proyecto.lotes-map', ['proyecto' => $proyecto])
        </div>
    </div>

    <!-- Modal Crear Lote -->
    <div id="modal-crear-lote" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Añadir Nuevo Lote</h3>
                <button onclick="document.getElementById('modal-crear-lote').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form action="{{ route('proyecto.lotes.store', $proyecto->slug) }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Manzana</label>
                            <input type="text" name="manzana" placeholder="Ej. A" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Número</label>
                            <input type="number" name="numero" min="1" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Metraje (m²)</label>
                            <input type="number" step="0.01" name="metraje" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Precio Inicial ($)</label>
                            <input type="number" step="0.01" name="precio_inicial" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <select name="estado" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            <option value="Libre">Libre</option>
                            <option value="Reservado">Reservado</option>
                            <option value="Financiamiento">Financiamiento</option>
                            <option value="Vendido">Vendido</option>
                        </select>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="document.getElementById('modal-crear-lote').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Guardar Lote</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
