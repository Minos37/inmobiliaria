<x-app-layout>
    @section('title', 'Dashboard General')

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Panel de Control General</h2>
        <p class="text-gray-500 text-sm mt-1">Resumen de operaciones en todos los proyectos activos</p>
    </div>

    <!-- Tarjetas de KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center opacity-50"><svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 relative z-10">Proyectos Activos</span>
            <span class="text-3xl font-black text-gray-800 relative z-10">{{ $totalProyectos }}</span>
        </div>
        
        <a href="{{ route('global.clientes') }}" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow relative overflow-hidden block">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-teal-50 rounded-full flex items-center justify-center opacity-50"><svg class="w-8 h-8 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 relative z-10">Total Clientes</span>
            <span class="text-3xl font-black text-gray-800 relative z-10">{{ $totalClientes }}</span>
        </a>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-green-50 rounded-full flex items-center justify-center opacity-50"><svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 relative z-10">Ingresos Globales</span>
            <span class="text-2xl font-black text-green-600 relative z-10">$ {{ number_format($ingresosTotal, 2) }}</span>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-red-50 rounded-full flex items-center justify-center opacity-50"><svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 relative z-10">Egresos Globales</span>
            <span class="text-2xl font-black text-red-500 relative z-10">$ {{ number_format($egresosTotal, 2) }}</span>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center opacity-50"><svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg></div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 relative z-10">Flujo Neto</span>
            <span class="text-2xl font-black {{ $flujoCaja >= 0 ? 'text-indigo-600' : 'text-red-600' }} relative z-10">$ {{ number_format($flujoCaja, 2) }}</span>
        </div>
    </div>

    <!-- Lista Rápida de Proyectos -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Tus Proyectos</h3>
        </div>
        <div class="p-0">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Proyecto</th>
                        <th class="px-6 py-4 text-center">Lotes</th>
                        <th class="px-6 py-4 text-center">Clientes</th>
                        <th class="px-6 py-4 text-center">Progreso</th>
                        <th class="px-6 py-4 text-center">Acceso</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($proyectos as $proyecto)
                    @php
                        $ptLotes = $proyecto->lotes()->count();
                        $ptVendidos = $proyecto->lotes()->where('estado', 'Vendido')->count();
                        $porcentaje = $ptLotes > 0 ? round(($ptVendidos / $ptLotes) * 100) : 0;
                        $ptClientes = $proyecto->clientes()->count();
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-800 flex items-center">
                            <span class="w-3 h-3 rounded-full mr-3" style="background-color: {{ $proyecto->color }}"></span>
                            {{ $proyecto->nombre }}
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-600">
                            {{ $ptVendidos }} / {{ $ptLotes }}
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-gray-600">
                            {{ $ptClientes }}
                        </td>
                        <td class="px-6 py-4 w-48">
                            <div class="flex items-center gap-2">
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-teal-400 h-2 rounded-full" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <span class="text-xs font-bold text-gray-500 w-8">{{ $porcentaje }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('proyecto.dashboard', $proyecto->slug) }}" class="inline-flex items-center justify-center px-4 py-1.5 text-xs font-medium bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors">
                                Ingresar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @if($proyectos->isEmpty())
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 bg-gray-50">
                            No tienes proyectos asignados.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
