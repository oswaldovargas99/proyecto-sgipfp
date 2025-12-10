<!-- resources/views/administrador/estadisticas/dashboard.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="mt-6 sm:mt-24 text-xl font-semibold text-gray-800 leading-tight">
            Estadísticas Generales
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white rounded-3xl border shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800">
                        Programas de Posgrado por Centro Universitario
                    </h3>
                    <p class="text-gray-500 text-sm">
                        Centros con programas: <strong>{{ $totalCentros }}</strong>
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 text-blue-700 px-3 py-1 text-xs ring-1 ring-blue-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m2-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Total programas: <strong class="ml-1">{{ $totalProgramas }}</strong>
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Tarjeta de gráfica (compacta) -->
                <div class="relative rounded-2xl border bg-white/80 p-4 sm:p-6">
                    <!-- Badge flotante -->
                    <div class="absolute right-3 top-3 sm:right-4 sm:top-4 pointer-events-none">
                        <span class="inline-flex items-center rounded-xl bg-gray-900/90 text-white text-[10px] px-2 py-1 shadow">
                            {{ $totalProgramas }} tot.
                        </span>
                    </div>

                    <div class="relative w-[240px] h-[240px] sm:w-[280px] sm:h-[280px] mx-auto">
                        <canvas id="polarPosgradosChart"></canvas>
                    </div>

                    <!-- Leyenda tipo píldoras (scrollable si hay muchos) -->
                    <div class="mt-4 flex flex-wrap gap-2 max-h-24 overflow-y-auto pr-1">
                        @foreach($series as $i => $row)
                            <span class="inline-flex items-center gap-2 rounded-full border px-2.5 py-1 text-[11px]"
                                  style="border-color:#e5e7eb;">
                                <span class="inline-block h-2.5 w-2.5 rounded-full" style="background: var(--c{{ $i }});"></span>
                                <span class="text-gray-700">{{ $row['label'] }}</span>
                                <span class="text-gray-500">({{ $row['value'] }})</span>
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Tabla minimalista -->
                <div class="rounded-2xl border overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wide">
                            <tr>
                                <th class="px-5 py-3 text-left">Centro Universitario</th>
                                <th class="px-5 py-3 text-right">Programas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-800">
                            @forelse($series as $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-2.5">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block h-2.5 w-2.5 rounded-full"
                                                  style="background: var(--c{{ $loop->index }});"></span>
                                            <span class="font-medium">{{ $row['label'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-2.5 text-right">
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-blue-700 font-semibold">
                                            {{ $row['value'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="px-5 py-6 text-center text-gray-500">Sin datos</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td class="px-5 py-2.5 text-right font-semibold text-gray-700">Total</td>
                                <td class="px-5 py-2.5 text-right font-extrabold text-gray-900">{{ $totalProgramas }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const labels = @json($chartLabels);
    const data   = @json($chartData);
    if (!labels.length || !data.length || !data.some(v => v > 0)) return;

    // Paleta sobria con acentos modernos
    const palette = [
        '#2563eb','#f59e0b','#10b981','#ef4444','#8b5cf6',
        '#06b6d4','#84cc16','#f97316','#0ea5e9','#a855f7',
        '#3b82f6','#f43f5e'
    ];
    const colors = palette.slice(0, labels.length);
    colors.forEach((c,i)=> document.documentElement.style.setProperty(`--c${i}`, c));

    const ctx = document.getElementById('polarPosgradosChart').getContext('2d');
    new Chart(ctx, {
        type: 'polarArea',
        data: {
            labels,
            datasets: [{
                data,
                backgroundColor: colors.map(c => c + '22'), // fondo translúcido
                borderColor: colors,                         // borde sólido
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    grid: { color: '#e5e7eb55' },
                    angleLines: { color: '#e5e7eb66' },
                    ticks: { display: false }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${ctx.parsed} programa${ctx.parsed === 1 ? '' : 's'}`
                    }
                }
            },
            animation: { animateRotate: true, animateScale: true }
        }
    });
})();
</script>
