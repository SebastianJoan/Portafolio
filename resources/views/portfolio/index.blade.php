@extends('layouts.portfolio')

@section('content')

{{-- NAV --}}
<header class="fixed top-0 left-0 right-0 z-50 border-b border-white/5 bg-[#0C0A09]/90 backdrop-blur-md" role="banner">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4" aria-label="Navegación principal">

        <a href="#" class="font-display text-xl font-bold tracking-tight text-[#FDF8F0] transition-opacity hover:opacity-80" aria-label="Joan Sebastian Giraldo Morales — Inicio">
            JSG
        </a>

        <ul class="hidden items-center gap-8 md:flex" role="list">
            <li><a href="#proyectos" class="text-sm font-medium text-[#FDF8F0]/70 transition-colors hover:text-[#F59E0B]">Proyectos</a></li>
            <li><a href="#stack" class="text-sm font-medium text-[#FDF8F0]/70 transition-colors hover:text-[#F59E0B]">Stack</a></li>
            <li><a href="#contacto" class="text-sm font-medium text-[#FDF8F0]/70 transition-colors hover:text-[#F59E0B]">Contacto</a></li>
        </ul>

        <div class="flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-4 py-1.5" aria-label="Estado: Disponible para trabajo remoto">
            <span class="relative flex h-2 w-2" aria-hidden="true">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
            </span>
            <span class="hidden text-xs font-medium text-emerald-400 sm:block">Disponible para trabajo remoto</span>
            <span class="text-xs font-medium text-emerald-400 sm:hidden">Disponible</span>
        </div>

    </nav>
</header>

<main id="main-content">

    {{-- HERO --}}
    <section id="inicio" class="relative flex min-h-screen items-center pt-20" aria-labelledby="hero-heading">

        <div class="mx-auto w-full max-w-6xl px-6 py-20">
            <div class="max-w-3xl animate-fade-in-up">

                {{-- Role badge --}}
                <div class="mb-6 flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-4 py-1.5 text-sm font-semibold text-[#F59E0B]">
                        CTO &amp; Cofundador · Overwatch SAS
                    </span>
                    <span class="text-sm text-[#FDF8F0]/30">·</span>
                    <span class="text-sm font-medium text-[#FDF8F0]/50">Full Stack Developer</span>
                </div>

                <h1 id="hero-heading" class="font-display mb-8 text-5xl font-bold leading-[1.05] tracking-tight text-[#FDF8F0] sm:text-6xl xl:text-7xl">
                    Joan Sebastian<br>
                    <span class="text-[#F59E0B]">Giraldo Morales</span>
                </h1>

                <p class="mb-10 max-w-2xl text-lg leading-relaxed text-[#FDF8F0]/60">
                    Construyo sistemas que escalan y productos que resuelven problemas reales.
                    6 años de experiencia en Laravel y React, especializado en sistemas enterprise,
                    SaaS y plataformas industriales. Cofundador de
                    <a href="https://overwatch.com.co" target="_blank" rel="noopener noreferrer" class="text-[#FDF8F0]/90 underline underline-offset-4 decoration-white/20 hover:text-[#F59E0B] hover:decoration-[#F59E0B]/40 transition-colors">Overwatch SAS</a>
                    — empresa de software con productos activos en restaurantes, flotas vehiculares
                    y aprendizaje industrial.
                </p>

                <div class="mb-14 flex flex-wrap gap-4">
                    <a
                        href="#proyectos"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#F59E0B] px-6 py-3 text-sm font-semibold text-[#0C0A09] transition-all hover:bg-[#FBBF24] hover:shadow-lg hover:shadow-[#F59E0B]/20 focus:outline-none focus:ring-2 focus:ring-[#F59E0B] focus:ring-offset-2 focus:ring-offset-[#0C0A09]"
                    >
                        Ver proyectos
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a
                        href="{{ route('cv') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#FDF8F0]/20 px-6 py-3 text-sm font-semibold text-[#FDF8F0] transition-all hover:border-[#FDF8F0]/40 hover:bg-white/5 focus:outline-none focus:ring-2 focus:ring-[#FDF8F0]/30 focus:ring-offset-2 focus:ring-offset-[#0C0A09]"
                        target="_blank"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Ver CV
                    </a>
                </div>

                {{-- Stats --}}
                <dl class="flex flex-wrap gap-8 border-t border-white/5 pt-10">
                    <div>
                        <dt class="sr-only">Años de experiencia</dt>
                        <dd class="font-display text-2xl font-bold text-[#FDF8F0]">
                            6+
                            <span class="ml-1 block text-sm font-normal text-[#FDF8F0]/40">años de experiencia</span>
                        </dd>
                    </div>
                    <div class="border-l border-white/10 pl-8">
                        <dt class="sr-only">Productos SaaS en producción</dt>
                        <dd class="font-display text-2xl font-bold text-[#FDF8F0]">
                            3
                            <span class="ml-1 block text-sm font-normal text-[#FDF8F0]/40">productos SaaS en producción</span>
                        </dd>
                    </div>
                    <div class="border-l border-white/10 pl-8">
                        <dt class="sr-only">Sistemas en producción</dt>
                        <dd class="font-display text-2xl font-bold text-[#FDF8F0]">
                            8+
                            <span class="ml-1 block text-sm font-normal text-[#FDF8F0]/40">sistemas en producción</span>
                        </dd>
                    </div>
                </dl>

            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent" aria-hidden="true"></div>
    </section>

    {{-- PROYECTOS --}}
    <section id="proyectos" class="py-24 lg:py-32" aria-labelledby="proyectos-heading">
        <div class="mx-auto max-w-6xl px-6">

            <div class="mb-16">
                <h2 id="proyectos-heading" class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">
                    Proyectos
                </h2>
                <p class="mt-4 text-base text-[#FDF8F0]/40">
                    Sistemas enterprise, productos SaaS y plataformas comunitarias — todos construidos desde cero.
                </p>
            </div>

            {{-- Productos Overwatch --}}
            <div class="mb-6">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#F59E0B]/60">Productos Overwatch SAS</span>
            </div>

            <div class="mb-16 space-y-0 divide-y divide-white/5 rounded-2xl border border-white/5 bg-[#1C1917]">

                {{-- ONNION --}}
                <article class="group relative p-8 transition-colors hover:bg-white/[0.02] lg:p-10" aria-label="Proyecto Onnion">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="mb-3 flex flex-wrap items-center gap-3">
                                <h3 class="font-display text-2xl font-bold text-[#FDF8F0]">Onnion</h3>
                                <span class="rounded-full bg-violet-500/15 px-3 py-0.5 text-xs font-semibold text-violet-400">SaaS · Restaurantes</span>
                            </div>
                            <p class="mb-5 max-w-xl text-base leading-relaxed text-[#FDF8F0]/60">
                                Plataforma SaaS de gestión integral para restaurantes. Cubre el ciclo completo:
                                toma de pedidos en cualquier dispositivo, pantalla de cocina en tiempo real, control de inventario
                                con descuentos automáticos, POS con pagos en efectivo, tarjeta, Nequi y Daviplata,
                                menú digital por QR, programa de fidelización y analytics de rentabilidad por producto.
                            </p>
                            <ul class="flex flex-wrap gap-2" aria-label="Tecnologías de Onnion">
                                @foreach(['Laravel', 'React', 'Inertia.js', 'MySQL', 'WebSockets', 'Tailwind CSS', 'Vite'] as $tech)
                                <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="shrink-0">
                            <a
                                href="https://onnion.com.co"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-5 py-2.5 text-sm font-semibold text-[#F59E0B] transition-all hover:bg-[#F59E0B]/20 focus:outline-none focus:ring-2 focus:ring-[#F59E0B]/40"
                                aria-label="Ver Onnion en vivo"
                            >
                                onnion.com.co
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </article>

                {{-- VECTO --}}
                <article class="group relative p-8 transition-colors hover:bg-white/[0.02] lg:p-10" aria-label="Proyecto Vecto">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="mb-3 flex flex-wrap items-center gap-3">
                                <h3 class="font-display text-2xl font-bold text-[#FDF8F0]">VECTO</h3>
                                <span class="rounded-full bg-blue-500/15 px-3 py-0.5 text-xs font-semibold text-blue-400">SaaS · Flotas Vehiculares</span>
                            </div>
                            <p class="mb-5 max-w-xl text-base leading-relaxed text-[#FDF8F0]/60">
                                Plataforma SaaS para gestión inteligente de flotas vehiculares. GPS en tiempo real con geofencing,
                                mantenimiento predictivo con IA, monitoreo de consumo de combustible, gestión de conductores
                                con scoring de comportamiento, contratos por vehículo y analytics de rentabilidad
                                para saber exactamente cuánto gana o pierde cada vehículo.
                            </p>
                            <ul class="flex flex-wrap gap-2" aria-label="Tecnologías de Vecto">
                                @foreach(['Laravel', 'React', 'Inertia.js', 'MySQL', 'GPS/IoT', 'WebSockets', 'Docker'] as $tech)
                                <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="shrink-0">
                            <a
                                href="https://vecto.com.co"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-5 py-2.5 text-sm font-semibold text-[#F59E0B] transition-all hover:bg-[#F59E0B]/20 focus:outline-none focus:ring-2 focus:ring-[#F59E0B]/40"
                                aria-label="Ver Vecto en vivo"
                            >
                                vecto.com.co
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </article>

                {{-- CRYSTAL 3D --}}
                <article class="group relative p-8 transition-colors hover:bg-white/[0.02] lg:p-10" aria-label="Proyecto Crystal3D">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1">
                            <div class="mb-3 flex flex-wrap items-center gap-3">
                                <h3 class="font-display text-2xl font-bold text-[#FDF8F0]">Crystal3D</h3>
                                <span class="rounded-full bg-cyan-500/15 px-3 py-0.5 text-xs font-semibold text-cyan-400">SaaS · Aprendizaje Industrial</span>
                            </div>
                            <p class="mb-5 max-w-xl text-base leading-relaxed text-[#FDF8F0]/60">
                                Plataforma de aprendizaje basada en gemelos digitales. Los usuarios acceden a un catálogo
                                de modelos 3D interactivos que explican paso a paso, mediante animaciones, el funcionamiento
                                de equipos y procesos industriales. Pensado para capacitación técnica en sectores
                                donde el error cuesta caro.
                            </p>
                            <ul class="flex flex-wrap gap-2" aria-label="Tecnologías de Crystal3D">
                                @foreach(['Laravel', 'React', 'Three.js', 'WebGL', 'MySQL', 'AWS S3', 'Inertia.js'] as $tech)
                                <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="shrink-0">
                            <a
                                href="https://crystal3d.overwatch.com.co"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#F59E0B]/30 bg-[#F59E0B]/10 px-5 py-2.5 text-sm font-semibold text-[#F59E0B] transition-all hover:bg-[#F59E0B]/20 focus:outline-none focus:ring-2 focus:ring-[#F59E0B]/40"
                                aria-label="Ver Crystal3D en vivo"
                            >
                                crystal3d.overwatch.com.co
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </div>
                </article>

            </div>

            {{-- Clientes --}}
            <div class="mb-6">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#F59E0B]/60">Proyectos de cliente</span>
            </div>

            <div class="space-y-0 divide-y divide-white/5">

                {{-- GEMA --}}
                <article class="group relative py-14" aria-label="Proyecto GEMA">
                    <span class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 select-none font-display text-[8rem] font-black leading-none text-[#FDF8F0]" style="opacity:0.025" aria-hidden="true">01</span>
                    <div class="relative max-w-2xl">
                        <div class="mb-4 flex flex-wrap items-start gap-3">
                            <h3 class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">GEMA</h3>
                            <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2L4 7v5c0 5.25 3.4 10.15 8 11.4C17.6 22.15 21 17.25 21 12V7l-9-5z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                                NDA · Caso de estudio
                            </span>
                        </div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#F59E0B]/70">Gestión de Mantenimientos y Activos — Oil &amp; Gas</p>
                        <p class="mb-6 text-base leading-relaxed text-[#FDF8F0]/60">
                            Sistema enterprise de mantenimiento preventivo y correctivo para el sector Oil &amp; Gas.
                            Arquitectura multi-tenancy con 175 modelos Eloquent interrelacionados, 234 migraciones,
                            84 controladores. Integración con AWS S3, notificaciones en tiempo real via Pusher,
                            reportes automáticos en PDF, Word y Excel, y API REST para aplicación móvil nativa.
                        </p>
                        <ul class="mb-6 flex flex-wrap gap-2" aria-label="Tecnologías de GEMA">
                            @foreach(['Laravel', 'React', 'Multi-tenancy', 'AWS S3', 'Pusher', 'PDF/Excel/Word', 'API REST', 'MySQL', 'Docker'] as $tech)
                            <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                            @endforeach
                        </ul>
                        <div class="flex flex-wrap items-center gap-4">
                            <a href="https://gematech.co" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#F59E0B] transition-all hover:gap-3 hover:text-[#FBBF24]" aria-label="Ver gematech.co">
                                gematech.co
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <span class="text-xs text-[#FDF8F0]/30">Disponible para discutir arquitectura en entrevista</span>
                        </div>
                    </div>
                </article>

                {{-- STEI-JR --}}
                <article class="group relative py-14" aria-label="Proyecto STEI-JR">
                    <span class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 select-none font-display text-[8rem] font-black leading-none text-[#FDF8F0]" style="opacity:0.025" aria-hidden="true">02</span>
                    <div class="relative max-w-2xl">
                        <div class="mb-4">
                            <h3 class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">STEI-JR</h3>
                        </div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#F59E0B]/70">Plataforma de Calibración Industrial — Oil &amp; Gas · Barrancabermeja</p>
                        <p class="mb-6 text-base leading-relaxed text-[#FDF8F0]/60">
                            Sistema de gestión para empresa de instrumentación industrial. Permite registrar activos
                            y equipos de medición, programar y ejecutar calibraciones con trazabilidad metrológica,
                            realizar pruebas hidrostáticas, gestionar alquileres de equipos y generar informes técnicos
                            certificados. Integrado con el sitio web corporativo de la empresa.
                        </p>
                        <ul class="mb-6 flex flex-wrap gap-2" aria-label="Tecnologías de STEI-JR">
                            @foreach(['Laravel', 'React', 'Inertia.js', 'MySQL', 'PDF Reports', 'Tailwind CSS'] as $tech)
                            <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                            @endforeach
                        </ul>
                        <a href="https://steijr.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#F59E0B] transition-all hover:gap-3 hover:text-[#FBBF24]" aria-label="Ver steijr.com">
                            steijr.com
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>

                {{-- ASUSERVICIOS --}}
                <article class="group relative py-14" aria-label="Proyecto ASUSERVICIOS">
                    <span class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 select-none font-display text-[8rem] font-black leading-none text-[#FDF8F0]" style="opacity:0.025" aria-hidden="true">03</span>
                    <div class="relative max-w-2xl">
                        <div class="mb-4">
                            <h3 class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">ASUSERVICIOS</h3>
                        </div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#F59E0B]/70">Web Corporativa + Sistema de Información</p>
                        <p class="mb-6 text-base leading-relaxed text-[#FDF8F0]/60">
                            Sitio web corporativo con CMS propio completamente editable desde un panel de administración.
                            Incluye sistema de tickets y PQR para que los clientes reporten y hagan seguimiento a sus
                            solicitudes, galería de proyectos gestionable, y personalización de paleta de colores
                            con vista previa en tiempo real.
                        </p>
                        <ul class="mb-6 flex flex-wrap gap-2" aria-label="Tecnologías de ASUSERVICIOS">
                            @foreach(['Laravel', 'React', 'Inertia.js', 'TypeScript', 'MySQL', 'Tailwind CSS', 'Vite'] as $tech)
                            <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                            @endforeach
                        </ul>
                        <a href="https://asuserviciosss.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#F59E0B] transition-all hover:gap-3 hover:text-[#FBBF24]" aria-label="Ver asuserviciosss.com">
                            asuserviciosss.com
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>

                {{-- APP TURISMO BCA --}}
                <article class="group relative py-14" aria-label="Proyecto AppTurismoBCA">
                    <span class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 select-none font-display text-[8rem] font-black leading-none text-[#FDF8F0]" style="opacity:0.025" aria-hidden="true">04</span>
                    <div class="relative max-w-2xl">
                        <div class="mb-4 flex flex-wrap items-start gap-3">
                            <h3 class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">Turismo BCA</h3>
                            <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-400">Impacto comunitario</span>
                        </div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#F59E0B]/70">App Turística · Barrancabermeja</p>
                        <p class="mb-6 text-base leading-relaxed text-[#FDF8F0]/60">
                            Plataforma web y móvil para la comunidad de Barrancabermeja que permite descubrir
                            lugares turísticos y rutas de la ciudad. Con escaneo de códigos QR en puntos de interés,
                            visor de realidad aumentada 3D y creación de rutas personalizadas. Un proyecto
                            pensado para promover el turismo local y el patrimonio cultural de la región.
                        </p>
                        <ul class="mb-6 flex flex-wrap gap-2" aria-label="Tecnologías de Turismo BCA">
                            @foreach(['Laravel', 'Flutter', 'React', 'QR Scanner', 'AR/3D Viewer', 'MySQL', 'Google Maps'] as $tech)
                            <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                            @endforeach
                        </ul>
                        <a href="https://turismobca.overwatch.com.co" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#F59E0B] transition-all hover:gap-3 hover:text-[#FBBF24]" aria-label="Ver Turismo BCA en vivo">
                            turismobca.overwatch.com.co
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>

                {{-- OVGAMEJAM --}}
                <article class="group relative py-14 last:pb-0" aria-label="Proyecto OVGameJam">
                    <span class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 select-none font-display text-[8rem] font-black leading-none text-[#FDF8F0]" style="opacity:0.025" aria-hidden="true">05</span>
                    <div class="relative max-w-2xl">
                        <div class="mb-4 flex flex-wrap items-start gap-3">
                            <h3 class="font-display text-3xl font-bold text-[#FDF8F0] sm:text-4xl">OVGameJam</h3>
                            <span class="mt-1.5 inline-flex items-center gap-1.5 rounded-full border border-purple-500/30 bg-purple-500/10 px-3 py-1 text-xs font-semibold text-purple-400">Comunidad tech</span>
                        </div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#F59E0B]/70">Evento · Desarrollo de Videojuegos · Barrancabermeja</p>
                        <p class="mb-6 text-base leading-relaxed text-[#FDF8F0]/60">
                            Plataforma del evento de game jam organizado por Overwatch en Barrancabermeja:
                            48 horas para crear un videojuego desde cero con un tema secreto. Iniciativa
                            para fortalecer la comunidad de desarrolladores en la región, con inscripciones,
                            reglamento, sistema de puntaje y publicación de resultados en Itch.io.
                        </p>
                        <ul class="mb-6 flex flex-wrap gap-2" aria-label="Tecnologías de OVGameJam">
                            @foreach(['Laravel', 'React', 'Inertia.js', 'MySQL', 'Tailwind CSS'] as $tech)
                            <li><span class="rounded-md border border-white/10 bg-white/5 px-2.5 py-1 text-xs text-[#FDF8F0]/50">{{ $tech }}</span></li>
                            @endforeach
                        </ul>
                        <a href="https://ovgamejam.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm font-semibold text-[#F59E0B] transition-all hover:gap-3 hover:text-[#FBBF24]" aria-label="Ver OVGameJam en vivo">
                            ovgamejam.com
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M9 2h5m0 0v5m0-5L7 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </section>

    {{-- STACK --}}
    <section id="stack" class="py-24 lg:py-32" aria-labelledby="stack-heading">
        <div class="mx-auto max-w-6xl px-6">

            <h2 id="stack-heading" class="font-display mb-16 text-3xl font-bold text-[#FDF8F0] sm:text-4xl">
                Stack técnico
            </h2>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#FF2D20]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#FF2D20]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 256" fill="none"><path d="M23.4 0h209.2L209.5 236.1 128.1 256 46.9 236.1z" fill="#FF2D20"/><path d="M128 29.4l81.5 206.7-21.2 5.3L128 29.4z" fill="#fff" opacity=".5"/><path d="M128 29.4L46.5 241.4 25 236l103-206.6z" fill="#fff"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">Laravel</h3>
                            <span class="text-xs text-[#F59E0B]">Expert · 6 años</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Framework principal. APIs RESTful, multi-tenancy, jobs, queues, Sanctum, Reverb.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#61DAFB]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#61DAFB]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 228"><path d="M210.5 0L128 141.4 45.5 0H0l128 228L256 0z" fill="#61DAFB"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">React</h3>
                            <span class="text-xs text-[#F59E0B]">Expert · 6 años</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">SPAs, hooks, context API, integración con Inertia.js en todos los proyectos.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#3178C6]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#3178C6]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 256"><path d="M20 0h216a20 20 0 0120 20v216a20 20 0 01-20 20H20A20 20 0 010 236V20A20 20 0 0120 0z" fill="#3178C6"/><path d="M150.5 200.5v27.4c4.5 2.3 9.8 4 15.9 5.2a97 97 0 0019.3 1.8c6.5 0 12.7-.6 18.6-1.9 5.9-1.3 11.1-3.4 15.6-6.4 4.5-3 8-6.9 10.7-11.8 2.7-4.9 4-10.9 4-18.1 0-5.2-.8-9.8-2.3-13.7-1.5-3.9-3.7-7.5-6.5-10.6-2.8-3.1-6.2-5.9-10.1-8.4-3.9-2.5-8.3-4.9-13.1-7.1-3.6-1.6-6.8-3.1-9.7-4.6-2.9-1.5-5.4-3-7.4-4.6-2.1-1.6-3.7-3.3-4.8-5.1-1.1-1.8-1.7-3.9-1.7-6.3 0-2.2.6-4.2 1.7-5.9 1.1-1.7 2.7-3.2 4.7-4.4 2-1.2 4.4-2.1 7.2-2.7 2.8-.6 5.9-.9 9.3-.9 2.5 0 5.1.2 7.9.6 2.8.4 5.6 1 8.4 1.9 2.8.9 5.5 2 8 3.4 2.5 1.4 4.8 3.1 6.7 5v-25.6c-4.1-1.6-8.6-2.7-13.4-3.5-4.8-.8-10.1-1.1-16-1.1-6.5 0-12.6.7-18.4 2.1-5.8 1.4-10.9 3.6-15.3 6.7-4.4 3.1-7.9 7-10.4 11.9-2.5 4.9-3.8 10.8-3.8 17.6 0 8.7 2.5 16.1 7.5 22.1 5 6 12.6 11.1 22.7 15.3 3.8 1.5 7.3 3.1 10.6 4.6 3.3 1.5 6.1 3.1 8.5 4.8 2.4 1.7 4.3 3.6 5.7 5.6 1.4 2 2.1 4.4 2.1 7.1 0 2.1-.5 4-1.5 5.7-1 1.7-2.5 3.2-4.5 4.5-2 1.3-4.5 2.2-7.4 2.9-2.9.7-6.3 1-10.1 1-6.6 0-13.1-1.2-19.6-3.5-6.5-2.3-12.4-5.9-17.7-10.7zM78.9 115.2H115v-23H14v23h35.9v99.8h29V115.2z" fill="#fff"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">TypeScript</h3>
                            <span class="text-xs text-[#F59E0B]">Advanced</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Tipado estricto en frontends React, interfaces, genéricos y utilidades de tipo.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#00618A]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#00618A]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 256"><path d="M128 0a128 128 0 100 256A128 128 0 00128 0z" fill="#00618A"/><path d="M128 36.7c-50.4 0-91.3 40.9-91.3 91.3s40.9 91.3 91.3 91.3 91.3-40.9 91.3-91.3S178.4 36.7 128 36.7zm0 162.5a71.2 71.2 0 110-142.4 71.2 71.2 0 010 142.4z" fill="#fff"/><path d="M128 75.4c-29.1 0-52.6 23.5-52.6 52.6s23.5 52.6 52.6 52.6 52.6-23.5 52.6-52.6-23.5-52.6-52.6-52.6zm0 85.2a32.6 32.6 0 110-65.2 32.6 32.6 0 010 65.2z" fill="#fff"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">MySQL</h3>
                            <span class="text-xs text-[#F59E0B]">Expert</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Diseño de esquemas complejos, queries optimizados, migraciones masivas.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#2496ED]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#2496ED]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 256"><rect width="256" height="256" rx="8" fill="#2496ED"/><path d="M128 50L64 90v80l64 40 64-40V90L128 50zm0 20l44 27.5-44 27.5L84 97.5 128 70zm-54 46l44 27.5v55L74 171V116zm64 55V116l44-27.5v55L138 171z" fill="#fff"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">Docker</h3>
                            <span class="text-xs text-[#F59E0B]">Advanced</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Contenedores, Docker Compose, entornos reproducibles en staging y producción.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#FF9900]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#FF9900]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 153"><path d="M72.4 55.4a29 29 0 0129-29 28.6 28.6 0 0127.1 19.2 24.1 24.1 0 0137.1 20.3 24 24 0 01-.2 3H166a21.4 21.4 0 110 42.8H72.4a28.2 28.2 0 010-56.3z" fill="#FF9900"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">AWS S3</h3>
                            <span class="text-xs text-[#F59E0B]">Advanced</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Almacenamiento de archivos, URLs firmadas, integración con Laravel Storage.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#44A1A0]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#44A1A0]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 128 128" fill="none"><rect width="128" height="128" rx="12" fill="#44A1A0"/><path d="M32 48h64M32 64h64M32 80h40" stroke="#fff" stroke-width="8" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">Inertia.js</h3>
                            <span class="text-xs text-[#F59E0B]">Expert</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Stack principal de todos los proyectos: Laravel + Inertia + React como SPA con SSR.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#38BDF8]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#38BDF8]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 154"><path d="M256 77.6a76.9 76.9 0 01-76.9 76.5H76.9A76.9 76.9 0 010 77.6 76.9 76.9 0 0176.9.5h102.2A76.9 76.9 0 01256 77.6z" fill="#38BDF8"/><path d="M128 51a26.6 26.6 0 100 53.2A26.6 26.6 0 00128 51z" fill="#fff"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">Tailwind CSS</h3>
                            <span class="text-xs text-[#F59E0B]">Expert</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Diseño de interfaces responsivas, sistemas de diseño, v3 y v4.</p>
                </article>

                <article class="rounded-xl border border-white/5 bg-[#1C1917] p-6 transition-all hover:border-[#02569B]/30">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#02569B]/10" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 256 317" fill="none"><path d="M157.6 0L0 92v132.3L39.2 246V113.7L157.6 46.1 276.1 113.7V246l39.2-21.7V92L157.6 0z" fill="#54C5F8"/><path d="M157.6 270.9L78.5 224.8V132.5l-39.2-21.7v134.6l118.3 68.1 118.4-68.1V110.8l-39.2 21.7v92.3l-79.2 46.1z" fill="#01579B"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-[#FDF8F0]">Flutter</h3>
                            <span class="text-xs text-[#F59E0B]">Advanced</span>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-[#FDF8F0]/50">Apps móviles multiplataforma: turismo, gestión industrial, logística.</p>
                </article>

            </div>
        </div>
    </section>

    {{-- CONTACTO --}}
    <section id="contacto" class="py-24 lg:py-32" aria-labelledby="contacto-heading">
        <div class="mx-auto max-w-6xl px-6">
            <div class="rounded-2xl border border-white/5 bg-[#1C1917] p-10 sm:p-16">

                <h2 id="contacto-heading" class="font-display mb-6 text-4xl font-bold leading-tight text-[#FDF8F0] sm:text-5xl lg:text-6xl">
                    ¿Listo para<br>
                    <span class="text-[#F59E0B]">trabajar juntos?</span>
                </h2>

                <p class="mb-10 max-w-xl text-lg leading-relaxed text-[#FDF8F0]/60">
                    Disponible para posiciones remotas full-time, contratos y proyectos enterprise.
                    Si tienes un problema que vale la pena resolver, hablemos.
                </p>

                <div class="mb-10">
                    <a
                        href="mailto:cto@overwatch.com.co"
                        class="inline-flex items-center gap-3 text-xl font-semibold text-[#FDF8F0] transition-all hover:text-[#F59E0B] sm:text-2xl"
                        aria-label="Enviar email a cto@overwatch.com.co"
                    >
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0 opacity-50">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        cto@overwatch.com.co
                    </a>
                </div>

                <nav aria-label="Redes sociales y perfiles profesionales">
                    <ul class="flex flex-wrap gap-4" role="list">
                        <li>
                            <a
                                href="https://www.linkedin.com/in/sgiraldomor/"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-[#FDF8F0]/70 transition-all hover:border-white/20 hover:bg-white/10 hover:text-[#FDF8F0]"
                                aria-label="Ver perfil de LinkedIn"
                            >
                                <svg width="18" height="18" viewBox="0 0 256 256" fill="none" aria-hidden="true"><rect width="256" height="256" rx="8" fill="#0A66C2"/><path d="M48 100h36v108H48V100zm18-56a21 21 0 110 42 21 21 0 010-42zm42 56h34v14.8h.5c4.7-8.9 16.3-18.3 33.5-18.3 35.8 0 42.5 23.6 42.5 54.2V208h-36v-50.5c0-12 0-27.5-16.7-27.5s-19.3 13.1-19.3 26.6V208H108V100z" fill="#fff"/></svg>
                                LinkedIn
                            </a>
                        </li>
                        <li>
                            <a
                                href="https://github.com/SebastianJoan"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-[#FDF8F0]/70 transition-all hover:border-white/20 hover:bg-white/10 hover:text-[#FDF8F0]"
                                aria-label="Ver perfil de GitHub"
                            >
                                <svg width="18" height="18" viewBox="0 0 256 250" fill="none" aria-hidden="true"><path d="M128.1 0C57.3 0 0 57.5 0 128.4c0 56.7 36.7 104.8 87.6 121.8 6.4 1.2 8.8-2.8 8.8-6.2 0-3-.1-13.1-.2-23.8-35.6 7.7-43.1-15.2-43.1-15.2-5.8-14.8-14.2-18.7-14.2-18.7-11.6-7.9.9-7.8.9-7.8 12.8.9 19.5 13.1 19.5 13.1 11.4 19.5 29.9 13.9 37.2 10.6 1.1-8.2 4.4-13.9 8.1-17.1-28.5-3.2-58.4-14.2-58.4-63.4 0-14 5-25.4 13.2-34.4-1.3-3.2-5.7-16.3 1.2-33.9 0 0 10.8-3.5 35.3 13.1 10.2-2.8 21.2-4.3 32.1-4.3 10.9 0 21.9 1.4 32.1 4.3 24.5-16.6 35.3-13.1 35.3-13.1 7 17.6 2.6 30.7 1.3 33.9 8.2 9 13.2 20.4 13.2 34.4 0 49.3-30 60.1-58.6 63.3 4.6 3.9 8.7 11.8 8.7 23.8 0 17.2-.2 31-.2 35.3 0 3.4 2.3 7.4 8.8 6.1C219.4 233.1 256 185 256 128.4 256 57.5 198.7 0 128.1 0z" fill="#fff"/></svg>
                                GitHub
                            </a>
                        </li>
                        <li>
                            <a
                                href="https://overwatch.com.co"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 px-5 py-3 text-sm font-medium text-[#FDF8F0]/70 transition-all hover:border-white/20 hover:bg-white/10 hover:text-[#FDF8F0]"
                                aria-label="Ver Overwatch SAS"
                            >
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" fill="currentColor"/></svg>
                                Overwatch SAS
                            </a>
                        </li>
                    </ul>
                </nav>

            </div>
        </div>
    </section>

</main>

<footer class="border-t border-white/5 py-8" role="contentinfo">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-6 sm:flex-row">
        <p class="text-sm text-[#FDF8F0]/30">
            &copy; {{ date('Y') }} Joan Sebastian Giraldo Morales
        </p>
        <p class="text-sm text-[#FDF8F0]/30">
            CTO &amp; Cofundador · <a href="https://overwatch.com.co" target="_blank" rel="noopener noreferrer" class="hover:text-[#F59E0B]/60 transition-colors">Overwatch SAS</a> · Bucaramanga, Colombia
        </p>
    </div>
</footer>

@endsection
