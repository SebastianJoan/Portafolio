<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">

    {{-- SEO --}}
    <title>Joan Sebastian Giraldo Morales — Full Stack Developer Laravel & React</title>
    <meta name="description" content="Full Stack Developer con 6 años de experiencia en Laravel y React. Especializado en sistemas empresariales, e-commerce y aplicaciones web de alto rendimiento. Disponible para trabajo remoto desde Bucaramanga, Colombia.">
    <meta name="keywords" content="Full Stack Developer, Laravel, React, TypeScript, Bucaramanga, Colombia, trabajo remoto, desarrollador web">
    <meta name="author" content="Joan Sebastian Giraldo Morales">
    <link rel="canonical" href="{{ url('/') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Joan Sebastian Giraldo Morales — Full Stack Developer">
    <meta property="og:description" content="Full Stack Developer con 6 años de experiencia en Laravel y React. Disponible para trabajo remoto desde Bucaramanga, Colombia.">
    <meta property="og:locale" content="es_CO">
    <meta property="og:site_name" content="Joan Sebastian Giraldo Morales">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Joan Sebastian Giraldo Morales — Full Stack Developer">
    <meta name="twitter:description" content="Full Stack Developer con 6 años de experiencia en Laravel y React. Disponible para trabajo remoto desde Bucaramanga, Colombia.">

    {{-- Favicon --}}
    <link rel="icon" href="/favicon.ico" sizes="any">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300;12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css'])

    {{-- JSON-LD Schema.org Person --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Person",
        "name": "Joan Sebastian Giraldo Morales",
        "jobTitle": "Full Stack Developer",
        "description": "Full Stack Developer con 6 años de experiencia especializado en Laravel y React. Disponible para trabajo remoto.",
        "url": "{{ url('/') }}",
        "address": {
            "@@type": "PostalAddress",
            "addressLocality": "Bucaramanga",
            "addressCountry": "CO"
        },
        "knowsAbout": ["Laravel", "React", "TypeScript", "MySQL", "Docker", "AWS", "PHP", "JavaScript"],
        "sameAs": [
            "https://www.linkedin.com/in/sgiraldomor/",
            "https://github.com/SebastianJoan"
        ]
    }
    </script>
</head>
<body class="bg-[#0C0A09] text-[#FDF8F0] font-body antialiased">

    {{-- Skip to content --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-[#F59E0B] focus:text-[#0C0A09] focus:px-4 focus:py-2 focus:rounded focus:font-semibold">
        Saltar al contenido principal
    </a>

    @yield('content')

</body>
</html>
