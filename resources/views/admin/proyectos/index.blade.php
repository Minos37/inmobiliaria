<x-app-layout>
    @section('title', 'Gestión de Proyectos')

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-800">Proyectos Inmobiliarios</h3>
            <button onclick="document.getElementById('modal-crear').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg text-sm font-medium hover:from-blue-500 hover:to-teal-400 shadow-sm transition-all">
                + Nuevo Proyecto
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-4">Nombre</th>
                        <th class="px-6 py-4">Ubicación</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($proyectos as $proyecto)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800 flex items-center">
                            <span class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $proyecto->color }}"></span>
                            {{ $proyecto->nombre }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $proyecto->distrito }}, {{ $proyecto->ubicacion }}
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <!-- Edit Button -->
                            <button onclick="abrirModalEditar({{ $proyecto->id }}, '{{ addslashes($proyecto->nombre) }}', '{{ $proyecto->color }}', '{{ addslashes($proyecto->distrito) }}', '{{ addslashes($proyecto->ubicacion) }}', '{{ addslashes($proyecto->descripcion) }}')" class="text-blue-500 hover:text-blue-700 font-medium">Editar</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($proyectos->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $proyectos->links() }}
        </div>
        @endif
    </div>

    <!-- Modal Crear Proyecto -->
    <div id="modal-crear" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Crear Proyecto</h3>
                <button onclick="document.getElementById('modal-crear').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form action="{{ route('admin.proyectos.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Proyecto</label>
                        <input type="text" name="nombre" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color (Hex)</label>
                            <input type="color" name="color" value="#3498db" class="w-full h-10 rounded-lg cursor-pointer">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Distrito</label>
                            <input type="text" name="distrito" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección / Ubicación</label>
                        <input type="text" name="ubicacion" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="hidden">
                        <input type="hidden" name="departamento" value="Lima">
                        <input type="hidden" name="provincia" value="Lima">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea name="descripcion" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500"></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="document.getElementById('modal-crear').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Guardar</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Editar Proyecto -->
    <div id="modal-editar" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Editar Proyecto</h3>
                <button onclick="document.getElementById('modal-editar').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="form-editar" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del Proyecto</label>
                        <input type="text" id="edit_nombre" name="nombre" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color (Hex)</label>
                            <input type="color" id="edit_color" name="color" class="w-full h-10 rounded-lg cursor-pointer">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Distrito</label>
                            <input type="text" id="edit_distrito" name="distrito" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección / Ubicación</label>
                        <input type="text" id="edit_ubicacion" name="ubicacion" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="hidden">
                        <input type="hidden" name="departamento" value="Lima">
                        <input type="hidden" name="provincia" value="Lima">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                        <textarea id="edit_descripcion" name="descripcion" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500"></textarea>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="document.getElementById('modal-editar').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalEditar(id, nombre, color, distrito, ubicacion, descripcion) {
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_color').value = color;
            document.getElementById('edit_distrito').value = distrito;
            document.getElementById('edit_ubicacion').value = ubicacion;
            document.getElementById('edit_descripcion').value = descripcion;
            
            document.getElementById('form-editar').action = '/admin/proyectos/' + id;
            document.getElementById('modal-editar').classList.remove('hidden');
        }
    </script>
</x-app-layout>
