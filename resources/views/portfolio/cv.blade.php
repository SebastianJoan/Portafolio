@extends('layouts.cv')

@section('content')

{{-- HEADER --}}
<header class="cv-header">
    <h1>Joan Sebastián Giraldo Morales</h1>
    <p class="title">Ingeniero de Sistemas · Full Stack Developer · CTO &amp; Cofundador Overwatch SAS</p>
    <div class="cv-contacts">
        <span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2"/><path d="M22 6l-10 7L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <a href="mailto:cto@overwatch.com.co">cto@overwatch.com.co</a>
        </span>
        <span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="2"/></svg>
            302 364 1857
        </span>
        <span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="2"/></svg>
            Bucaramanga, Santander, Colombia
        </span>
        <span>
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <a href="https://sgiraldomor.dev" target="_blank">sgiraldomor.dev</a>
        </span>
        <span>
            <a href="https://linkedin.com/in/sgiraldomor" target="_blank">LinkedIn: /in/sgiraldomor</a>
        </span>
        <span>
            <a href="https://github.com/SebastianJoan" target="_blank">GitHub: /SebastianJoan</a>
        </span>
    </div>
</header>

{{-- PERFIL PROFESIONAL --}}
<section class="cv-section cv-summary">
    <h2>Perfil profesional</h2>
    <p>
        Ingeniero de Sistemas con más de 5 años de experiencia como desarrollador full stack y líder técnico.
        Cofundador y CTO de Overwatch SAS, empresa de software donde diseño, desarrollo y despliego
        sistemas a medida y productos SaaS propios. En GSI Group (sector oil &amp; gas) lideré el área de TI
        y desarrollé de punta a punta el sistema CMMS para gestión de mantenimiento de activos, trazabilidad
        e historial de actividades. Trabajo con PHP/Laravel, React, Node.js, Flutter y MySQL desde el
        modelado de datos y las APIs hasta el frontend y el despliegue en servidor.
        Disponible para trabajo remoto o presencial en Bucaramanga.
    </p>
</section>

{{-- EXPERIENCIA LABORAL --}}
<section class="cv-section">
    <h2>Experiencia laboral</h2>

    <div class="cv-job">
        <div class="cv-job-header">
            <h3>Fundador y CTO — Overwatch SAS</h3>
            <span class="cv-job-date">Feb 2026 – actualidad</span>
        </div>
        <p class="cv-job-company"><a href="https://overwatch.com.co" target="_blank">overwatch.com.co</a> · Barrancabermeja, Santander</p>
        <p>Empresa de desarrollo de software. Construyo sistemas propios y para clientes, analizando cada problema para diseñar la solución técnica apropiada.</p>
        <ul>
            <li><strong>Onnion</strong> (<a href="https://onnion.com.co" target="_blank">onnion.com.co</a>) — SaaS de gestión integral para restaurantes: POS, pantalla de cocina, inventario en tiempo real, pagos (efectivo, tarjeta, Nequi, Daviplata), menú QR, fidelización y analytics.</li>
            <li><strong>VECTO</strong> (<a href="https://vecto.com.co" target="_blank">vecto.com.co</a>) — SaaS de gestión de flotas vehiculares con GPS en tiempo real, mantenimiento predictivo con IA, monitoreo de combustible, gestión de conductores y reportes de rentabilidad por vehículo.</li>
            <li><strong>Crystal3D</strong> (<a href="https://crystal3d.overwatch.com.co" target="_blank">crystal3d.overwatch.com.co</a>) — Plataforma de aprendizaje basada en gemelos digitales 3D con animaciones paso a paso para capacitación técnica industrial.</li>
            <li><strong>STEI-JR</strong> (<a href="https://steijr.com" target="_blank">steijr.com</a>) — Sistema de gestión de reportes de campo para empresa de instrumentación industrial: activos, pruebas hidrostáticas, calibraciones y generación automática de informes técnicos.</li>
            <li><strong>ASUSERVICIOS</strong> (<a href="https://asuserviciosss.com" target="_blank">asuserviciosss.com</a>) — Web corporativa con CMS editable, sistema de tickets y gestión de PQRS.</li>
            <li><strong>OVGameJam</strong> (<a href="https://ovgamejam.com" target="_blank">ovgamejam.com</a>) — Plataforma del evento comunitario de desarrollo de videojuegos en Barrancabermeja.</li>
            <li><strong>Turismo BCA</strong> — App web y móvil de turismo para Barrancabermeja con visor AR 3D y rutas interactivas.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <h3>Líder de TI y Desarrollador Full Stack — GSI Group</h3>
            <span class="cv-job-date">Dic 2021 – Feb 2026</span>
        </div>
        <p class="cv-job-company">Barrancabermeja, Santander · Sector oil &amp; gas</p>
        <p>Empresa de mantenimiento y reparación de equipos y maquinaria para el sector oil &amp; gas.</p>
        <ul>
            <li>Lideré el área de TI de la empresa durante más de 4 años.</li>
            <li>Desarrollé el sistema CMMS (GEMA): gestión de mantenimientos de activos, trazabilidad de la información e historial de actividades. Arquitectura multi-tenancy con 175 modelos Eloquent, 234 migraciones, integración AWS S3, notificaciones en tiempo real via Pusher, generación de reportes PDF/Word/Excel y API REST para app móvil.</li>
            <li>Stack completo: modelado de base de datos MySQL, lógica de negocio en Laravel/PHP, interfaces en React, despliegue y mantenimiento en producción.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <h3>Practicante de Sistemas — Informática, redes y programación</h3>
            <span class="cv-job-date">Mar – Abr 2021</span>
        </div>
        <p class="cv-job-company">Caja de Compensación Familiar de Barrancabermeja (CAFABA)</p>
        <ul>
            <li>Apoyó el rediseño y desarrollo del aplicativo web TUCAFI para trabajadores y empresas.</li>
            <li>Diagnóstico, mantenimiento y reparación de computadores de las oficinas.</li>
            <li>Soporte a usuarios de la plataforma académica Q10 del instituto técnico.</li>
        </ul>
    </div>

    <div class="cv-job">
        <div class="cv-job-header">
            <h3>Apoyo a la gestión (prestación de servicios) — Alcaldía Distrital de Barrancabermeja</h3>
            <span class="cv-job-date">Ago 2019 – Nov 2020</span>
        </div>
        <p class="cv-job-company">Instituto de Promoción Social — FORCAP</p>
        <ul>
            <li>Diseño y desarrollo de la página web del FORCAP (2020).</li>
            <li>Asesoría en plataformas digitales para el programa Experiencia Cero del distrito (2020).</li>
            <li>Supervisión de contratos de apoyo a comunidades vulnerables y logística de capacitaciones y eventos (2019).</li>
        </ul>
    </div>

</section>

{{-- HABILIDADES TÉCNICAS --}}
<section class="cv-section">
    <h2>Habilidades técnicas</h2>
    <div class="skills-grid">
        <div class="skill-row">
            <span class="skill-label">Backend</span>
            <span class="skill-value">PHP, Laravel, Node.js, APIs REST</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Frontend</span>
            <span class="skill-value">React, Next.js, Inertia.js, TypeScript, JavaScript, HTML/CSS, Tailwind CSS</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Móvil</span>
            <span class="skill-value">Flutter (Dart)</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Bases de datos</span>
            <span class="skill-value">MySQL, SQL, diseño de esquemas, migraciones</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Infraestructura</span>
            <span class="skill-value">Docker, despliegue en servidor Linux, Git, AWS S3, NPM</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Herramientas</span>
            <span class="skill-value">Figma, Terminal Linux, GitHub, Pusher/WebSockets</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Gestión</span>
            <span class="skill-value">Levantamiento de requerimientos, liderazgo de TI, dirección de proyectos</span>
        </div>
        <div class="skill-row">
            <span class="skill-label">Idiomas</span>
            <span class="skill-value">Español (nativo) · Inglés (básico — lectura técnica)</span>
        </div>
    </div>
</section>

{{-- EDUCACIÓN --}}
<section class="cv-section">
    <h2>Educación</h2>

    <div class="cv-edu">
        <h3>Ingeniería de Sistemas</h3>
        <p>Universidad de Investigación y Desarrollo (UDI) · Barrancabermeja · 2016 – 2021</p>
    </div>

    <div class="cv-edu">
        <h3>Técnico en Redes de Datos &amp; Instalador de Fibra Óptica</h3>
        <p>Fundación Carlos Slim — Capacítate para el Empleo · 2018</p>
    </div>

    <div class="cv-edu">
        <h3>Bachillerato</h3>
        <p>Instituto de Promoción Social · Piedecuesta, Santander · 2015</p>
    </div>
</section>

{{-- FORMACIÓN COMPLEMENTARIA --}}
<section class="cv-section">
    <h2>Formación complementaria</h2>
    <p class="courses-list">
        Platzi: Fundamentos de Node.js · Introducción al Desarrollo Backend · Flutter · Frontend Developer ·
        Responsive Design Mobile First · JavaScript Engine (V8) y el Navegador · Introducción al Despliegue de Aplicaciones ·
        Gestión de Dependencias con NPM · Terminal y Línea de Comandos · Figma y Figma Avanzado ·
        Seguridad Informática para Empresas · Redes Informáticas de Internet · Programación Básica ·
        Algoritmos y Pensamiento Lógico · JavaScript Básico
    </p>
</section>


<div class="cv-footer">
    <p>Joan Sebastián Giraldo Morales · <a href="mailto:cto@overwatch.com.co">cto@overwatch.com.co</a> · <a href="https://sgiraldomor.dev">sgiraldomor.dev</a></p>
</div>

@endsection
