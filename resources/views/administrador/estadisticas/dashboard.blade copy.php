<x-app-layout>
    <x-slot name="header">
        <h2 class="mt-6 sm:mt-24 text-xl font-semibold text-gray-800 leading-tight">
            Estadísticas Generales
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white rounded-2xl border shadow-sm p-8">
            <h3 class="text-2xl font-semibold text-center text-gray-800 mb-2">
                Programas de Posgrado por Centro Universitario
            </h3>
            <p class="text-center text-gray-500 mb-6">
                Distribución total: <strong>{{ $totalProgramas ?? 0 }}</strong> programas en {{ $totalCentros ?? 0 }} centros universitarios.
            </p>

            {{-- Gráfica --}}
            <div class="relative flex justify-center items-center mb-10" style="height: 420px;">
                <canvas id="posgradosPorCentroChart"></canvas>
            </div>

            {{-- Tabla resumen --}}
            <div class="overflow-x-auto mt-6">
                <table class="min-w-full border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                    <thead class="bg-gradient-to-r from-blue-700 to-blue-500 text-white text-sm uppercase tracking-wide">
                        <tr>
                            <th class="px-6 py-3 text-left">Centro Universitario</th>
                            <th class="px-6 py-3 text-center">Número de Programas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @foreach($chartLabels as $index => $centro)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-3 font-medium">{{ $centro }}</td>
                                <td class="px-6 py-3 text-center font-semibold text-blue-700">
                                    {{ $chartData[$index] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold text-gray-700">
                        <tr>
                            <td class="px-6 py-3 text-right">Total general:</td>
                            <td class="px-6 py-3 text-center">{{ $totalProgramas ?? 0 }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- CDN de Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
(function () {
    const labels = @json($chartLabels ?? []);
    const data   = @json($chartData ?? []);

    if (!labels.length || !data.length) {
        console.warn('No hay datos disponibles para graficar');
        return;
    }

    const backgroundColors = [
        '#2563eb','#f59e0b','#10b981','#ef4444','#8b5cf6',
        '#f97316','#0ea5e9','#22c55e','#a855f7','#eab308'
    ];

    const ctx = document.getElementById('posgradosPorCentroChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: backgroundColors.slice(0, labels.length),
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { color: '#374151', boxWidth: 14 }
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const total = data.reduce((a,b)=>a+b,0) || 1;
                            const val = ctx.parsed || 0;
                            const pct = ((val / total) * 100).toFixed(1);
                            return `${ctx.label}: ${val} programa${val===1?'':'s'} (${pct}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'Distribución de Programas por Centro Universitario',
                    color: '#1f2937',
                    font: { size: 14, weight: 'bold' }
                }
            }
        }
    });
})();
</script>
