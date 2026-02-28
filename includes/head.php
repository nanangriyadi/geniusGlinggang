<?php if (!isset($pageTitle)) $pageTitle = 'LPQ At-Taqwa'; ?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — LPQ At-Taqwa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        sans: ['DM Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* =============================================
           CSS VARIABLES — TEMA GELAP (default)
        ============================================= */
        :root {
            --bg-base:        #0c0a09;
            --bg-surface:     #1c1917;
            --bg-card:        #1c1917;
            --bg-card-hover:  #292524;
            --bg-input:       #292524;
            --border:         #44403c;
            --border-soft:    #292524;
            --text-primary:   #f5f5f4;
            --text-secondary: #a8a29e;
            --text-muted:     #78716c;
            --text-faint:     #57534e;
            --nav-bg:         rgba(12,10,9,0.95);
            --nav-border:     rgba(68,64,60,0.6);
            --footer-bg:      #0c0a09;
            --accent:         #10b981;
            --accent-hover:   #34d399;
            --accent-subtle:  rgba(16,185,129,0.12);
            --accent-border:  rgba(16,185,129,0.3);
            --scrollbar-track:#1c1917;
            --blockquote-bg:  rgba(41,37,36,0.6);
            --sidebar-bg:     #1c1917;
            --gradient-hero:  radial-gradient(ellipse at 70% 30%, rgba(16,185,129,0.06) 0%, transparent 60%);
        }

        /* =============================================
           CSS VARIABLES — TEMA TERANG
        ============================================= */
        html.light {
            --bg-base:        #f9fafb;
            --bg-surface:     #ffffff;
            --bg-card:        #ffffff;
            --bg-card-hover:  #f3f4f6;
            --bg-input:       #f3f4f6;
            --border:         #d1d5db;
            --border-soft:    #e5e7eb;
            --text-primary:   #111827;
            --text-secondary: #374151;
            --text-muted:     #6b7280;
            --text-faint:     #9ca3af;
            --nav-bg:         rgba(249,250,251,0.95);
            --nav-border:     rgba(209,213,219,0.8);
            --footer-bg:      #111827;
            --accent:         #059669;
            --accent-hover:   #047857;
            --accent-subtle:  rgba(5,150,105,0.08);
            --accent-border:  rgba(5,150,105,0.25);
            --scrollbar-track:#e5e7eb;
            --blockquote-bg:  rgba(243,244,246,0.9);
            --sidebar-bg:     #ffffff;
            --gradient-hero:  radial-gradient(ellipse at 70% 30%, rgba(5,150,105,0.06) 0%, transparent 60%);
        }

        /* =============================================
           BASE
        ============================================= */
        * { transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease; }
        /* Jangan transisi pada transform supaya animasi hover tetap responsif */
        .card-hover, .card-hover * { transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease, transform 0.3s ease, box-shadow 0.3s ease !important; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
        }
        .font-display { font-family: 'Playfair Display', serif; }

        /* =============================================
           KOMPONEN UTAMA
        ============================================= */
        /* Navbar */
        #navbar {
            background: var(--nav-bg);
            border-bottom-color: var(--nav-border);
        }
        #navbar .brand-text { color: var(--text-primary); }
        #navbar .nav-link-item {
            color: var(--text-secondary);
        }
        #navbar .nav-link-item:hover,
        #navbar .nav-link-item.active {
            color: var(--accent);
        }
        #mobile-menu {
            background: var(--bg-surface);
            border-top-color: var(--border);
        }

        /* Cards */
        .theme-card {
            background: var(--bg-card);
            border-color: var(--border-soft);
        }
        .theme-card:hover {
            background: var(--bg-card-hover);
        }
        .theme-card-featured {
            background: var(--bg-card);
            border-color: var(--border);
        }

        /* Teks */
        .theme-text-primary   { color: var(--text-primary); }
        .theme-text-secondary { color: var(--text-secondary); }
        .theme-text-muted     { color: var(--text-muted); }
        .theme-text-faint     { color: var(--text-faint); }
        .theme-accent         { color: var(--accent); }

        /* Border */
        .theme-border      { border-color: var(--border); }
        .theme-border-soft { border-color: var(--border-soft); }

        /* Bg */
        .theme-bg-base    { background-color: var(--bg-base); }
        .theme-bg-surface { background-color: var(--bg-surface); }
        .theme-bg-card    { background-color: var(--bg-card); }
        .theme-bg-input   { background-color: var(--bg-input); }

        /* Blockquote */
        .theme-blockquote {
            background: var(--blockquote-bg);
            border-left-color: var(--accent);
        }

        /* Sidebar */
        .theme-sidebar {
            background: var(--sidebar-bg);
            border-color: var(--border-soft);
        }

        /* Accent badge */
        .theme-badge-accent {
            background: var(--accent-subtle);
            color: var(--accent);
        }

        /* Footer */
        .page-footer {
            background: var(--footer-bg);
            border-top-color: var(--border);
        }
        /* Footer teks selalu terang karena bg footer selalu gelap */
        .page-footer * { transition: none; }
        .page-footer { color: #a8a29e; }
        .page-footer h3, .page-footer h5, .page-footer h6 { color: #f5f5f4; }
        .page-footer a { color: #a8a29e; }
        .page-footer a:hover { color: #34d399; }
        .page-footer .footer-copy { color: #78716c; }

        /* Hero gradient */
        .hero-gradient::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gradient-hero);
            pointer-events: none;
        }

        /* =============================================
           ANIMASI
        ============================================= */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes shimmer {
            0%   { background-position: -200% center; }
            100% { background-position:  200% center; }
        }
        @keyframes spinSlow {
            to { transform: rotate(360deg); }
        }
        .animate-fade-in-up         { animation: fadeInUp 0.7s ease forwards; }
        .animate-fade-in-up-delay   { animation: fadeInUp 0.7s ease 0.2s forwards; opacity: 0; }
        .animate-fade-in-up-delay-2 { animation: fadeInUp 0.7s ease 0.4s forwards; opacity: 0; }

        .shimmer-text {
            background: linear-gradient(90deg, var(--accent) 0%, var(--accent-hover) 40%, var(--accent) 80%, var(--accent-hover) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s linear infinite;
        }

        /* =============================================
           KARTU HOVER
        ============================================= */
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); }

        .arabic-text { font-family: 'Traditional Arabic','Scheherazade New',serif; direction: rtl; }

        /* =============================================
           SCROLLBAR
        ============================================= */
        ::-webkit-scrollbar       { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 3px; }

        /* =============================================
           TOMBOL TOGGLE TEMA
        ============================================= */
        #theme-toggle {
            position: relative;
            width: 52px;
            height: 28px;
            border-radius: 9999px;
            cursor: pointer;
            background: var(--bg-input);
            border: 1.5px solid var(--border);
            flex-shrink: 0;
            transition: background 0.3s, border-color 0.3s;
        }
        #theme-toggle-knob {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            border-radius: 9999px;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.35s cubic-bezier(.34,1.56,.64,1);
            font-size: 11px;
            line-height: 1;
        }
        html.light #theme-toggle-knob {
            transform: translateX(24px);
        }

        /* =============================================
           LIGHT MODE OVERRIDES untuk Tailwind hard-coded classes
           (karena Tailwind CDN tidak bisa di-purge dinamis,
            kita override warna stone yang sudah di-hardcode di PHP)
        ============================================= */
        html.light .text-stone-100 { color: var(--text-primary) !important; }
        html.light .text-stone-200 { color: var(--text-primary) !important; }
        html.light .text-stone-300 { color: var(--text-secondary) !important; }
        html.light .text-stone-400 { color: var(--text-muted) !important; }
        html.light .text-stone-500 { color: var(--text-faint) !important; }
        html.light .text-stone-600 { color: var(--text-faint) !important; }
        html.light .text-white     { color: var(--text-primary) !important; }

        html.light .bg-stone-950   { background-color: var(--bg-base) !important; }
        html.light .bg-stone-900   { background-color: var(--bg-card) !important; }
        html.light .bg-stone-800   { background-color: var(--bg-input) !important; }
        html.light .bg-stone-800\/50 { background-color: rgba(243,244,246,0.8) !important; }

        html.light .border-stone-800  { border-color: var(--border-soft) !important; }
        html.light .border-stone-700  { border-color: var(--border) !important; }

        html.light .bg-stone-950\/95   { background: var(--nav-bg) !important; }
        html.light .border-stone-800\/60 { border-color: var(--nav-border) !important; }

        /* Navbar mobile */
        html.light #mobile-menu { background: var(--bg-surface) !important; }

        /* Cards gradient override */
        html.light .bg-gradient-to-br { background: var(--bg-card) !important; }
        html.light .from-stone-900    { --tw-gradient-from: var(--bg-card); }
        html.light .from-emerald-900\/30 { --tw-gradient-from: rgba(5,150,105,0.05); }
        html.light .to-stone-900\/50  { --tw-gradient-to: var(--bg-card); }

        /* Hover states */
        html.light .hover\:bg-stone-800:hover  { background-color: var(--bg-input) !important; }
        html.light .hover\:bg-stone-700:hover  { background-color: var(--border-soft) !important; }
        html.light .hover\:border-emerald-500:hover { border-color: var(--accent) !important; }

        /* Stat cards */
        html.light .bg-stone-900.border.border-stone-800 {
            background: var(--bg-card) !important;
            border-color: var(--border-soft) !important;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }

        /* Article blockquote */
        html.light .bg-stone-800\/50 {
            background: rgba(243,244,246,0.9) !important;
        }

        /* Artikel teks konten */
        html.light .text-stone-300 { color: var(--text-secondary) !important; }

        /* Arsip accordion */
        html.light .hover\:bg-stone-800\/50:hover { background: var(--bg-card-hover) !important; }

        /* Struktur border themed */
        html.light .border-stone-700 { border-color: var(--border) !important; }

        /* Kegiatan section */
        html.light .bg-grey, html.light section { background-color: transparent; }
    </style>

    <script>
        // Jalankan SEBELUM render untuk hindari flash
        (function() {
            var saved = localStorage.getItem('lpq-theme') || 'dark';
            document.documentElement.className = saved;
        })();
    </script>
</head>
<body style="background-color:var(--bg-base); color:var(--text-primary);" class="antialiased">