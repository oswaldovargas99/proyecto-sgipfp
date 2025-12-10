<!-- resources/views/usuario/informes/form.blade.php -->
<?php
    $informe           = $informe ?? null;
    $categoriasMejora  = $categoriasMejora  ?? collect();
    $tiposBeneficiario = $tiposBeneficiario ?? collect();

    $selectedCategoria = old('categoria_mejora_id', $informe->categoria_mejora_id ?? '');
    $selectedCriterio  = old('criterio_snp_id',    $informe->criterio_snp_id    ?? '');
    $selectedTipoBen   = old('tipo_beneficiario_id', $informe->tipo_beneficiario_id ?? '');
?>

<div class="rounded-2xl border bg-white shadow-sm">
    <div x-data="{ a1:true, a2:true }" class="space-y-4 p-4">

        
        <section class="rounded-xl border bg-white overflow-hidden">
            <button type="button"
                    class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50"
                    @click="a1 = !a1">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-200 flex items-center justify-center">
                        <!-- icono doc -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-4h6a2 2 0 0 0 2-2V2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-800">Datos del Informe</h3>
                        <p class="text-xs text-gray-500">Completa la información general.</p>
                    </div>
                </div>
                <svg x-show="!a1" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-0 transition-transform text-gray-500" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5"/></svg>
                <svg x-show="a1"  xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180 transition-transform text-gray-500" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5"/></svg>
            </button>

            <div x-show="a1" x-collapse class="p-5 border-t">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    
                    <div>
                        <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha <span class="text-red-500">*</span></label>
                        <input type="date" id="fecha" name="fecha"
                               value="<?php echo e(old('fecha', optional($informe)->fecha ? \Illuminate\Support\Carbon::parse($informe->fecha)->format('Y-m-d') : '')); ?>"
                               class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                      focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                      <?php $__errorArgs = ['fecha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               required>
                        <?php $__errorArgs = ['fecha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="tipo_beneficiario_id" class="block text-sm font-medium text-gray-700">Tipo de Beneficiario</label>
                        <select name="tipo_beneficiario_id" id="tipo_beneficiario_id"
                                class="w-full rounded-lg border-gray-300 bg-white py-2 pl-3 pr-8 text-sm
                                       focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                       <?php $__errorArgs = ['tipo_beneficiario_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <option value="">-- Selecciona --</option>
                            <?php $__currentLoopData = $tiposBeneficiario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($tb->id); ?>" <?php if($selectedTipoBen == $tb->id): echo 'selected'; endif; ?>><?php echo e($tb->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['tipo_beneficiario_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="categoria_mejora_id" class="block text-sm font-medium text-gray-700">Categoría Mejora <span class="text-red-500">*</span></label>
                        <select name="categoria_mejora_id" id="categoria_mejora_id"
                                class="w-full rounded-lg border-gray-300 bg-white py-2 pl-3 pr-8 text-sm
                                       focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                       <?php $__errorArgs = ['categoria_mejora_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required>
                            <option value="">-- Selecciona --</option>
                            <?php $__currentLoopData = $categoriasMejora; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cat->id); ?>" <?php if($selectedCategoria == $cat->id): echo 'selected'; endif; ?>><?php echo e($cat->nombre); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['categoria_mejora_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="criterio_snp_id" class="block text-sm font-medium text-gray-700">Criterio SNP <span class="text-red-500">*</span></label>
                        <select name="criterio_snp_id" id="criterio_snp_id"
                                class="w-full rounded-lg border-gray-300 bg-white py-2 pl-3 pr-8 text-sm
                                       focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                       <?php $__errorArgs = ['criterio_snp_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required>
                            <option value="">
                                <?php echo e($selectedCategoria ? '— Cargando… —' : '— Selecciona una categoría —'); ?>

                            </option>
                        </select>
                        <?php $__errorArgs = ['criterio_snp_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="numero_beneficiario" class="block text-sm font-medium text-gray-700">Número de Beneficiarios</label>
                        <input type="number" id="numero_beneficiario" name="numero_beneficiario"
                               value="<?php echo e(old('numero_beneficiario', $informe->numero_beneficiario ?? '')); ?>"
                               class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                      focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                      <?php $__errorArgs = ['numero_beneficiario'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               min="0">
                        <?php $__errorArgs = ['numero_beneficiario'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="monto_destinado" class="block text-sm font-medium text-gray-700">Monto Destinado</label>
                        <input type="number" step="0.01" id="monto_destinado" name="monto_destinado"
                               value="<?php echo e(old('monto_destinado', $informe->monto_destinado ?? '')); ?>"
                               class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                      focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                      <?php $__errorArgs = ['monto_destinado'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               min="0">
                        <?php $__errorArgs = ['monto_destinado'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                </div>
            </div>
        </section>

        
        <section class="rounded-xl border bg-white overflow-hidden">
            <button type="button"
                    class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-gray-50"
                    @click="a2 = !a2">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-gray-100 text-gray-700 ring-1 ring-inset ring-gray-200 flex items-center justify-center">
                        <!-- icono texto -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16v2H4zm0 6h10v2H4zm0 6h16v2H4z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-800">Contenido del Informe</h3>
                        <p class="text-xs text-gray-500">Describe impactos, conceptos y actividades.</p>
                    </div>
                </div>
                <svg x-show="!a2" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-0 transition-transform text-gray-500" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5"/></svg>
                <svg x-show="a2"  xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180 transition-transform text-gray-500" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5"/></svg>
            </button>

            <div x-show="a2" x-collapse class="p-5 border-t">
                <div class="grid grid-cols-1 gap-6">

                    
                    <div>
                        <label for="impacto_academico" class="block text-sm font-medium text-gray-700">Impacto Académico <span class="text-red-500">*</span></label>
                        <textarea id="impacto_academico" name="impacto_academico" rows="3" maxlength="1000" required
                                  class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                         focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                         <?php $__errorArgs = ['impacto_academico'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('impacto_academico', $informe->impacto_academico ?? '')); ?></textarea>
                        <p id="count_impacto_academico" class="mt-1 text-right text-xs text-gray-500">0 / 1000 caracteres</p>
                        <?php $__errorArgs = ['impacto_academico'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="concepto_gasto" class="block text-sm font-medium text-gray-700">Concepto de Gasto <span class="text-red-500">*</span></label>
                        <textarea id="concepto_gasto" name="concepto_gasto" rows="3" maxlength="1000" required
                                  class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                         focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                         <?php $__errorArgs = ['concepto_gasto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('concepto_gasto', $informe->concepto_gasto ?? '')); ?></textarea>
                        <p id="count_concepto_gasto" class="mt-1 text-right text-xs text-gray-500">0 / 1000 caracteres</p>
                        <?php $__errorArgs = ['concepto_gasto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="actividad_realizada" class="block text-sm font-medium text-gray-700">Actividad Realizada <span class="text-red-500">*</span></label>
                        <textarea id="actividad_realizada" name="actividad_realizada" rows="3" maxlength="1000" required
                                  class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                         focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                         <?php $__errorArgs = ['actividad_realizada'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('actividad_realizada', $informe->actividad_realizada ?? '')); ?></textarea>
                        <p id="count_actividad_realizada" class="mt-1 text-right text-xs text-gray-500">0 / 1000 caracteres</p>
                        <?php $__errorArgs = ['actividad_realizada'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div>
                        <label for="comentarios" class="block text-sm font-medium text-gray-700">Comentarios</label>
                        <textarea id="comentarios" name="comentarios" rows="3" maxlength="500"
                                  class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm
                                         focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500
                                         <?php $__errorArgs = ['comentarios'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> !border-red-500 !ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('comentarios', $informe->comentarios ?? '')); ?></textarea>
                        <p id="count_comentarios" class="mt-1 text-right text-xs text-gray-500">0 / 500 caracteres</p>
                        <?php $__errorArgs = ['comentarios'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                </div>
            </div>
        </section>

        
        <div class="pt-2 flex items-center justify-end">
            <?php $isUpdate = isset($informe) && $informe?->exists; ?>
            <button type="submit"
                class="inline-flex items-center rounded-md px-4 py-2 text-sm font-semibold text-white shadow-sm
                       focus:outline-none focus:ring-2 focus:ring-offset-1
                       <?php echo e($isUpdate
                           ? 'bg-green-600 hover:bg-green-700 focus:ring-green-500'
                           : 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500'); ?>">
                <?php echo e($isUpdate ? 'Actualizar' : 'Guardar'); ?>

            </button>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------- CASCADA --------
    const catSelect  = document.getElementById('categoria_mejora_id');
    const critSelect = document.getElementById('criterio_snp_id');

    const preselectedCategoria = <?php echo json_encode($selectedCategoria, 15, 512) ?>;
    const preselectedCriterio  = <?php echo json_encode($selectedCriterio, 15, 512) ?>;

    function setOptions(message) {
        critSelect.innerHTML = `<option value="">${message}</option>`;
    }

    function loadCriterios(categoriaId, preselect = null) {
        if (!categoriaId) { setOptions('— Selecciona una categoría —'); return; }
        setOptions('— Cargando… —');

        const base = `<?php echo e(url('/usuario/informes/categorias')); ?>`;
        const url  = `${base}/${categoriaId}/criterios`;

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
            .then(r => r.json())
            .then(data => {
                critSelect.innerHTML = '';
                if (!Array.isArray(data) || data.length === 0) {
                    setOptions('— Sin criterios para la categoría —');
                    return;
                }
                critSelect.insertAdjacentHTML('beforeend', `<option value="">-- Selecciona --</option>`);
                data.forEach(item => {
                    const text = (item.clave ? (item.clave + ' - ') : '') + item.nombre;
                    const selected = preselect && String(preselect) === String(item.id) ? 'selected' : '';
                    critSelect.insertAdjacentHTML('beforeend', `<option value="${item.id}" ${selected}>${text}</option>`);
                });
            })
            .catch(() => setOptions('— Error al cargar —'));
    }

    catSelect?.addEventListener('change', e => loadCriterios(e.target.value, null));
    if (preselectedCategoria) {
        loadCriterios(preselectedCategoria, preselectedCriterio);
    }

    // -------- CONTADORES -------- (manteniendo IDs y lógica original)
    const textareas = [
        { id: 'impacto_academico',   counter: 'count_impacto_academico' },
        { id: 'concepto_gasto',      counter: 'count_concepto_gasto' },
        { id: 'actividad_realizada', counter: 'count_actividad_realizada' },
        { id: 'comentarios',         counter: 'count_comentarios' },
    ];

    textareas.forEach(({ id, counter }) => {
        const textarea = document.getElementById(id);
        const output   = document.getElementById(counter);

        if (textarea && output) {
            const updateCount = () => {
                output.textContent = `${textarea.value.length} / ${textarea.maxLength} caracteres`;
            };
            textarea.addEventListener('input', updateCount);
            updateCount();
        }
    });
});
</script>
<?php /**PATH C:\xampp\htdocs\proyecto-pfp_b\resources\views/usuario/informes/form.blade.php ENDPATH**/ ?>