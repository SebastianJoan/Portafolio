<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CV — Joan Sebastián Giraldo Morales</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent: #D97706;
            --text: #111827;
            --muted: #6B7280;
            --border: #E5E7EB;
            --bg: #ffffff;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text);
            background: #F3F4F6;
        }

        /* ---- Print button bar ---- */
        .print-bar {
            background: #1F2937;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .print-bar p {
            color: #9CA3AF;
            font-size: 13px;
        }
        .print-bar a {
            color: #9CA3AF;
            font-size: 13px;
            text-decoration: underline;
        }
        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
        }
        .btn-print:hover { background: #B45309; }

        /* ---- CV wrapper ---- */
        .cv-page {
            max-width: 800px;
            margin: 24px auto;
            background: var(--bg);
            padding: 56px 64px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 4px 16px rgba(0,0,0,0.08);
        }

        /* ---- Header ---- */
        .cv-header { margin-bottom: 32px; border-bottom: 2px solid var(--accent); padding-bottom: 24px; }
        .cv-header h1 { font-size: 28px; font-weight: 700; letter-spacing: -0.5px; color: var(--text); line-height: 1.2; }
        .cv-header .title { font-size: 15px; font-weight: 500; color: var(--accent); margin-top: 4px; margin-bottom: 14px; }
        .cv-contacts { display: flex; flex-wrap: wrap; gap: 6px 20px; font-size: 13px; color: var(--muted); }
        .cv-contacts a { color: var(--muted); text-decoration: none; }
        .cv-contacts a:hover { color: var(--accent); }
        .cv-contacts span { display: inline-flex; align-items: center; gap: 5px; }

        /* ---- Sections ---- */
        .cv-section { margin-bottom: 28px; }
        .cv-section h2 {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--accent);
            border-bottom: 1px solid var(--border);
            padding-bottom: 6px;
            margin-bottom: 16px;
        }

        /* ---- Summary ---- */
        .cv-summary p { font-size: 14px; color: #374151; line-height: 1.7; }

        /* ---- Experience ---- */
        .cv-job { margin-bottom: 20px; }
        .cv-job:last-child { margin-bottom: 0; }
        .cv-job-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 2px; }
        .cv-job h3 { font-size: 14px; font-weight: 700; color: var(--text); }
        .cv-job-date { font-size: 12px; color: var(--muted); white-space: nowrap; flex-shrink: 0; }
        .cv-job-company { font-size: 13px; color: var(--accent); font-weight: 500; margin-bottom: 6px; }
        .cv-job-company a { color: var(--accent); text-decoration: none; }
        .cv-job p { font-size: 13px; color: #4B5563; margin-bottom: 6px; line-height: 1.6; }
        .cv-job ul { padding-left: 18px; }
        .cv-job ul li { font-size: 13px; color: #4B5563; margin-bottom: 4px; line-height: 1.6; }

        /* ---- Skills ---- */
        .skills-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .skill-row { display: flex; gap: 8px; align-items: baseline; }
        .skill-label { font-size: 12px; font-weight: 600; color: var(--text); min-width: 110px; flex-shrink: 0; }
        .skill-value { font-size: 13px; color: #4B5563; }

        /* ---- Education ---- */
        .cv-edu { margin-bottom: 10px; }
        .cv-edu:last-child { margin-bottom: 0; }
        .cv-edu h3 { font-size: 13px; font-weight: 700; color: var(--text); }
        .cv-edu p { font-size: 13px; color: var(--muted); }

        /* ---- Courses ---- */
        .courses-list { font-size: 13px; color: #4B5563; line-height: 1.8; }

        /* ---- References ---- */
        .refs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .ref-item h4 { font-size: 13px; font-weight: 600; color: var(--text); }
        .ref-item p { font-size: 12px; color: var(--muted); }

        /* ---- Footer ---- */
        .cv-footer { margin-top: 32px; padding-top: 16px; border-top: 1px solid var(--border); text-align: center; font-size: 12px; color: var(--muted); }
        .cv-footer a { color: var(--muted); }

        /* ============ PRINT ============ */
        @media print {
            body { background: white; font-size: 12px; }
            .print-bar { display: none !important; }
            .cv-page {
                max-width: 100%;
                margin: 0;
                padding: 20mm 18mm;
                box-shadow: none;
            }
            .cv-header h1 { font-size: 22px; }
            .refs-grid { grid-template-columns: 1fr 1fr; }
            a { color: inherit !important; text-decoration: none !important; }
            .cv-section { page-break-inside: avoid; }
            .cv-job { page-break-inside: avoid; }
        }

        @page {
            size: A4;
            margin: 0;
        }
    </style>
</head>
<body>

<div class="print-bar">
    <p>CV · Joan Sebastián Giraldo Morales &nbsp;·&nbsp; <a href="/">← Volver al portafolio</a></p>
    <button class="btn-print" onclick="window.print()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Descargar / Imprimir PDF
    </button>
</div>

<div class="cv-page">
    @yield('content')
</div>

</body>
</html>
