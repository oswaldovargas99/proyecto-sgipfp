<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        [x-cloak]{ display:none !important; }

        /* Fondo con movimiento sutil */
        #wallpaper{
            background-attachment: fixed;
            will-change: transform, opacity;
            animation: kb 22s ease-in-out infinite alternate;
        }
        @keyframes kb{
            0%   { transform: scale(1.03) translateY(0); }
            100% { transform: scale(1.08) translateY(-1%); }
        }

        /* Botón con gradiente institucional (match con el Modal) */
        .btn-gradient{
            background: linear-gradient(90deg, #4f46e5, #3b82f6, #4f46e5); /* indigo-600 -> blue-500 */
            background-size: 200% 100%;
            transition: background-position .6s ease, transform .2s ease, box-shadow .2s ease;
            box-shadow: 0 6px 20px rgba(79,70,229,.22);
        }
        .btn-gradient:hover{ background-position: 100% 0; transform: translateY(-1px); box-shadow: 0 10px 24px rgba(59,130,246,.25); }
        .btn-gradient:active{ transform: translateY(0); }

        /* Logo */
        #login-logo { width: 150px; height: auto; }
    </style>

    <div class="relative min-h-screen w-full overflow-hidden"
         x-data="{ show:false, privacy:false }"
         x-init="setTimeout(() => show = true, 120)">

        
        <div id="wallpaper"
             class="absolute inset-0 -z-10 bg-cover bg-center bg-no-repeat transition-opacity duration-700"
             style="background-image:url('<?php echo e(asset('images/login/cgipv04.jpg')); ?>')"></div>

        
        <div class="absolute inset-0 -z-10 bg-black/50 backdrop-blur-[1px]"></div>

        
        <?php if(session('success')): ?>
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 4200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-emerald-600 text-white px-4 py-3 shadow-lg ring-1 ring-emerald-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 12.75 10.5 14.25 15 9.75 16.5 11.25 10.5 17.25 7.5 14.25 9 12.75Z"/>
                    </svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Éxito</div>
                        <div><?php echo e(session('success')); ?></div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('status')): ?>
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 4200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-indigo-600 text-white px-4 py-3 shadow-lg ring-1 ring-indigo-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Z"/>
                    </svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Información</div>
                        <div><?php echo e(session('status')); ?></div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 5200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-rose-600 text-white px-4 py-3 shadow-lg ring-1 ring-rose-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M11 7h2v6h-2V7Zm0 8h2v2h-2v-2Zm1-13C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Z"/>
                    </svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Error</div>
                        <div><?php echo e(session('error')); ?></div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 6000)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-amber-600 text-white px-4 py-3 shadow-lg ring-1 ring-amber-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M1 21h22L12 2 1 21Zm12-3h-2v-2h2v2Zm0-4h-2v-4h2v4Z"/>
                    </svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Hay errores en el formulario</div>
                        <div>Revisa los campos marcados (<?php echo e($errors->count()); ?>).</div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        <?php endif; ?>
        

        
        <div class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-4 py-8">
            <div class="w-full max-w-md">
                
                <div x-bind:class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'"
                     class="rounded-2xl border border-slate-200 bg-white/95 shadow-2xl transition-all duration-500 ease-out overflow-hidden">

                    
                    <div class="bg-gradient-to-r from-indigo-600 to-blue-500 px-6 pt-6 pb-4 text-center">
                        <img id="login-logo" src="<?php echo e(asset('images/login/logo_cgipv01.png')); ?>" alt="Logo CGIPV"
                             class="mx-auto mb-3 rounded-full bg-white/10 p-2 ring-1 ring-white/20 object-contain" />
                        <h1 class="text-white text-lg sm:text-xl font-semibold leading-snug drop-shadow">
                            Programa de Fortalecimiento del<br class="hidden sm:block"> Posgrado (PFP)
                        </h1>
                    </div>

                    
                    <div class="px-6 pt-5 pb-6 space-y-4">
                        
                        <?php if($errors->any()): ?>
                            <div 
                                x-data="{ show:true }" 
                                x-init="setTimeout(()=> show=false, 5000)" 
                                x-show="show"
                                x-transition.opacity.duration.500ms
                                x-cloak
                                class="rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-sm text-red-700"
                                role="alert">
                                <div class="font-semibold mb-1">No fue posible iniciar sesión</div>
                                <ul class="list-disc pl-5 space-y-0.5">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-3.5" novalidate>
                            <?php echo csrf_field(); ?>

                            
                            <div class="space-y-1">
                                <label for="email" class="text-sm font-medium text-slate-700">Correo electrónico</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-3 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5L4 8V6l8 5 8-5Z"/>
                                        </svg>
                                    </span>
                                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autofocus
                                           class="w-full rounded-lg pl-9 pr-3 py-2.5 border <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php else: ?> border-slate-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                  bg-white placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 shadow-[0_1px_0_0_rgba(17,24,39,.04)]"
                                           placeholder="admin@udg.mx" autocomplete="username">
                                </div>
                            </div>

                            
                            <div class="space-y-1">
                                <label for="password" class="text-sm font-medium text-slate-700">Contraseña</label>
                                <div class="relative" x-data="{ visible:false }">
                                    <span class="absolute inset-y-0 left-3 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 1a5 5 0 0 0-5 5v3H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V10a1 1 0 0 0-1-1h-2V6a5 5 0 0 0-5-5Zm-3 8V6a3 3 0 1 1 6 0v3Z"/>
                                        </svg>
                                    </span>

                                    <input id="password" name="password" :type="visible ? 'text' : 'password'" required
                                           class="w-full rounded-lg pl-9 pr-10 py-2.5 border <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php else: ?> border-slate-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                  bg-white placeholder-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 shadow-[0_1px_0_0_rgba(17,24,39,.04)]"
                                           placeholder="••••••••" autocomplete="current-password">

                                    <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-indigo-700 focus:outline-none"
                                            @click="visible = !visible" :aria-label="visible ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                                        
                                        <svg x-show="!visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 15.39 7.046 18 12 18c4.954 0 8.774-2.61 10.066-6a10.474 10.474 0 00-2.905-3.776M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        
                                        <svg x-show="visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M3 3l18 18" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" name="remember"
                                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    Mantener sesión activa
                                </label>
                                <?php if(Route::has('password.request')): ?>
                                    <a class="text-sm font-medium text-indigo-600 hover:text-indigo-700 underline underline-offset-4"
                                       href="<?php echo e(route('password.request')); ?>">
                                       ¿Olvidó su contraseña?
                                    </a>
                                <?php endif; ?>
                            </div>

                            
                            <div class="flex justify-center mt-4">
                                <style>
                                    .btn-login { width: 280px; height: 45px; }
                                </style>
                                <button type="submit" class="btn-login btn-gradient text-white rounded-md">
                                    Iniciar sesión
                                </button>
                            </div>

                            
                            <div class="mt-2 text-center">
                                <button type="button"
                                        class="text-[14px] text-slate-700 underline underline-offset-4 hover:text-indigo-700 transition-colors"
                                        @click="privacy = true" aria-haspopup="dialog" aria-controls="privacy-modal">
                                    Aviso de Privacidad
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                
                <div class="mt-4 text-center text-[11px] text-white/90">
                    Universidad de Guadalajara · CGIPV · <?php echo e(now()->year); ?>

                </div>
            </div>
        </div>

        
        <div x-cloak x-show="privacy" x-transition.opacity
            x-trap.noscroll="privacy"
            @keydown.escape.window="privacy = false"
            class="fixed inset-0 z-[10000] flex items-center justify-center p-4 sm:p-6">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="privacy = false" aria-hidden="true"></div>
            <div class="relative w-full max-w-2xl rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between bg-gradient-to-r from-indigo-600 to-blue-500 px-6 py-4">
                    <h2 class="text-base sm:text-lg font-semibold text-white tracking-wide">
                        Aviso de Privacidad
                    </h2>
                    <button type="button" class="rounded-md p-1 text-white/80 hover:text-white transition"
                            @click="privacy = false" aria-label="Cerrar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="m13.41 12 4.3-4.29-1.42-1.42L12 10.59 7.71 6.29 6.29 7.71 10.59 12l-4.3 4.29 1.42 1.42L12 13.41l4.29 4.3 1.42-1.42Z"/>
                        </svg>
                    </button>
                </div>
                <div class="max-h-[70vh] overflow-y-auto px-6 py-5 text-[15px] leading-relaxed text-gray-700 text-justify space-y-4">
                    <p>
                        La <strong>Universidad de Guadalajara (UdeG)</strong>, con domicilio en Avenida Juárez 976, colonia Centro, código postal 44100, en Guadalajara, Jalisco,
                        hace de su conocimiento que se considerará como información confidencial aquella que se encuentre contemplada en los artículos 3, fracciones IX y X de la LPDPPSOEJM;
                        21 de la LTAIPEJM; Lineamientos Cuadragésimo Octavo y Cuadragésimo Noveno de los Lineamientos de Clasificación; Lineamientos Décimo Sexto, Décimo Séptimo y Quincuagésimo Octavo
                        de los Lineamientos de Protección, así como aquellos datos de una persona física identificada o identificable y la inherente a las personas jurídicas,
                        los cuales podrán ser sometidos a tratamiento y serán única y exclusivamente utilizados para los fines que fueron proporcionados, de acuerdo con las finalidades y atribuciones
                        establecidas en los artículos 1, 5 y 6 de la Ley Orgánica, así como 2 y 3 del Estatuto General, ambas legislaciones de la UdeG, de igual forma, para la prestación de los servicios
                        que la misma ofrece conforme a las facultades y prerrogativas de la entidad universitaria correspondiente y estarán a resguardo y protección de la misma.
                    </p>

                    <div class="border-l-4 border-indigo-500 pl-4 bg-indigo-50 py-2 rounded">
                        <p class="text-gray-800">
                            Puede consultar el <strong>Aviso de Privacidad Integral</strong> en la siguiente página web:
                        </p>
                        <a href="http://www.transparencia.udg.mx/aviso-confidencialidad-integral"
                           target="_blank"
                           class="block mt-1 text-indigo-600 font-semibold underline hover:text-indigo-800 transition-colors flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13.828 10.172a4 4 0 015.656 0l.707.707a4 4 0 010 5.657l-3.536 3.536a4 4 0 01-5.657 0l-.707-.707M10.172 13.828a4 4 0 010-5.656l3.536-3.536a4 4 0 015.657 0l.707.707" />
                            </svg>
                            http://www.transparencia.udg.mx/aviso-confidencialidad-integral
                        </a>
                    </div>
                </div>
                <div class="flex items-center justify-end border-t border-slate-200 bg-gray-50 px-5 py-3">
                    <button type="button"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 shadow-sm transition-all duration-200"
                            @click="privacy = false">
                        Entendido
                    </button>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('alpine:init', () => {
                // espacio para inicializaciones futuras si lo requieres
            });
        </script>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\proyecto-pfp_b\resources\views/auth/login.blade.php ENDPATH**/ ?>