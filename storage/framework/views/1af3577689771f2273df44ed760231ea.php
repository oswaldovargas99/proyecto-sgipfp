<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="mt-6 sm:mt-24 text-xl font-semibold text-gray-800 leading-tight">
            Estadísticas Generales
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white rounded-3xl border shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800">
                        Programas de Posgrado por Centro Universitario
                    </h3>
                    <p class="text-gray-500 text-sm">
                        Centros con programas: <strong><?php echo e($totalCentros); ?></strong>
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 text-blue-700 px-3 py-1 text-xs ring-1 ring-blue-200">
                    Total programas: <strong class="ml-1" id="badgeTotal"><?php echo e($totalProgramas); ?></strong>
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Tarjeta de gráfica compacta con toggles -->
                <div class="relative rounded-2xl border bg-white/80 p-4 sm:p-6">
                    <div class="relative w-[240px] h-[240px] sm:w-[280px] sm:h-[280px] mx-auto">
                        <canvas id="posgradosToggleChart"></canvas>

                        <!-- Contador central dinámico -->
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="text-center leading-tight">
                                <div id="chartCenterValue" class="text-3xl font-extrabold text-gray-800"><?php echo e($totalProgramas); ?></div>
                                <div class="text-[10px] uppercase tracking-wider text-gray-500">Programas</div>
                            </div>
                        </div>
                    </div>

                    <!-- Leyenda con interruptores (habilitar/deshabilitar segmentos) -->
                    <div id="legendToggles" class="mt-5 flex flex-wrap gap-2 max-h-28 overflow-y-auto pr-1">
                        <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="inline-flex items-center gap-2 rounded-full border px-2.5 py-1 text-[11px] cursor-pointer select-none hover:bg-gray-50"
                                   style="border-color:#e5e7eb;">
                                <input type="checkbox" class="sr-only peer" data-index="<?php echo e($i); ?>" checked>
                                <span class="inline-block h-2.5 w-2.5 rounded-full ring-2 ring-transparent peer-checked:ring-transparent"
                                      style="background: var(--c<?php echo e($i); ?>);"></span>
                                <span class="text-gray-700"><?php echo e($row['label']); ?></span>
                                <span class="text-gray-500">(<?php echo e($row['value']); ?>)</span>
                                <span class="ml-1 inline-flex items-center rounded-full px-1.5 py-0.5 text-[10px] ring-1"
                                      style="color:#0f172a;border-color:#e5e7eb;">ON</span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <!-- Tabla minimalista (mismo diseño que te gustó) -->
                <div class="rounded-2xl border overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 uppercase tracking-wide">
                            <tr>
                                <th class="px-5 py-3 text-left">Centro Universitario</th>
                                <th class="px-5 py-3 text-right">Programas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-gray-800">
                            <?php $__empty_1 = true; $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-2.5">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-block h-2.5 w-2.5 rounded-full"
                                                  style="background: var(--c<?php echo e($loop->index); ?>);"></span>
                                            <span class="font-medium"><?php echo e($row['label']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-2.5 text-right">
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-blue-700 font-semibold">
                                            <?php echo e($row['value']); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="2" class="px-5 py-6 text-center text-gray-500">Sin datos</td></tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td class="px-5 py-2.5 text-right font-semibold text-gray-700">Total</td>
                                <td class="px-5 py-2.5 text-right font-extrabold text-gray-900"><?php echo e($totalProgramas); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const labels = <?php echo json_encode($chartLabels, 15, 512) ?>;
    const data   = <?php echo json_encode($chartData, 15, 512) ?>;
    if (!labels.length || !data.length || !data.some(v => v > 0)) return;

    // Paleta (recortada a la cantidad de centros)
    const palette = [
        '#2563eb','#f59e0b','#10b981','#ef4444','#8b5cf6',
        '#06b6d4','#84cc16','#f97316','#0ea5e9','#a855f7',
        '#3b82f6','#f43f5e'
    ];
    const colors = palette.slice(0, labels.length);

    // Inyectar variables CSS para los puntos de color de tabla/leyenda
    colors.forEach((c,i)=> document.documentElement.style.setProperty(`--c${i}`, c));

    const ctx = document.getElementById('posgradosToggleChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: data,
                backgroundColor: colors,
                borderColor: '#f8fafc',
                borderWidth: 2,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '62%',
            plugins: { legend: { display: false } },
            animation: { animateRotate: true, animateScale: true }
        }
    });

    const centerEl = document.getElementById('chartCenterValue');
    const badgeTotal = document.getElementById('badgeTotal');
    const toggles = Array.from(document.querySelectorAll('#legendToggles input[type="checkbox"][data-index]'));

    // Calcular el total visible (excluye los ocultos)
    function visibleTotal() {
        let sum = 0;
        data.forEach((v, i) => {
            if (chart.getDataVisibility(i)) sum += Number(v) || 0;
        });
        return sum;
    }

    // Inicializar “ON/OFF” visual en cada chip
    function setChipState(labelEl, checked) {
        const badge = labelEl.querySelector('span:last-child');
        if (!badge) return;
        if (checked) {
            badge.textContent = 'ON';
            badge.style.backgroundColor = 'transparent';
            badge.style.color = '#0f172a';
            badge.style.borderColor = '#e5e7eb';
        } else {
            badge.textContent = 'OFF';
            badge.style.backgroundColor = '#fee2e2';
            badge.style.color = '#991b1b';
            badge.style.borderColor = '#fecaca';
        }
    }

    // Configurar listeners para mostrar/ocultar segmentos
    toggles.forEach(cb => {
        const idx = Number(cb.dataset.index);
        const labelEl = cb.closest('label');

        // Estado inicial
        setChipState(labelEl, cb.checked);

        cb.addEventListener('change', () => {
            // Chart.js v3+: toggle por índice de dato (primer dataset)
            chart.toggleDataVisibility(idx);
            chart.update();

            // Actualizar contador central y badge superior
            const totalVis = visibleTotal();
            centerEl.textContent = totalVis;
            badgeTotal.textContent = totalVis;

            // Actualizar apariencia del chip
            setChipState(labelEl, cb.checked);
        });
    });

    // Hover sobre la gráfica: mostrar valor del segmento si está visible
    document.getElementById('posgradosToggleChart').addEventListener('mousemove', () => {
        const act = chart.getActiveElements();
        if (act && act.length) {
            const i = act[0].index;
            if (chart.getDataVisibility(i)) {
                centerEl.textContent = data[i];
                return;
            }
        }
        centerEl.textContent = visibleTotal();
    });

    document.getElementById('posgradosToggleChart').addEventListener('mouseleave', () => {
        centerEl.textContent = visibleTotal();
    });
})();
</script>
<?php /**PATH C:\xampp\htdocs\proyecto-pfp_b\resources\views/administrador/estadisticas/dashboard.blade.php ENDPATH**/ ?>