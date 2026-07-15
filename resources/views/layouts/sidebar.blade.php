<aside class="w-72 bg-slate-900 text-white flex flex-col h-full shadow-2xl transition-all duration-300 relative z-20">
    <div class="h-20 flex items-center px-6 bg-slate-950 border-b border-slate-800">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-teal-400 flex items-center justify-center shadow-lg mr-3">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        </div>
        <div>
            <h1 class="text-xl font-bold tracking-wide">Inmobiliaria</h1>
            <p class="text-xs text-teal-400 font-medium">BEATRIZ</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto sidebar-scroll py-6 px-4 space-y-8">
        
        <!-- General -->
        <div>
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">General</p>
            <a href="{{ route('dashboard.general') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors {{ request()->routeIs('dashboard.general') ? 'bg-slate-800 text-white' : '' }}">
                <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard General
            </a>
        </div>

        <!-- Mis Proyectos -->
        <div>
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Mis Proyectos</p>
            @php
                // Si es dueño, ve todos, sino solo los asignados
                $proyectos = auth()->user()->hasRole('dueño') 
                                ? \App\Models\Proyecto::all() 
                                : auth()->user()->proyectos;
            @endphp
            
            <div class="space-y-1">
                @foreach($proyectos as $p)
                    <div>
                        <a href="{{ route('proyecto.dashboard', $p->slug) }}" class="flex items-center justify-between px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->route('proyecto') && request()->route('proyecto')->id == $p->id ? 'bg-slate-800 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-800' }}">
                            <div class="flex items-center">
                                <span class="w-2.5 h-2.5 rounded-full mr-3" style="background-color: {{ $p->color ?? '#3498db' }}"></span>
                                {{ $p->nombre }}
                            </div>
                            @if(request()->route('proyecto') && request()->route('proyecto')->id == $p->id)
                            <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            @endif
                        </a>
                        
                        <!-- Submenú del proyecto activo -->
                        @if(request()->route('proyecto') && request()->route('proyecto')->id == $p->id)
                        <div class="mt-1 ml-6 pl-3 border-l border-slate-700 space-y-1 py-1">
                            <a href="{{ route('proyecto.lotes.index', $p->slug) }}" class="block px-3 py-1.5 text-sm rounded-lg {{ request()->routeIs('proyecto.lotes.*') ? 'text-teal-400 font-medium' : 'text-slate-400 hover:text-slate-200' }}">Mapa de Lotes</a>
                            <a href="{{ route('proyecto.clientes.index', $p->slug) }}" class="block px-3 py-1.5 text-sm rounded-lg {{ request()->routeIs('proyecto.clientes.*') ? 'text-teal-400 font-medium' : 'text-slate-400 hover:text-slate-200' }}">Clientes y Ventas</a>
                            <a href="{{ route('proyecto.cobranza', $p->slug) }}" class="block px-3 py-1.5 text-sm rounded-lg {{ request()->routeIs('proyecto.cobranza') ? 'text-teal-400 font-medium' : 'text-slate-400 hover:text-slate-200' }}">Cobranza</a>
                            <a href="{{ route('proyecto.ingresos.index', $p->slug) }}" class="block px-3 py-1.5 text-sm rounded-lg {{ request()->routeIs('proyecto.ingresos.*') ? 'text-teal-400 font-medium' : 'text-slate-400 hover:text-slate-200' }}">Ingresos</a>
                            <a href="{{ route('proyecto.egresos.index', $p->slug) }}" class="block px-3 py-1.5 text-sm rounded-lg {{ request()->routeIs('proyecto.egresos.*') ? 'text-teal-400 font-medium' : 'text-slate-400 hover:text-slate-200' }}">Egresos</a>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Módulos Globales -->
        <div>
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Módulos</p>
            <div class="space-y-1">
                @can('ver-caja-general')
                <a href="#" onclick="alert('Módulo de Caja General en construcción. ¡Estará disponible en la siguiente fase!'); return false;" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Caja General
                    <span class="ml-auto text-[10px] font-bold bg-slate-700 px-2 py-0.5 rounded-full text-slate-300">Pronto</span>
                </a>
                @endcan
                
                @can('ver-colaboradores')
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Colaboradores
                </a>
                @endcan

                @can('ver-leads')
                <a href="#" onclick="alert('Módulo de Marketing CRM en construcción. ¡Estará disponible en la siguiente fase!'); return false;" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    Leads / Marketing
                    <span class="ml-auto text-[10px] font-bold bg-slate-700 px-2 py-0.5 rounded-full text-slate-300">Pronto</span>
                </a>
                @endcan
            </div>
        </div>

        <!-- Administración -->
        @if(auth()->user()->hasRole('dueño'))
        <div>
            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Admin</p>
            <div class="space-y-1">
                <a href="{{ route('admin.proyectos.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.proyectos.*') ? 'bg-slate-800 text-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Proyectos
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white' : '' }}">
                    <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Usuarios
                </a>
            </div>
        </div>
        @endif
    </nav>
</aside>
