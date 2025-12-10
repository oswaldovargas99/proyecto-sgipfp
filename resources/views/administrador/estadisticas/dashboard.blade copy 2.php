<x-app-layout>
    <x-slot name="header">
        <h2 class="mt-6 sm:mt-24 text-xl font-semibold text-gray-800 leading-tight">
            Estadísticas Generales
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white rounded-3xl border shadow-sm p-8">
            <h3 class="text-2xl font-semibold text-center text-gray-800 mb-2">
                Programas de Posgrado por Centro Universitario
            </h3>
            <p class="text-center text-gray-500 mb-8">
                <span class="mr-2">Centros con programas: <strong>{{ $totalCentros }}</strong></span> |
                <span class="ml-2">Total de programas: <strong>{{ $totalProgramas }}</strong></span>
            </p>

            {{-- Gráfica Doughnut con contador centrado --}}
            <div class="relative mx-auto" style="max-width: 880px;">
                <div class="relative flex justify-center items-center mx-auto"
                     style="height: 420px;">
                    <canvas id="posgradosPorCentroChart"></canvas>

                    {{-- Contador central (sin plugins) --}}
                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-4xl font-extrabold text-gray-800">{{ $totalProgramas }}</div>
                            <div class="text-xs uppercase tracking-wider text-gray-500">Programas</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla limpia solo con número de programas por centro --}}
            <div class="overflow-x-auto mt-10">
                <table class="min-w-full border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                    <thead class="bg-gradient-to-r from-blue-700 to-indigo-600 text-white text-sm uppercase tracking-wide">
                        <tr>
                            <th class="px-6 py-3 text-left">Centro Universitario</th>
                            <th class="px-6 py-3 text-center">Número de Programas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse($series as $row)
                            <tr class="hover:bg-blue-50/60 transition">
                                <td class="px-6 py-3 font-medium">{{ $row['label'] }}</td>
                                <td class="px-6 py-3 text-center font-semibold text-blue-700">
                                    {{ $row['value'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-6 py-6 text-center text-gray-500">Sin datos</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-50 font-semibold text-gray-700">
                        <tr>
                            <td class="px-6 py-3 text-right">Total:</td>
                            <td class="px-6 py-3 text-center">{{ $totalProgramas }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

{{-- Chart.js (una sola vez) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const labels = @json($chartLabels);
    const data   = @json($chartData);

    if (!labels.length || !data.length || !data.some(v => v > 0)) return;

    // Paleta moderna (más tonos, se recorta al tamaño)
    const colors = [
        '#2563eb','#f59e0b','#10b981','#ef4444','#8b5cf6',
        '#f97316','#06b6d4','#22c55e','#d946ef','#eab308',
        '#3b82f6','#f43f5e','#84cc16','#0ea5e9','#a855f7'
    ];

    const ctx = document.getElementById('posgradosPorCentroChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data,
                backgroundColor: colors.slice(0, labels.length),
                borderColor: '#f8fafc',       // borde claro para contraste
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',                  // grosor del anillo
            layout: { padding: 8 },
            animation: { animateRotate: true, animateScale: true },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 10, padding: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const total = data.reduce((a,b)=>a+b,0) || 1;
                            const val   = ctx.parsed || 0;
                            const pct   = ((val / total) * 100).toFixed(1);
                            return `${ctx.label}: ${val} (${pct}%)`;
                        }
                    }
                },
                title: { display: false }
            }
        }
    });
})();
</script>
