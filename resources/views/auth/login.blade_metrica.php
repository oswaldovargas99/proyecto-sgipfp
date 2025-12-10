<x-guest-layout>
    <style>
        [x-cloak]{ display:none !important; }

        /* Fondo suave con zoom */
        #wallpaper{
            background-attachment: fixed;
            will-change: transform, opacity;
            animation: kb 22s ease-in-out infinite alternate;
        }
        @keyframes kb{
            0%   { transform: scale(1.02) translateY(0); }
            100% { transform: scale(1.07) translateY(-1%); }
        }

        /* Botón primario sólido */
        .btn-primary{
            background: #1f3a8a; /* indigo-900 */
            transition: transform .15s ease, box-shadow .2s ease, background .2s ease;
            box-shadow: 0 8px 22px rgba(31,58,138,.25);
        }
        .btn-primary:hover{ background:#1e40af; box-shadow:0 12px 26px rgba(30,64,175,.28); transform: translateY(-1px); }
        .btn-primary:active{ transform: translateY(0); }

        /* Logo */
        #login-logo { width: 150px; height:auto; }
    </style>

    <div class="relative min-h-screen w-full overflow-hidden"
         x-data="{ show:false, privacy:false }"
         x-init="setTimeout(() => show = true, 120)">

        {{-- Fondo --}}
        <div id="wallpaper"
             class="absolute inset-0 -z-10 bg-cover bg-center bg-no-repeat"
             style="background-image:url('{{ asset('images/login/cgipv04.jpg') }}')"></div>
        <div class="absolute inset-0 -z-10 bg-slate-900/70"></div>

        {{-- TOASTS (sin cambios de lógica) --}}
        @if (session('success'))
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 4200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-emerald-600 text-white px-4 py-3 shadow-lg ring-1 ring-emerald-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 12.75 10.5 14.25 15 9.75 16.5 11.25 10.5 17.25 7.5 14.25 9 12.75Z"/></svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Éxito</div>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        @endif
        @if (session('status'))
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 4200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-indigo-600 text-white px-4 py-3 shadow-lg ring-1 ring-indigo-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Z"/></svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Información</div>
                        <div>{{ session('status') }}</div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 5200)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-rose-600 text-white px-4 py-3 shadow-lg ring-1 ring-rose-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M11 7h2v6h-2V7Zm0 8h2v2h-2v-2Zm1-13C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Z"/></svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Error</div>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        @endif
        @if ($errors->any())
            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 6000)" x-show="show" x-cloak x-transition
                 class="fixed top-4 right-4 z-[11000] max-w-sm">
                <div class="flex items-start gap-3 rounded-lg bg-amber-600 text-white px-4 py-3 shadow-lg ring-1 ring-amber-500/40">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" viewBox="0 0 24 24" fill="currentColor"><path d="M1 21h22L12 2 1 21Zm12-3h-2v-2h2v2Zm0-4h-2v-4h2v4Z"/></svg>
                    <div class="text-sm/5">
                        <div class="font-semibold">Hay errores en el formulario</div>
                        <div>Revisa los campos marcados ({{ $errors->count() }}).</div>
                    </div>
                    <button class="ms-auto opacity-80 hover:opacity-100" @click="show=false" aria-label="Cerrar">✕</button>
                </div>
            </div>
        @endif
        {{-- FIN TOASTS --}}

        {{-- Layout a dos columnas --}}
        <div class="relative mx-auto min-h-screen max-w-7xl px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            {{-- Columna izquierda (branding) --}}
            <div class="lg:col-span-6">
                <div class="rounded-3xl overflow-hidden bg-gradient-to-br from-indigo-700 to-blue-600 text-white shadow-2xl ring-1 ring-white/10">
                    <div class="p-8 sm:p-10">
                        <img id="login-logo" src="{{ asset('images/login/logo_cgipv01.png') }}" alt="Logo CGIPV"
                             class="mb-6 rounded-full bg-white/10 p-2 ring-1 ring-white/20">
                        <h2 class="text-2xl sm:text-3xl font-semibold leading-tight">Sistema del Programa de Fortalecimiento del Posgrado (PFP)</h2>
                        <p class="mt-3 text-white/90">
                            Acceso seguro para la gestión académica y administrativa del PFP en la Universidad de Guadalajara.
                        </p>

                        <div class="mt-6 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-xl bg-white/10 p-3 ring-1 ring-white/15">
                                <div class="text-xl font-bold">3</div>
                                <div class="text-xs uppercase tracking-wider text-white/80">Roles</div>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3 ring-1 ring-white/15">
                                <div class="text-xl font-bold">100%</div>
                                <div class="text-xs uppercase tracking-wider text-white/80">Transparencia</div>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3 ring-1 ring-white/15">
                                <div class="text-xl font-bold">24/7</div>
                                <div class="text-xs uppercase tracking-wider text-white/80">Disponibilidad</div>
                            </div>
                        </div>

                        <p class="mt-6 text-sm text-white/80">
                            Soporte: <span class="underline underline-offset-4">cgipv@udg.mx</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Columna derecha (formulario) --}}
            <div class="lg:col-span-6">
                <div x-bind:class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'"
                     class="rounded-2xl border border-slate-200 bg-white shadow-2xl transition-all duration-500 ease-out overflow-hidden">
                    <div class="px-6 pt-6 pb-2">
                        <h1 class="text-xl font-semibold text-slate-800">Iniciar sesión</h1>
                        <p class="text-sm text-slate-600">Use su correo institucional y contraseña.</p>
                    </div>

                    <div class="px-6 pt-3 pb-6 space-y-4">
                        @if ($errors->any())
                            <div x-data="{ show:true }" x-init="setTimeout(()=> show=false, 5000)" x-show="show" x-transition.opacity.duration.500ms x-cloak
                                 class="rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-sm text-red-700" role="alert">
                                <div class="font-semibold mb-1">No fue posible iniciar sesión</div>
                                <ul class="list-disc pl-5 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-3.5" novalidate>
                            @csrf

                            <div class="space-y-1">
                                <label for="email" class="text-sm font-medium text-slate-700">Correo electrónico</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-3 flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5L4 8V6l8 5 8-5Z"/>
                                        </svg>
                                    </span>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                                           class="w-full rounded-lg pl-9 pr-3 py-2.5 border @error('email') border-red-400 @else border-slate-300 @enderror
                                                  bg-white placeholder-slate-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/30"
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
                                           class="w-full rounded-lg pl-9 pr-10 py-2.5 border @error('password') border-red-400 @else border-slate-300 @enderror
                                                  bg-white placeholder-slate-400 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/30"
                                           placeholder="••••••••" autocomplete="current-password">

                                    <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-indigo-700"
                                            @click="visible = !visible" :aria-label="visible ? 'Ocultar contraseña' : 'Mostrar contraseña'">
                                        <svg x-show="!visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 15.39 7.046 18 12 18c4.954 0 8.774-2.61 10.066-6a10.474 10.474 0 00-2.905-3.776M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <svg x-show="visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-600">
                                    Mantener sesión activa
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="text-sm font-medium text-indigo-700 hover:text-indigo-800 underline underline-offset-4"
                                       href="{{ route('password.request') }}">
                                       ¿Olvidó su contraseña?
                                    </a>
                                @endif
                            </div>

                            <div class="flex justify-center mt-4">
                                <style>.btn-login{ width:280px; height:45px; }</style>
                                <button type="submit" class="btn-login btn-primary text-white rounded-md">
                                    Iniciar sesión
                                </button>
                            </div>

                            <div class="mt-2 text-center">
                                <button type="button"
                                        class="text-[14px] text-slate-600 underline underline-offset-4 hover:text-indigo-700"
                                        @click="privacy = true" aria-haspopup="dialog" aria-controls="privacy-modal">
                                    Aviso de Privacidad
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-4 text-center text-[11px] text-white/90">
                    Universidad de Guadalajara · CGIPV · {{ now()->year }}
                </div>
            </div>
        </div>

        {{-- === Mantén tu bloque de Modal tal cual lo tienes (sin cambios) === --}}
        {{-- Pega aquí el modal que ya te proporcioné anteriormente, sin modificar. --}}

        <script>document.addEventListener('alpine:init', () => {});</script>
    </div>
</x-guest-layout>
