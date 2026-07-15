<x-app-layout>
    @section('title', 'Gestión de Usuarios')

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-800">Usuarios del Sistema</h3>
            <button onclick="document.getElementById('modal-crear-usuario').classList.remove('hidden')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg text-sm font-medium hover:from-blue-500 hover:to-teal-400 shadow-sm transition-all">
                + Nuevo Usuario
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-4">Usuario</th>
                        <th class="px-6 py-4">Rol</th>
                        <th class="px-6 py-4">Proyectos Asignados</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $user->email }} ({{ $user->usuario }})</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                {{ ucfirst($user->rol) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-xs">
                            @if($user->hasRole('dueño'))
                                <span class="text-gray-400 italic">Acceso Total</span>
                            @else
                                {{ $user->proyectos->pluck('nombre')->join(', ') ?: 'Ninguno' }}
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <!-- Edit Button -->
                            @php
                                $userProyectos = $user->proyectos->pluck('id')->toJson();
                            @endphp
                            <button onclick="abrirModalEditar({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', '{{ addslashes($user->usuario) }}', '{{ $user->rol }}', {{ $userProyectos }})" class="text-blue-500 hover:text-blue-700 font-medium">Editar</button>
                            @if($user->id != auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar a este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Eliminar</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    <!-- Modal Crear Usuario -->
    <div id="modal-crear-usuario" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Crear Usuario</h3>
                <button onclick="document.getElementById('modal-crear-usuario').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                        <input type="text" name="name" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                            <input type="email" name="email" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de Usuario</label>
                            <input type="text" name="usuario" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
                            <input type="password" name="password" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
                            <select name="rol" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                @foreach($roles as $rol)
                                    <option value="{{ $rol->name }}">{{ ucfirst($rol->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Proyectos Asignados (opcional)</label>
                        <div class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto p-2 border border-gray-200 rounded-lg">
                            @foreach($proyectos as $proyecto)
                            <label class="flex items-center space-x-2 text-sm text-gray-600">
                                <input type="checkbox" name="proyectos[]" value="{{ $proyecto->id }}" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                <span>{{ $proyecto->nombre }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                    <button type="button" onclick="document.getElementById('modal-crear-usuario').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar Usuario -->
    <div id="modal-editar-usuario" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Editar Usuario</h3>
                <button onclick="document.getElementById('modal-editar-usuario').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="overflow-y-auto flex-1 p-6">
                <form id="form-editar-usuario" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre Completo</label>
                            <input type="text" id="edit_name" name="name" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="flex gap-4">
                            <div class="w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                                <input type="email" id="edit_email" name="email" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            </div>
                            <div class="w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de Usuario</label>
                                <input type="text" id="edit_usuario" name="usuario" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nueva Contraseña <span class="text-xs text-gray-400 font-normal">(opcional)</span></label>
                                <input type="password" name="password" class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500" placeholder="Dejar en blanco para no cambiar">
                            </div>
                            <div class="w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
                                <select id="edit_rol" name="rol" required class="w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                                    @foreach($roles as $rol)
                                        <option value="{{ $rol->name }}">{{ ucfirst($rol->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Proyectos Asignados (opcional)</label>
                            <div class="grid grid-cols-2 gap-2 max-h-32 overflow-y-auto p-2 border border-gray-200 rounded-lg">
                                @foreach($proyectos as $proyecto)
                                <label class="flex items-center space-x-2 text-sm text-gray-600">
                                    <input type="checkbox" name="proyectos[]" value="{{ $proyecto->id }}" class="edit-proyecto-checkbox rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                    <span>{{ $proyecto->nombre }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="document.getElementById('modal-editar-usuario').classList.add('hidden')" class="mr-3 px-4 py-2 text-gray-600 font-medium hover:text-gray-800">Cancelar</button>
                <button type="submit" form="form-editar-usuario" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg font-medium shadow-sm hover:from-blue-500 hover:to-teal-400">Guardar Cambios</button>
            </div>
        </div>
    </div>

    <script>
        function abrirModalEditar(id, name, email, usuario, rol, proyectos) {
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_usuario').value = usuario;
            document.getElementById('edit_rol').value = rol;
            
            // Desmarcar todos los checkboxes
            document.querySelectorAll('.edit-proyecto-checkbox').forEach(cb => {
                cb.checked = false;
            });
            
            // Marcar los correspondientes
            proyectos.forEach(pid => {
                let cb = document.querySelector(`.edit-proyecto-checkbox[value="${pid}"]`);
                if(cb) cb.checked = true;
            });

            document.getElementById('form-editar-usuario').action = `/admin/users/${id}`;
            document.getElementById('modal-editar-usuario').classList.remove('hidden');
        }
    </script>
</x-app-layout>
