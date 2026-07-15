<x-app-layout>
    @section('title', 'Dashboard: ' . $proyecto->nombre)

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $proyecto->nombre }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $proyecto->distrito }}, {{ $proyecto->ubicacion }}</p>
        </div>
        <div>
            <a href="{{ route('proyecto.lotes.index', $proyecto->slug) }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-teal-500 text-white rounded-lg shadow-sm hover:from-blue-500 hover:to-teal-400 font-medium">
                Ver Mapa de Lotes
            </a>
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
            <span class="text-sm font-semibold text-gray-500 mb-2">Total Lotes</span>
            <span class="text-3xl font-bold text-gray-800">{{ $totalLotes }}</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
            <span class="text-sm font-semibold text-gray-500 mb-2">Lotes Vendidos</span>
            <span class="text-3xl font-bold text-teal-600">{{ $lotesVendidos }}</span>
            <span class="text-xs text-gray-400 mt-1">{{ $totalLotes > 0 ? round(($lotesVendidos/$totalLotes)*100, 1) : 0 }}% de ocupación</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
            <span class="text-sm font-semibold text-gray-500 mb-2">Lotes Disponibles</span>
            <span class="text-3xl font-bold text-blue-500">{{ $lotesDisponibles }}</span>
        </div>
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col hover:shadow-md transition-shadow">
            <span class="text-sm font-semibold text-gray-500 mb-2">Ingresos del Mes</span>
            <span class="text-3xl font-bold text-green-500">$ {{ number_format($ingresosMes, 2) }}</span>
        </div>
    </div>

    <!-- Gráficos (Chart.js placeholder) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Estado de Ventas</h3>
            <div class="relative h-64 w-full">
                <canvas id="ventasChart"></canvas>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Ingresos vs Egresos (Últimos 6 meses)</h3>
            <div class="relative h-64 w-full">
                <canvas id="finanzasChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Chart de Ventas
            const ctxVentas = document.getElementById('ventasChart').getContext('2d');
            new Chart(ctxVentas, {
                type: 'doughnut',
                data: {
                    labels: ['Vendidos', 'Disponibles', 'Reservados'],
                    datasets: [{
                        data: [{{ $lotesVendidos }}, {{ $lotesDisponibles }}, {{ $totalLotes - $lotesVendidos - $lotesDisponibles }}],
                        backgroundColor: ['#14b8a6', '#3b82f6', '#f59e0b'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '70%'
                }
            });

            // Chart de Finanzas
            const ctxFinanzas = document.getElementById('finanzasChart').getContext('2d');
            const dataHistorico = @json(array_reverse($historicoFinanzas));
            
            new Chart(ctxFinanzas, {
                type: 'bar',
                data: {
                    labels: dataHistorico.map(d => d.mes),
                    datasets: [
                        {
                            label: 'Ingresos',
                            data: dataHistorico.map(d => d.ingresos),
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Egresos',
                            data: dataHistorico.map(d => d.egresos),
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
