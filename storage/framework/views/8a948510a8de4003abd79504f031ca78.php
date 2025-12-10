
<nav class="relative"
     x-data="{ open: true }"
     x-init="$nextTick(()=>document.documentElement.style.setProperty('--sbw', open ? '18rem' : '5rem'))"
     x-effect="document.documentElement.style.setProperty('--sbw', open ? '18rem' : '5rem')">

    <style>
        :root{
            /* Paleta clara institucional */
            --udg-azul:      #003366;
            --udg-azul-600:  #0b3f73;
            --udg-azul-claro:#eaf2ff;   /* fondo activo azul claro */
            --udg-azul-hover:#edf2fb;   /* hover muy sutil */
            --udg-dorado:    #0020DB;
            --udg-dorado-10: rgba(201,162,39,.10);
        }
        /* Scrollbar sidebar sutil */
        aside::-webkit-scrollbar{ width:10px }
        aside::-webkit-scrollbar-thumb{ background:rgba(0,0,0,.12); border-radius:8px }
        aside::-webkit-scrollbar-track{ background:transparent }
    </style>

    <?php
        $u         = auth()->user();
        $datos     = optional(optional($u)->datosGenerales);
        $codigo    = $datos->codigo ?? null;
        $nivel     = optional($datos->nivelEstudio)->nivel_estudios ?? ($datos->nivel_estudios ?? null);

        $userName  = $u->name  ?? 'Usuario';
        $userEmail = $u->email ?? '';
        $userLabel = collect([$codigo, $nivel, $userName])->filter(fn($v) => !blank($v))->implode(' | ');
        $role      = (int) ($u->role ?? 0);

        $initials  = collect(explode(' ', trim($userName)))->filter()->map(fn($p)=> mb_substr($p, 0, 1))->take(2)->implode('');

        $hasAdminSolicitudes = \Illuminate\Support\Facades\Route::has('admin.solicitudes.index');
        $hasAdminInformes    = \Illuminate\Support\Facades\Route::has('admin.informes.index');
        $hasAdminStats       = \Illuminate\Support\Facades\Route::has('admin.estadistica.index');
    ?>

    
    <div class="fixed top-0 right-0 z-40 h-20 bg-white/80 backdrop-blur border-b border-slate-200"
         :style="`left: var(--sbw);`">
        <div class="h-full px-4 sm:px-6 flex items-center justify-end">
            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 shadow-sm">
                <!--[if BLOCK]><![endif]--><?php if(Laravel\Jetstream\Jetstream::managesProfilePhotos()): ?>
                    <img class="size-9 rounded-full object-cover ring-2" style="--tw-ring-color: var(--udg-azul)" src="<?php echo e($u->profile_photo_url); ?>" alt="<?php echo e($userLabel); ?>">
                <?php else: ?>
                    <div class="grid size-9 place-items-center rounded-full font-semibold text-white"
                         style="background: var(--udg-azul)"><?php echo e($initials); ?></div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800 leading-5"><?php echo e($userLabel); ?></p>
                    <p class="truncate text-xs text-slate-500"><?php echo e($userEmail); ?></p>
                </div>

                <div class="flex items-center gap-2 pl-1">
                    <a href="<?php echo e(route('profile.show')); ?>"
                       class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium border transition"
                       style="color: var(--udg-azul-600); border-color: color-mix(in oklab, var(--udg-azul) 30%, white); background: #f8fbff;">
                        Perfil
                    </a>
                    
                    <form method="POST" action="<?php echo e(route('logout')); ?>" x-ref="logoutForm">
                        <?php echo csrf_field(); ?>
                        <button type="button"
                                @click="if(confirm('¿Desea cerrar la sesión?')) $refs.logoutForm.submit()"
                                class="inline-flex items-center rounded-md border px-2 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 hover:border-rose-300 transition"
                                style="border-color:#fecaca">
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <aside class="fixed inset-y-0 left-0 z-40 flex flex-col transition-[width] duration-200
                  bg-white/95 backdrop-blur border-r border-slate-200 shadow-lg"
           :style="`width: var(--sbw);`">

        
        <div class="relative flex items-center h-20 border-b border-slate-100 px-3 bg-gradient-to-b from-white to-slate-50">
            <a href="https://vicerrectoriaacademica.udg.mx/" target="_blank" class="flex-1 inline-flex items-center gap-3">
                <img src="<?php echo e(asset('storage/images/logo_cgipv02.png')); ?>" alt="CGIPV"
                     class="transition-all duration-200"
                     :class="open ? 'h-12 mx-auto' : 'h-10 mx-auto'">
                <span class="sr-only">Ir al sitio Vicerrectoría Académica</span>
            </a>

            <button type="button" @click="open = !open"
                    class="absolute right-3 inline-flex h-9 w-9 items-center justify-center rounded-lg
                           border border-slate-200 bg-white text-slate-600 shadow-sm
                           hover:bg-[var(--udg-azul-hover)] hover:text-[var(--udg-azul-600)]
                           focus-visible:ring-2 focus-visible:ring-[var(--udg-azul)] transition"
                    :title="open ? 'Colapsar menú' : 'Expandir menú'">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        
        <nav class="px-2 py-4 text-sm flex-1 overflow-y-auto">
            <?php
                // Título de sección (dorado suave)
                $section = fn($label) => '<p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-[.15em] text-slate-600" style="color: color-mix(in oklab, var(--udg-dorado) 60%, #475569 40%);" x-show="open">'.$label.'</p>';

                // Base / activo / iconos
                $baseLi  = 'group flex items-center gap-3 rounded-xl px-3 py-2 transition-all duration-150';
                $inactive= 'text-slate-700 hover:text-[var(--udg-azul-600)] hover:bg-[var(--udg-azul-hover)] hover:translate-x-0.5';
                $active  = 'text-[var(--udg-azul-600)] ring-1 ring-[var(--udg-dorado)]/25';
                $iconIn  = 'text-slate-400 group-hover:text-[var(--udg-azul-600)]';
                $iconAc  = 'text-[var(--udg-azul)]';
                $activeBg= 'background: var(--udg-azul-claro);';
            ?>

            
            <div class="mb-6">
                <?php echo $section('General'); ?>

                <ul class="space-y-1.5">
                    <li>
                        <a href="<?php echo e(route('dashboard')); ?>"
                           :title="open ? '' : 'Inicio'"
                           class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('dashboard') || request()->routeIs('dashboard.*') ? $active : $inactive); ?>"
                           style="<?php echo e(request()->routeIs('dashboard') || request()->routeIs('dashboard.*') ? $activeBg : ''); ?>">
                            <!--[if BLOCK]><![endif]--><?php if(request()->routeIs('dashboard') || request()->routeIs('dashboard.*')): ?>
                                <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                            <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                            <svg class="h-5 w-5 <?php echo e(request()->routeIs('dashboard') || request()->routeIs('dashboard.*') ? $iconAc : $iconIn); ?>"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M4.5 10.5V21h15V10.5"/>
                            </svg>
                            <span class="truncate" x-show="open">Inicio</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!--[if BLOCK]><![endif]--><?php if(auth()->guard()->check()): ?>
                <!--[if BLOCK]><![endif]--><?php if($role === 1): ?>
                    
                    <div class="mb-6">
                        <?php echo $section('Módulos'); ?>

                        <ul class="space-y-1.5">
                            <li>
                                <a href="<?php echo e(route('usuario.datos-generales.create')); ?>"
                                   :title="open ? '' : 'Datos Generales'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.datos-generales.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('usuario.datos-generales.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('usuario.datos-generales.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.datos-generales.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Datos Generales</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('usuario.solicitud.create')); ?>"
                                   :title="open ? '' : 'Solicitud'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.solicitud.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('usuario.solicitud.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('usuario.solicitud.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.solicitud.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 4h7l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 4v5h5"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Solicitud</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('usuario.rubros-solicitados.create')); ?>"
                                   :title="open ? '' : 'Rubros Solicitados'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.rubros-solicitados.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('usuario.rubros-solicitados.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('usuario.rubros-solicitados.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.rubros-solicitados.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M8 6h8M8 10h8M8 14h5M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Rubros Solicitados</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('usuario.documentaciones.create')); ?>"
                                   :title="open ? '' : 'Documentación'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.documentaciones.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('usuario.documentaciones.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('usuario.documentaciones.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.documentaciones.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 6h8M8 10h8M8 14h5M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Documentación</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('usuario.informes.index')); ?>"
                                   :title="open ? '' : 'Informes'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.informes.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('usuario.informes.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('usuario.informes.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.informes.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3v18h18M7 13l3 3 7-7"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Informe</span>
                                </a>
                            </li>
                        </ul>

                        
                      
                    <div class="mb-6">
                        <?php echo $section('Oficios'); ?>

                        <ul class="space-y-1.5">
                            <li>
                                <a href="<?php echo e(route('usuario.oficios.solicitud.pdf')); ?>"
                                target="_blank" 
                                rel="noopener noreferrer"
                                :title="open ? '' : 'Solicitud (PDF)'"
                                class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.oficios.solicitud.pdf.*') ? $active : $inactive); ?>"
                                style="<?php echo e(request()->routeIs('usuario.oficios.solicitud.pdf.*') ? $activeBg : ''); ?>">

                                    <?php if(request()->routeIs('usuario.oficios.solicitud.pdf.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?>
                                        <span class="mr-2"></span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.oficios.solicitud.pdf.*') ? $iconAc : $iconIn); ?>"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                                            d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                                            d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>

                                    <span class="truncate" x-show="open">Solicitud</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('usuario.oficios.informe.pdf')); ?>"
                                target="_blank" 
                                rel="noopener noreferrer"
                                :title="open ? '' : 'Informe (PDF)'"
                                class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('usuario.oficios.informe.pdf.*') ? $active : $inactive); ?>"
                                style="<?php echo e(request()->routeIs('usuario.oficios.informe.pdf.*') ? $activeBg : ''); ?>">

                                    <?php if(request()->routeIs('usuario.oficios.informe.pdf.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?>
                                        <span class="mr-2"></span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('usuario.oficios.informe.pdf.*') ? $iconAc : $iconIn); ?>"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                                            d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                                            d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>

                                    <span class="truncate" x-show="open">Informe</span>
                                </a>
                            </li>

                    </div>

                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                <!--[if BLOCK]><![endif]--><?php if($role === 3): ?>
                    
                    <div class="mb-6">
                        <?php echo $section('Catálogos'); ?>

                        <ul class="space-y-1.5">
                            <?php $activeBg = 'background: var(--udg-azul-claro);'; ?>

                            <li>
                                <a href="<?php echo e(route('admin.centros.index')); ?>"
                                   :title="open ? '' : 'Centros Universitarios'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.centros.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.centros.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.centros.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.centros.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21h16V8l-8-5-8 5v13Z"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Centros Universitarios</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.posgrados.index')); ?>"
                                   :title="open ? '' : 'Programas de Posgrado'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.posgrados.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.posgrados.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.posgrados.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.posgrados.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7h18M6 7v13m12-13v13M3 20h18"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Programas de Posgrado</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.rubros-categorias.index')); ?>"
                                   :title="open ? '' : 'Categorias Rubros'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.rubros-categorias.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.rubros-categorias.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.rubros-categorias.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.rubros-categorias.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <rect x="3"  y="3"  width="8" height="8" rx="1.5" stroke-width="1.8"/>
                                        <rect x="13" y="3"  width="8" height="8" rx="1.5" stroke-width="1.8"/>
                                        <rect x="3"  y="13" width="8" height="8" rx="1.5" stroke-width="1.8"/>
                                        <rect x="13" y="13" width="8" height="8" rx="1.5" stroke-width="1.8"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Categorias Rubros</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.rubros.index')); ?>"
                                   :title="open ? '' : 'Rubros'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.rubros.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.rubros.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.rubros.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.rubros.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <circle cx="4" cy="6" r="1.5" stroke-width="1.8" />
                                        <line x1="8" y1="6" x2="21" y2="6" stroke-width="1.8" stroke-linecap="round"/>
                                        <circle cx="4" cy="12" r="1.5" stroke-width="1.8" />
                                        <line x1="8" y1="12" x2="21" y2="12" stroke-width="1.8" stroke-linecap="round"/>
                                        <circle cx="4" cy="18" r="1.5" stroke-width="1.8" />
                                        <line x1="8" y1="18" x2="21" y2="18" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Rubros</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.coordinadores.index')); ?>"
                                   :title="open ? '' : 'Coordinadores de Posgrado'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.coordinadores.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.coordinadores.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.coordinadores.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.coordinadores.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 3l9 5-9 5-9-5 9-5zM5 10v2l7 3 7-3v-2" />
                                        <circle cx="12" cy="14" r="3" stroke-width="1.8" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M6 21v-1a6 6 0 0 1 12 0v1" />
                                    </svg>
                                    <span class="truncate" x-show="open">Coordinadores de Posgrado</span>
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.usuarios.index')); ?>"
                                   :title="open ? '' : 'Usuarios'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.usuarios.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.usuarios.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.usuarios.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.usuarios.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21a8 8 0 0 1 16 0"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Usuarios</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    
                    <div class="mb-6">
                        <?php echo $section('Convocatorias'); ?>

                        <ul class="space-y-1.5">
                            <li>
                                <a href="<?php echo e(route('admin.convocatorias.index')); ?>"
                                   :title="open ? '' : 'Convocatorias'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.convocatorias.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.convocatorias.*') ? $activeBg : ''); ?>">
                                    <?php if(request()->routeIs('admin.convocatorias.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5 <?php echo e(request()->routeIs('admin.convocatorias.*') ? $iconAc : $iconIn); ?>"
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Convocatorias</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    
                    <div class="mb-6">
                        <?php echo $section('Administración'); ?>

                        <ul class="space-y-1.5">
                            <li>
                                <a href="<?php echo e($hasAdminSolicitudes ? route('admin.solicitudes.index') : 'javascript:void(0)'); ?>"
                                   :title="open ? '' : 'Solicitudes'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.solicitudes.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.solicitudes.*') ? $activeBg : ''); ?>"
                                   <?php if(!$hasAdminSolicitudes): ?> title="Próximamente" aria-disabled="true" <?php endif; ?>>
                                    <?php if(request()->routeIs('admin.solicitudes.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.solicitudes.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M4 4h12a2 2 0 0 1 2 2v12l-4-3H6a2 2 0 0 1-2-2V4Z"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Solicitudes</span>
                                    <!--[if BLOCK]><![endif]--><?php if (! ($hasAdminSolicitudes)): ?>
                                        <span class="ml-auto text-[10px] rounded bg-slate-100 px-1.5 py-0.5 text-slate-600 ring-1 ring-slate-200">Soon</span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e($hasAdminInformes ? route('admin.informes.index') : 'javascript:void(0)'); ?>"
                                   :title="open ? '' : 'Informes'"
                                   class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.informes.*') ? $active : $inactive); ?>"
                                   style="<?php echo e(request()->routeIs('admin.informes.*') ? $activeBg : ''); ?>"
                                   <?php if(!$hasAdminInformes): ?> title="Próximamente" aria-disabled="true" <?php endif; ?>>
                                    <?php if(request()->routeIs('admin.informes.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?> <span class="mr-2"></span> <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.informes.*') ? $iconAc : $iconIn); ?>"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M4 5h16M8 9h12M8 13h12M8 17h8M4 9h2M4 13h2M4 17h2"/>
                                    </svg>
                                    <span class="truncate" x-show="open">Informes</span>
                                    <!--[if BLOCK]><![endif]--><?php if (! ($hasAdminInformes)): ?>
                                        <span class="ml-auto text-[10px] rounded bg-slate-100 px-1.5 py-0.5 text-slate-600 ring-1 ring-slate-200">Soon</span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo e(route('admin.estadisticas.dashboard')); ?>"
                                :title="open ? '' : 'Estadísticas'"
                                class="<?php echo e($baseLi); ?> <?php echo e(request()->routeIs('admin.estadisticas.*') ? $active : $inactive); ?>"
                                style="<?php echo e(request()->routeIs('admin.estadisticas.*') ? $activeBg : ''); ?>">
                                
                                    
                                    <?php if(request()->routeIs('admin.estadisticas.*')): ?>
                                        <span class="h-6 w-1 rounded-r mr-2" style="background: var(--udg-dorado);" x-show="open"></span>
                                    <?php else: ?>
                                        <span class="mr-2"></span>
                                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                                    
                                    <svg class="h-5 w-5 <?php echo e(request()->routeIs('admin.estadisticas.*') ? $iconAc : $iconIn); ?>"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 20V4M20 20H4M7 16v-3m4 3V8m4 8v-5"/>
                                    </svg>

                                    <span class="truncate" x-show="open">Estadísticas</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </nav>

        
        <div class="shrink-0 border-t border-slate-200 bg-slate-50 px-3 py-3 text-[11px] text-slate-600">
            <p class="text-center">CGIPV © <?php echo e(now()->year); ?> Universidad de Guadalajara.</p>
        </div>
    </aside>
</nav>
<?php /**PATH C:\xampp\htdocs\proyecto-pfp_b\resources\views/navigation-menu.blade.php ENDPATH**/ ?>