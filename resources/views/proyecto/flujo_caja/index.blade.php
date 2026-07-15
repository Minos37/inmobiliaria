<x-app-layout>
    @section('title', 'Flujo de Caja - ' . $proyecto->nombre)

    <div class="mb-6">
        <div class="flex justify-between items-end mb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Flujo de Caja</h2>
                <p class="text-gray-500 text-sm mt-1">Balance financiero y consolidado de {{ $proyecto->nombre }}</p>
            </div>
            <div>
                <form action="{{ route('proyecto.flujo-caja', $proyecto->slug) }}" method="GET" class="flex gap-2 items-center">
                    <input type="month" name="mes" value="{{ $mes }}" class="rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 text-sm" onchange="this.form.submit()">
                    <a href="{{ route('flujo-caja.pdf', [$proyecto->slug, 'mes' => $mes]) }}" target="_blank" class="px-4 py-2 bg-gray-800 text-white rounded-lg shadow-sm hover:bg-gray-700 font-medium text-sm transition-colors">
                        Exportar PDF
                    </a>
                </form>
            </div>
        </div>

        <!-- Indicadores del Mes -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
                <span class="text-sm font-semibold text-gray-500 mb-2">Ingresos (Mes)</span>
                <span class="text-3xl font-bold text-green-500">$ {{ number_format($ingresosMes, 2) }}</span>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
                <span class="text-sm font-semibold text-gray-500 mb-2">Egresos (Mes)</span>
                <span class="text-3xl font-bold text-red-500">$ {{ number_format($egresosMes, 2) }}</span>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border {{ $balanceMes >= 0 ? 'border-green-100 bg-green-50/30' : 'border-red-100 bg-red-50/30' }} flex flex-col hover:shadow-md transition-shadow">
                <span class="text-sm font-semibold text-gray-500 mb-2">Balance (Mes)</span>
                <span class="text-3xl font-bold {{ $balanceMes >= 0 ? 'text-green-600' : 'text-red-600' }}">$ {{ number_format($balanceMes, 2) }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Indicadores Acumulados -->
            <div class="bg-slate-800 rounded-2xl p-6 shadow-sm text-white">
                <h3 class="text-lg font-semibold text-slate-200 mb-4 border-b border-slate-700 pb-2">Acumulado Histórico del Proyecto</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Total Ingresos:</span>
                        <span class="text-xl font-bold text-green-400">$ {{ number_format($totalIngresos, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Total Egresos:</span>
                        <span class="text-xl font-bold text-red-400">$ {{ number_format($totalEgresos, 2) }}</span>
                    </div>
                    <div class="pt-4 border-t border-slate-700 flex justify-between items-center">
                        <span class="text-slate-200 font-semibold">Balance Total:</span>
                        <span class="text-2xl font-bold {{ $balanceTotal >= 0 ? 'text-white' : 'text-red-400' }}">$ {{ number_format($balanceTotal, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Gráfico Evolutivo -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Evolución últimos 6 meses</h3>
                <div class="relative h-48 w-full">
                    <canvas id="flujoChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabla resumen -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-semibold text-gray-800">Detalle Consolidado de los últimos 6 meses</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Mes</th>
                            <th class="px-6 py-4 text-right">Ingresos</th>
                            <th class="px-6 py-4 text-right">Egresos</th>
                            <th class="px-6 py-4 text-right">Rentabilidad</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($historico as $h)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-800 capitalize">{{ $h['mes'] }}</td>
                            <td class="px-6 py-4 text-right text-green-600 font-medium">$ {{ number_format($h['ingresos'], 2) }}</td>
                            <td class="px-6 py-4 text-right text-red-500 font-medium">$ {{ number_format($h['egresos'], 2) }}</td>
                            @php $rentabilidad = $h['ingresos'] - $h['egresos']; @endphp
                            <td class="px-6 py-4 text-right font-bold {{ $rentabilidad >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                $ {{ number_format($rentabilidad, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('flujoChart').getContext('2d');
            const dataHistorico = @json(array_reverse($historico)); // Invertir para que cronológicamente vaya de izq a der

            const labels = dataHistorico.map(d => d.mes);
            const ingresos = dataHistorico.map(d => d.ingresos);
            const egresos = dataHistorico.map(d => d.egresos);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Ingresos',
                            data: ingresos,
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Egresos',
                            data: egresos,
                            backgroundColor: '#ef4444',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        });
    </script>
</x-app-layout>
