<!DOCTYPE html>
<html lang="es" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VoluntMatch Cusco • Ecosistema Universitario de Proyección Social</title>
    <link rel="icon" type="image/png" href="https://i.postimg.cc/43YJt89w/logo-removebg-preview.png">
    
    <!-- Tailwind CSS + Icons + SweetAlert2 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Librerías 3D, Parallax, Tilt y Mapas Leaflet -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { 400: '#10b981', 500: '#059669', 600: '#047857' },
                        cyanNeon: { 400: '#0891b2', 500: '#06b6d4' },
                        amberGlow: { 400: '#d97706', 500: '#f59e0b' }
                    }
                }
            }
        }
    </script>
    <style>
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.08);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease, box-shadow 0.35s ease;
        }
        .glass-card:hover {
            border-color: rgba(5, 150, 105, 0.45);
            box-shadow: 0 18px 40px -15px rgba(5, 150, 105, 0.16);
        }

        html:not(.dark) main .text-white { color: #0f172a !important; }
        html:not(.dark) main .text-slate-100 { color: #0f172a !important; }
        html:not(.dark) main .text-slate-200 { color: #1e293b !important; }
        html:not(.dark) main .text-slate-300 { color: #334155 !important; }
        html:not(.dark) main .text-slate-400 { color: #475569 !important; }
        html:not(.dark) main .text-slate-500 { color: #475569 !important; }

        html:not(.dark) main [class*="bg-[#0"],
        html:not(.dark) main [class*="bg-slate-950"],
        html:not(.dark) main [class*="bg-slate-900"] {
            background-color: #ffffff !important;
        }
        html:not(.dark) main [class*="bg-slate-800"] {
            background-color: #f1f5f9 !important;
        }
        html:not(.dark) main [class*="bg-white/[0.0"],
        html:not(.dark) main [class*="bg-white/5"],
        html:not(.dark) main [class*="bg-white/10"] {
            background-color: #f8fafc !important;
        }

        html:not(.dark) main input,
        html:not(.dark) main select,
        html:not(.dark) main textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        html:not(.dark) main input::placeholder,
        html:not(.dark) main textarea::placeholder {
            color: #64748b !important;
        }

        html:not(.dark) main thead,
        html:not(.dark) main thead tr,
        html:not(.dark) main th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            border-color: #cbd5e1 !important;
        }
        html:not(.dark) main tbody tr {
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) main tbody tr:hover {
            background-color: #f8fafc !important;
        }

        html:not(.dark) main [class*="from-[#05070d]"],
        html:not(.dark) main [class*="from-slate-950"],
        html:not(.dark) main [class*="from-slate-900"] {
            --tw-gradient-from: rgba(248, 250, 252, 0.96) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to) !important;
        }
        html:not(.dark) main [class*="via-[#05070d]"],
        html:not(.dark) main [class*="via-slate-950"],
        html:not(.dark) main [class*="via-slate-900"] {
            --tw-gradient-via: rgba(255, 255, 255, 0.92) !important;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-via), var(--tw-gradient-to) !important;
        }
        html:not(.dark) main [class*="to-[#05070d]"],
        html:not(.dark) main [class*="to-slate-950"],
        html:not(.dark) main [class*="to-slate-900"] {
            --tw-gradient-to: rgba(241, 245, 249, 0.94) !important;
        }

        html:not(.dark) main [class*="border-slate-800"],
        html:not(.dark) main [class*="border-slate-700"],
        html:not(.dark) main [class*="border-white/"] {
            border-color: rgba(15, 23, 42, 0.14) !important;
        }

        html:not(.dark) main .text-brand-300,
        html:not(.dark) main .text-brand-400,
        html:not(.dark) main .text-emerald-300,
        html:not(.dark) main .text-emerald-400 { color: #047857 !important; }

        html:not(.dark) main .text-cyanNeon-300,
        html:not(.dark) main .text-cyanNeon-400,
        html:not(.dark) main .text-cyan-300,
        html:not(.dark) main .text-cyan-400 { color: #0e7490 !important; }

        html:not(.dark) main .text-amberGlow-300,
        html:not(.dark) main .text-amberGlow-400,
        html:not(.dark) main .text-amber-300,
        html:not(.dark) main .text-amber-400 { color: #b45309 !important; }

        html:not(.dark) main .text-rose-300,
        html:not(.dark) main .text-rose-400 { color: #be123c !important; }

        html:not(.dark) main .text-indigo-300,
        html:not(.dark) main .text-indigo-400,
        html:not(.dark) main .text-purple-300,
        html:not(.dark) main .text-purple-400 { color: #4338ca !important; }

        html:not(.dark) main .bg-emerald-600,
        html:not(.dark) main .bg-emerald-600 *,
        html:not(.dark) main .bg-emerald-500,
        html:not(.dark) main .bg-emerald-500 *,
        html:not(.dark) main .bg-teal-600,
        html:not(.dark) main .bg-teal-600 *,
        html:not(.dark) main .bg-cyan-600,
        html:not(.dark) main .bg-cyan-600 *,
        html:not(.dark) main .bg-rose-600,
        html:not(.dark) main .bg-rose-600 *,
        html:not(.dark) main .bg-blue-600,
        html:not(.dark) main .bg-blue-600 *,
        html:not(.dark) main .bg-indigo-600,
        html:not(.dark) main .bg-indigo-600 *,
        html:not(.dark) main .bg-amber-600,
        html:not(.dark) main .bg-amber-600 *,
        html:not(.dark) main .from-emerald-600,
        html:not(.dark) main .from-emerald-600 *,
        html:not(.dark) main .from-cyan-600,
        html:not(.dark) main .from-cyan-600 *,
        html:not(.dark) main a.bg-slate-900,
        html:not(.dark) main a.bg-slate-900 * {
            color: #ffffff !important;
        }
        html:not(.dark) main a.bg-slate-900 {
            background-color: #0f172a !important;
        }

        html:not(.dark) .swal2-popup {
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
        }
        html:not(.dark) .swal2-title,
        html:not(.dark) .swal2-html-container {
            color: #0f172a !important;
        }
        html.dark .swal2-popup {
            background: #0f172a !important;
            color: #f1f5f9 !important;
            border: 1px solid #334155 !important;
        }
        html.dark .swal2-title,
        html.dark .swal2-html-container {
            color: #f1f5f9 !important;
        }

        html.dark body {
            background-color: #020617;
            color: #e2e8f0;
        }
        html.dark .glass-card {
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.09);
            box-shadow: none;
        }
        html.dark .glass-card:hover {
            border-color: rgba(52, 211, 153, 0.35);
            box-shadow: 0 18px 45px -15px rgba(16, 185, 129, 0.22);
        }

        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .marquee-wrapper:hover .marquee-track {
            animation-play-state: paused;
        }

        @keyframes floatBot {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .bot-float {
            animation: floatBot 3.4s ease-in-out infinite;
        }

        @keyframes orbitSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .bot-orbit-ring {
            animation: orbitSpin 6s linear infinite;
        }

        @keyframes botPulseGlow {
            0%, 100% { box-shadow: 0 6px 20px rgba(5, 150, 105, 0.22), 0 0 25px rgba(6, 182, 212, 0.15); }
            50% { box-shadow: 0 8px 28px rgba(5, 150, 105, 0.4), 0 0 40px rgba(6, 182, 212, 0.3); }
        }
        .bot-glow-btn {
            animation: botPulseGlow 3s ease-in-out infinite;
        }

        @keyframes chatPanelOpen {
            0% { opacity: 0; transform: translateY(18px) scale(0.94); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .chat-panel-anim {
            animation: chatPanelOpen 0.32s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transform-origin: bottom right;
        }

        @keyframes msgPopIn {
            0% { opacity: 0; transform: translateY(10px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .chat-msg-anim {
            animation: msgPopIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -75%;
            width: 50%;
            height: 200%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: rotate(25deg);
            transition: left 0.65s ease;
            pointer-events: none;
        }
        .btn-shine:hover::after {
            left: 135%;
        }

        .nav-link-anim {
            position: relative;
        }
        .nav-link-anim::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0%;
            height: 2px;
            border-radius: 999px;
            background: linear-gradient(90deg, #059669, #0891b2);
            transition: width 0.3s ease;
        }
        .nav-link-anim:hover::after,
        .nav-link-active::after {
            width: 100%;
        }

        #chatbot-mensajes::-webkit-scrollbar { width: 5px; }
        #chatbot-mensajes::-webkit-scrollbar-track { background: rgba(148, 163, 184, 0.15); }
        #chatbot-mensajes::-webkit-scrollbar-thumb { background: rgba(5, 150, 105, 0.4); border-radius: 999px; }
    </style>
    <script src="{{ asset('js/voluntmatch-i18n.js') }}"></script>
    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-200 antialiased min-h-screen flex flex-col">

    <!-- HALO DE LUZ INTERACTIVO QUE SIGUE EL CURSOR -->
    <div id="cursor-ambient-glow" class="pointer-events-none fixed inset-0 z-0 transition-opacity duration-500 opacity-0 hidden md:block"></div>

    @php
        $authUser = Auth::user();
        $authRol = $authUser ? ($authUser->rol ?? $authUser->tipo_usuario ?? 'voluntario') : 'guest';
        $esAdmin = $authUser && ($authRol === 'admin' || $authUser->email === 'admin@voluntmatch.edu.pe');
        $botAvatarUrl = 'https://i.postimg.cc/ZnFw58cV/0e85b099-bb9b-4769-a4be-5d1932f26711-removebg-preview.png';

        $primerNombre = $authUser ? explode(' ', trim($authUser->name))[0] : '';
        $rolEtiqueta = match($authRol) {
            'organizacion', 'ong' => 'ONG',
            'admin' => 'Admin',
            default => 'Voluntario',
        };
    @endphp

    <!-- NAVBAR PRINCIPAL LIMPIO -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-slate-950/90 backdrop-blur-xl border-b border-slate-200 dark:border-slate-800/80 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('index') }}" class="flex items-center gap-2.5 group shrink-0">
                <img src="https://i.postimg.cc/43YJt89w/logo-removebg-preview.png" alt="VoluntMatch" class="w-9 h-9 object-contain group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                <span class="font-black text-slate-900 dark:text-white text-lg tracking-tight group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">VoluntMatch</span>
                <span class="px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 font-mono text-[10px] font-bold">CUSCO</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600 dark:text-slate-300">
                <a href="{{ route('index') }}" class="nav-link-anim {{ request()->routeIs('index') ? 'text-emerald-600 dark:text-emerald-400 nav-link-active' : 'hover:text-emerald-600 dark:hover:text-emerald-400' }} transition-colors">Inicio</a>
                <a href="{{ route('oportunidades') }}" class="nav-link-anim {{ request()->routeIs('oportunidades') ? 'text-emerald-600 dark:text-emerald-400 nav-link-active' : 'hover:text-emerald-600 dark:hover:text-emerald-400' }} transition-colors">Oportunidades</a>
                <a href="{{ route('nosotros') }}" class="nav-link-anim {{ request()->routeIs('nosotros') ? 'text-emerald-600 dark:text-emerald-400 nav-link-active' : 'hover:text-emerald-600 dark:hover:text-emerald-400' }} transition-colors">Nosotros</a>
                <a href="{{ route('proceso') }}" class="nav-link-anim {{ request()->routeIs('proceso') ? 'text-emerald-600 dark:text-emerald-400 nav-link-active' : 'hover:text-emerald-600 dark:hover:text-emerald-400' }} transition-colors">Guía de Uso</a>
                <a href="{{ route('contacto') }}" class="nav-link-anim {{ request()->routeIs('contacto') ? 'text-emerald-600 dark:text-emerald-400 nav-link-active' : 'hover:text-emerald-600 dark:hover:text-emerald-400' }} transition-colors">Contacto</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <!-- SELECTOR DESPLEGABLE DE 3 IDIOMAS CON BANDERAS REALES -->
                <div class="relative vm-lang-dropdown">
                    <button type="button" onclick="toggleMenuIdioma(this)" title="Idioma / Language / Simi"
                            class="h-9 px-3 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 font-bold text-xs flex items-center gap-2 transition-all hover:scale-105">
                        <span data-lang-flag>
                            <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 20">
                                <rect width="10" height="20" x="0" fill="#D91023"/><rect width="10" height="20" x="10" fill="#FFFFFF"/><rect width="10" height="20" x="20" fill="#D91023"/>
                            </svg>
                        </span>
                        <span data-lang-name class="hidden sm:inline">Español</span>
                        <span data-lang-code class="px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 font-mono text-[10px] font-black">ES</span>
                        <i class="bi bi-chevron-down text-[10px] opacity-70"></i>
                    </button>

                    <div data-lang-menu class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl p-1.5 z-50 space-y-1">
                        <button type="button" data-lang-option="es" onclick="cambiarIdiomaSistema('es')"
                                class="w-full px-3 py-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 hover:bg-slate-100 dark:hover:bg-slate-800 text-left flex items-center justify-between gap-2 transition-colors">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 20">
                                    <rect width="10" height="20" x="0" fill="#D91023"/><rect width="10" height="20" x="10" fill="#FFFFFF"/><rect width="10" height="20" x="20" fill="#D91023"/>
                                </svg>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">Español</span>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-[10px] font-black">ES</span>
                                <i data-lang-check class="bi bi-check-lg text-emerald-600 dark:text-emerald-400 text-xs"></i>
                            </span>
                        </button>

                        <button type="button" data-lang-option="en" onclick="cambiarIdiomaSistema('en')"
                                class="w-full px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-left flex items-center justify-between gap-2 transition-colors">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 20">
                                    <rect width="30" height="20" fill="#B22234"/>
                                    <rect y="2.85" width="30" height="2.85" fill="#FFFFFF"/>
                                    <rect y="8.55" width="30" height="2.85" fill="#FFFFFF"/>
                                    <rect y="14.25" width="30" height="2.85" fill="#FFFFFF"/>
                                    <rect width="13" height="11.4" fill="#3C3B6E"/>
                                    <circle cx="3" cy="3" r="0.8" fill="#FFF"/><circle cx="6.5" cy="3" r="0.8" fill="#FFF"/><circle cx="10" cy="3" r="0.8" fill="#FFF"/>
                                    <circle cx="4.7" cy="5.7" r="0.8" fill="#FFF"/><circle cx="8.2" cy="5.7" r="0.8" fill="#FFF"/>
                                    <circle cx="3" cy="8.4" r="0.8" fill="#FFF"/><circle cx="6.5" cy="8.4" r="0.8" fill="#FFF"/><circle cx="10" cy="8.4" r="0.8" fill="#FFF"/>
                                </svg>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">English</span>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-[10px] font-black">EN</span>
                                <i data-lang-check class="bi bi-check-lg text-emerald-600 dark:text-emerald-400 text-xs opacity-0"></i>
                            </span>
                        </button>

                        <button type="button" data-lang-option="qu" onclick="cambiarIdiomaSistema('qu')"
                                class="w-full px-3 py-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-left flex items-center justify-between gap-2 transition-colors">
                            <span class="flex items-center gap-2.5">
                                <svg class="w-5 h-3.5 rounded-[3px] shadow-sm shrink-0 border border-black/10" viewBox="0 0 30 21">
                                    <rect y="0" width="30" height="3" fill="#E40303"/>
                                    <rect y="3" width="30" height="3" fill="#FF8C00"/>
                                    <rect y="6" width="30" height="3" fill="#FFED00"/>
                                    <rect y="9" width="30" height="3" fill="#008026"/>
                                    <rect y="12" width="30" height="3" fill="#004DFF"/>
                                    <rect y="15" width="30" height="3" fill="#24408E"/>
                                    <rect y="18" width="30" height="3" fill="#732982"/>
                                </svg>
                                <span class="text-xs font-bold text-slate-900 dark:text-white">Quechua Cusqueño</span>
                            </span>
                            <span class="flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-mono text-[10px] font-black">QU</span>
                                <i data-lang-check class="bi bi-check-lg text-emerald-600 dark:text-emerald-400 text-xs opacity-0"></i>
                            </span>
                        </button>
                    </div>
                </div>

                <button type="button" onclick="alternarTemaVisual()" title="Cambiar entre Modo Claro y Oscuro"
                        class="w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-900 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-amber-400 flex items-center justify-center transition-all hover:scale-105">
                    <i id="icono-tema-actual" class="bi bi-moon-stars-fill text-xs"></i>
                </button>

                @auth
                    <div class="flex items-center gap-2">
                        <!-- BOTÓN UNIFICADO: AVATAR + PRIMER NOMBRE + PERFIL -->
                        <a href="{{ route('home') }}"
                           title="Ir a mi Panel ({{ $authUser->name }})"
                           class="btn-shine inline-flex items-center gap-2 pl-1.5 pr-3.5 py-1 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white border border-emerald-500 transition-all hover:scale-105 shadow-md shadow-emerald-600/20">
                            <span class="w-7 h-7 rounded-full bg-white text-emerald-700 font-black text-xs flex items-center justify-center uppercase shrink-0">
                                {{ mb_substr($primerNombre, 0, 1) }}
                            </span>
                            <span class="text-left leading-tight">
                                <span class="block text-xs font-black text-white max-w-[100px] truncate">
                                    {{ $primerNombre }}
                                </span>
                                <span class="hidden sm:block text-[9px] font-extrabold uppercase tracking-wider text-emerald-100">
                                    {{ $rolEtiqueta }}
                                </span>
                            </span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Cerrar Sesión" class="px-3.5 py-2 rounded-full bg-rose-50 hover:bg-rose-600 dark:bg-rose-500/15 dark:hover:bg-rose-500 border border-rose-200 dark:border-rose-500/35 text-rose-600 dark:text-rose-300 hover:text-white font-bold text-xs transition-all inline-flex items-center gap-1.5 hover:scale-105">
                                <i class="bi bi-box-arrow-right"></i>
                                <span class="hidden sm:inline">Salir</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:text-emerald-600 dark:hover:text-white transition-colors">Ingresar</a>
                    <a href="{{ route('registro') }}" class="btn-shine px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-500 dark:bg-white dark:hover:bg-emerald-400 text-white dark:text-slate-950 font-black text-xs transition-all hover:scale-105 shadow-md">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>

        <div class="md:hidden border-t border-slate-200 dark:border-slate-800/70 px-4 py-2 flex items-center justify-around text-[11px] font-bold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-950/95">
            <a href="{{ route('index') }}" class="hover:text-emerald-600">Inicio</a>
            <a href="{{ route('oportunidades') }}" class="hover:text-emerald-600">Oportunidades</a>
            <a href="{{ route('nosotros') }}" class="hover:text-emerald-600">Nosotros</a>
            <a href="{{ route('proceso') }}" class="hover:text-emerald-600">Guía</a>
            <a href="{{ route('contacto') }}" class="hover:text-emerald-600">Contacto</a>
        </div>
    </header>

    <!-- CONTENIDO DE CADA VISTA -->
    <main class="flex-1 relative z-10">
        @yield('content')
    </main>

    <!-- FOOTER INSTITUCIONAL -->
    <footer class="relative z-10 bg-white dark:bg-slate-950/95 border-t border-slate-200 dark:border-slate-800/90 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-slate-200 dark:border-slate-800/80">
                <div class="space-y-4">
                    <a href="{{ route('index') }}" class="flex items-center gap-2.5 group">
                        <img src="https://i.postimg.cc/43YJt89w/logo-removebg-preview.png" alt="VoluntMatch Cusco" class="w-9 h-9 object-contain group-hover:scale-105 transition-transform">
                        <span class="font-black text-slate-900 dark:text-white text-lg tracking-tight">VoluntMatch</span>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-700 dark:text-emerald-400 font-mono text-[10px] font-bold">CUSCO</span>
                    </a>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                        Ecosistema universitario de proyección social y voluntariado verificado en la Región Cusco. Conectamos talento estudiantil con ONGs aliadas mediante trazabilidad y certificación digital QR.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-slate-900 border border-emerald-200 dark:border-slate-800 text-[11px] font-mono text-emerald-700 dark:text-emerald-400">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Verificación QR Activa 24/7
                    </div>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 dark:text-white">Explorar Plataforma</h4>
                    <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                        <li><a href="{{ route('index') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-chevron-right text-[10px] text-emerald-600"></i> Inicio</a></li>
                        <li><a href="{{ route('oportunidades') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-chevron-right text-[10px] text-emerald-600"></i> Catálogo de Convocatorias</a></li>
                        <li><a href="{{ route('nosotros') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-chevron-right text-[10px] text-emerald-600"></i> Sobre Nosotros</a></li>
                        <li><a href="{{ route('proceso') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-chevron-right text-[10px] text-emerald-600"></i> Guía de Uso Paso a Paso</a></li>
                        <li><a href="{{ route('contacto') }}" class="hover:text-emerald-600 dark:hover:text-emerald-400 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-chevron-right text-[10px] text-emerald-600"></i> Mesa de Ayuda y Contacto</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 dark:text-white">Acceso al Sistema</h4>
                    <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-400">
                        @auth
                            <li><a href="{{ route('home') }}" class="hover:text-emerald-600 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-speedometer2 text-emerald-600"></i> Ir a Mi Panel de Control</a></li>
                            @if($authRol === 'voluntario' || $authRol === 'estudiante')
                                <li><a href="{{ route('constancia.consolidada') }}" class="hover:text-cyan-700 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-patch-check-fill text-cyan-600"></i> Récord Consolidado 100 Horas</a></li>
                            @elseif($authRol === 'organizacion' || $authRol === 'ong')
                                <li><a href="{{ route('ong.campana.crear') }}" class="hover:text-amber-700 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-plus-circle-fill text-amber-600"></i> Publicar Nueva Campaña</a></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="hover:text-rose-600 hover:translate-x-1 transition-all flex items-center gap-1.5 text-left">
                                        <i class="bi bi-box-arrow-right text-rose-600"></i> Cerrar Sesión
                                    </button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-emerald-600 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-box-arrow-in-right text-emerald-600"></i> Iniciar Sesión</a></li>
                            <li><a href="{{ route('registro-voluntario') }}" class="hover:text-cyan-700 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-mortarboard-fill text-cyan-600"></i> Registro Estudiante Voluntario</a></li>
                            <li><a href="{{ route('registro-organizacion') }}" class="hover:text-amber-700 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-building-check text-amber-600"></i> Registro Organización / ONG</a></li>
                        @endauth
                        <li><a href="{{ route('legal') }}" class="hover:text-emerald-600 hover:translate-x-1 transition-all flex items-center gap-1.5"><i class="bi bi-shield-lock text-slate-400"></i> Políticas y Términos de Uso</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-900 dark:text-white">Respaldo Académico</h4>
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-800 hover:border-emerald-400 transition-colors space-y-2">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/89/Logo_Universidad_Continental.png/240px-Logo_Universidad_Continental.png"
                                     onerror="this.src='https://i.postimg.cc/43YJt89w/logo-removebg-preview.png'"
                                     alt="Universidad Continental" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <span class="text-xs font-black text-slate-900 dark:text-white block">Universidad Continental</span>
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-semibold">Filial Cusco • Perú</span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-600 dark:text-slate-400 leading-relaxed">
                            Escuela Académico Profesional de Ingeniería de Sistemas e Informática • Proyección Social y Extensión Universitaria.
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-500">
                <p>© {{ date('Y') }} <strong class="text-slate-800 dark:text-slate-300">VoluntMatch Cusco</strong>. Todos los derechos reservados.</p>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 font-mono text-[11px] text-cyan-700 dark:text-cyan-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span> CUSCO • <span id="footer-reloj-cusco">{{ now()->format('H:i:s') }}</span>
                    </span>
                    <span><i class="bi bi-geo-alt-fill text-emerald-600 me-1"></i> Cusco, Perú (3,399 m s. n. m.)</span>
                    <a href="{{ route('legal') }}" class="hover:text-slate-800 dark:hover:text-slate-300 transition-colors">Privacidad &amp; Términos</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- CHATBOT FLOTANTE VOLUNTBOT -->
    @if(!$esAdmin)
    <div id="chatbot-widget" class="fixed bottom-6 right-6 z-50 flex flex-col items-end">
        <div id="chatbot-panel" class="hidden chat-panel-anim mb-3 w-[345px] sm:w-[400px] rounded-3xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-2xl border border-emerald-300 dark:border-cyan-500/45 shadow-2xl overflow-hidden">
            
            <div class="p-4 bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 border-b border-emerald-500/30 dark:border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative w-11 h-11 rounded-2xl bg-white/20 dark:bg-cyan-500/20 border border-white/40 dark:border-cyan-400/50 p-1 flex items-center justify-center shadow-lg shrink-0">
                        <span class="absolute inset-0 rounded-2xl border border-dashed border-white/70 dark:border-emerald-400/50 bot-orbit-ring pointer-events-none"></span>
                        <img src="{{ $botAvatarUrl }}" alt="VoluntBot Cusco" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-xs font-black text-white tracking-tight">VoluntBot Cusco</h4>
                            <span class="px-1.5 py-0.5 rounded bg-white/20 dark:bg-cyan-500/20 text-white dark:text-cyan-400 font-mono text-[9px] font-bold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-ping"></span> IA EN VIVO
                            </span>
                        </div>
                        <span class="text-[10px] text-emerald-50 dark:text-slate-400 block mt-0.5">
                            @if(!$authUser)
                                • Asistente VoluntMatch Cusco
                            @elseif($authRol === 'organizacion' || $authRol === 'ong')
                                • Soporte Institucional ONG
                            @else
                                • Coach Académico 100 Horas
                            @endif
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="reiniciarChatPublico()" title="Limpiar chat" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 dark:bg-slate-800/80 text-white dark:text-slate-400 flex items-center justify-center text-xs transition-all hover:rotate-180 duration-300">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button type="button" onclick="toggleChatbotPublico()" title="Cerrar" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-rose-500 dark:bg-slate-800/80 text-white dark:text-slate-400 flex items-center justify-center text-xs transition-colors">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <div class="p-3 bg-slate-50 dark:bg-slate-950/75 border-b border-slate-200 dark:border-slate-800/80 flex flex-wrap gap-1.5">
                @if(!$authUser)
                    <button type="button" onclick="enviarConsultaBot('¿Para qué sirve VoluntMatch Cusco?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-emerald-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        ¿Para qué sirve este sistema?
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Qué campañas activas hay en Cusco?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-cyan-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Campañas activas
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cómo crear cuenta de Voluntario y qué requisitos piden?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-emerald-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Crear cuenta Voluntario
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cómo registrar una ONG y qué RUC piden?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-amber-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Registrar ONG (RUC)
                    </button>
                @elseif($authRol === 'organizacion' || $authRol === 'ong')
                    <button type="button" onclick="enviarConsultaBot('¿Cómo publico una nueva campaña paso a paso?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-emerald-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Publicar nueva campaña
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cuántos estudiantes se han registrado en mis campañas?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-cyan-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Ver inscritos en mis campañas
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cómo valido horas y emito certificados QR?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-amber-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Validar horas y emitir QR
                    </button>
                @else
                    <button type="button" onclick="enviarConsultaBot('¿Cuántas horas tengo acumuladas y cuánto me falta?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-emerald-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        ¿Cuántas horas llevo?
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cómo postulo a una campaña en Cusco?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-cyan-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Cómo postular a campañas
                    </button>
                    <button type="button" onclick="enviarConsultaBot('¿Cómo descargo mi Certificado QR o Constancia Consolidada?')" class="px-2.5 py-1 rounded-full bg-white dark:bg-slate-900 hover:bg-emerald-50 border border-slate-200 dark:border-slate-700 text-[10px] font-bold text-slate-700 dark:text-slate-200 transition-all hover:scale-105">
                        Descargar Certificado QR
                    </button>
                @endif
            </div>

            <div id="chatbot-mensajes" class="p-4 space-y-3 h-64 overflow-y-auto text-xs bg-white dark:bg-transparent">
                <div class="chat-msg-anim p-3 rounded-2xl rounded-tl-sm bg-slate-100 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 leading-relaxed">
                    @if(!$authUser)
                        ¡Hola! Soy <strong class="text-emerald-600 dark:text-cyan-400">VoluntBot Cusco</strong>. Puedo explicarte para qué sirve la plataforma, qué requisitos necesitas para registrarte como <strong>Voluntario</strong> o como <strong>ONG</strong>, y cómo funcionan los certificados QR.
                    @elseif($authRol === 'organizacion' || $authRol === 'ong')
                        Hola, <strong class="text-amber-600 dark:text-amber-400">{{ $authUser->name }}</strong>. Soy <strong class="text-emerald-600 dark:text-cyan-400">VoluntBot Cusco</strong>; te ayudo a publicar campañas, ver cuántos estudiantes se han registrado en tus convocatorias, registrar avances de horas y emitir certificados QR.
                    @else
                        ¡Hola, <strong class="text-emerald-600 dark:text-emerald-400">{{ $authUser->name }}</strong>! Soy <strong class="text-emerald-600 dark:text-cyan-400">VoluntBot Cusco</strong>. Consúltame sobre tus horas acumuladas, campañas en Cusco o descarga de certificados QR.
                    @endif
                </div>
            </div>

            <form onsubmit="handleChatPublicoSubmit(event)" class="p-3 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/90 flex items-center gap-2">
                <input type="text" id="chatbot-input" required
                       placeholder="{{ !$authUser ? 'Pregunta sobre VoluntMatch Cusco...' : (($authRol === 'organizacion' || $authRol === 'ong') ? 'Ej. ¿Cuántos inscritos tengo en mis campañas?' : 'Ej. ¿Cómo llego a mis 100 horas?') }}"
                       class="flex-1 px-3.5 py-2.5 rounded-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white text-xs focus:border-emerald-500 focus:outline-none transition-colors">
                <button type="submit" id="chatbot-send-btn" class="btn-shine w-9 h-9 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 text-white font-black flex items-center justify-center shrink-0 hover:scale-110 transition-transform shadow-md">
                    <i class="bi bi-send-fill text-xs"></i>
                </button>
            </form>
        </div>

        <button id="chatbot-toggle" type="button" onclick="toggleChatbotPublico()" title="Abrir VoluntBot Cusco"
                class="bot-float bot-glow-btn group flex items-center gap-2.5 pl-2.5 pr-4 py-2 rounded-full bg-white dark:bg-slate-950/95 border-2 border-emerald-500 dark:border-cyan-400/80 hover:scale-105 transition-transform duration-300 shadow-xl">
            <span class="relative flex items-center justify-center w-11 h-11 rounded-full bg-emerald-50 dark:bg-cyan-500/25 border border-emerald-300 dark:border-cyan-400/50 p-1">
                <span class="absolute inset-0 rounded-full border border-dashed border-emerald-500/60 bot-orbit-ring pointer-events-none"></span>
                <img src="{{ $botAvatarUrl }}" alt="VoluntBot Cusco" class="w-full h-full object-contain group-hover:rotate-12 transition-transform duration-300">
                <span class="absolute -top-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 border-2 border-white dark:border-slate-950 animate-pulse"></span>
            </span>
            <div class="text-left">
                <span class="block text-xs font-black text-slate-900 dark:text-white leading-none group-hover:text-emerald-600 transition-colors">VoluntBot</span>
                <span class="block text-[9px] font-mono font-bold text-emerald-600 dark:text-cyan-400 mt-0.5">CUSCO AI</span>
            </div>
        </button>
    </div>
    @endif

    <!-- SCRIPTS GLOBALES -->
    <script>
        function aplicarTemaGuardado() {
            const tema = localStorage.getItem('vm_tema') || 'light';
            const html = document.getElementById('html-root');
            const icono = document.getElementById('icono-tema-actual');
            if (tema === 'dark') {
                html.classList.add('dark');
                if (icono) icono.className = 'bi bi-sun-fill text-xs';
            } else {
                html.classList.remove('dark');
                if (icono) icono.className = 'bi bi-moon-stars-fill text-xs';
            }
        }
        aplicarTemaGuardado();

        function alternarTemaVisual() {
            const html = document.getElementById('html-root');
            const esOscuro = html.classList.toggle('dark');
            localStorage.setItem('vm_tema', esOscuro ? 'dark' : 'light');
            const icono = document.getElementById('icono-tema-actual');
            if (icono) icono.className = esOscuro ? 'bi bi-sun-fill text-xs' : 'bi bi-moon-stars-fill text-xs';
        }

        window.__vmModalAbierto = false;
        window.vmConfirmar = async function(opciones) {
            if (window.__vmModalAbierto || (typeof Swal !== 'undefined' && Swal.isVisible())) {
                return false;
            }
            window.__vmModalAbierto = true;
            try {
                const res = await Swal.fire(Object.assign({
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'Cancelar'
                }, opciones));
                return !!res.isConfirmed;
            } finally {
                window.__vmModalAbierto = false;
            }
        };

        setInterval(() => {
            const el = document.getElementById('footer-reloj-cusco');
            if (el) {
                el.textContent = new Intl.DateTimeFormat('es-PE', {
                    timeZone: 'America/Lima', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
                }).format(new Date());
            }
        }, 1000);

        const ambientGlow = document.getElementById('cursor-ambient-glow');
        if (ambientGlow) {
            window.addEventListener('mousemove', (e) => {
                ambientGlow.style.opacity = '1';
                ambientGlow.style.background = `radial-gradient(650px circle at ${e.clientX}px ${e.clientY}px, rgba(5, 150, 105, 0.055), rgba(8, 145, 178, 0.03) 40%, transparent 75%)`;
            });
        }

        @if(!$esAdmin)
        function toggleChatbotPublico() {
            const panel = document.getElementById('chatbot-panel');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) {
                document.getElementById('chatbot-input').focus();
            }
        }

        function reiniciarChatPublico() {
            const box = document.getElementById('chatbot-mensajes');
            if (!box) return;
            box.innerHTML = `<div class="chat-msg-anim p-3 rounded-2xl rounded-tl-sm bg-slate-100 dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200">Conversación reiniciada. ¿En qué tema de <strong class="text-emerald-600 dark:text-cyan-400">VoluntMatch Cusco</strong> te ayudo ahora?</div>`;
        }

        function handleChatPublicoSubmit(e) {
            e.preventDefault();
            const inp = document.getElementById('chatbot-input');
            const texto = inp.value.trim();
            if (!texto) return;
            inp.value = '';
            enviarConsultaBot(texto);
        }

        async function enviarConsultaBot(pregunta) {
            const box = document.getElementById('chatbot-mensajes');
            const btn = document.getElementById('chatbot-send-btn');
            if (!box || !btn) return;

            const userDiv = document.createElement('div');
            userDiv.className = 'flex justify-end chat-msg-anim';
            userDiv.innerHTML = `<div class="max-w-[85%] px-3.5 py-2.5 rounded-2xl rounded-tr-sm bg-gradient-to-r from-emerald-600 to-teal-500 text-white font-semibold shadow-sm">${escapeBotHtml(pregunta)}</div>`;
            box.appendChild(userDiv);

            const typing = document.createElement('div');
            typing.className = 'flex justify-start chat-msg-anim';
            typing.innerHTML = `<div class="px-3.5 py-2 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-emerald-200 dark:border-cyan-500/30 text-emerald-700 dark:text-cyan-400 font-mono text-[11px] flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-bounce"></span><span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-bounce" style="animation-delay:0.15s"></span><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-bounce" style="animation-delay:0.3s"></span> Consultando IA Cusco...</div>`;
            box.appendChild(typing);
            box.scrollTop = box.scrollHeight;
            btn.disabled = true;

            try {
                const res = await fetch("{{ route('chatbot.preguntar') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        mensaje: pregunta,
                        pregunta: pregunta,
                        idioma: window.obtenerIdiomaActual ? window.obtenerIdiomaActual() : 'es'
                    })
                });
                const data = await res.json();
                typing.remove();

                const raw = data.respuesta || data.reply || 'No se pudo procesar la consulta en este momento.';
                const textoResp = raw
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/\*\*(.*?)\*\*/g, '<strong class="text-emerald-700 dark:text-cyan-400">$1</strong>')
                    .replace(/\*(.*?)\*/g, '<em>$1</em>')
                    .replace(/\n/g, '<br>');

                const botDiv = document.createElement('div');
                botDiv.className = 'flex justify-start chat-msg-anim';
                botDiv.innerHTML = `<div class="max-w-[90%] px-3.5 py-2.5 rounded-2xl rounded-tl-sm bg-slate-100 dark:bg-slate-800/95 border border-slate-200 dark:border-slate-700/90 text-slate-800 dark:text-slate-100 leading-relaxed shadow-sm">${textoResp}</div>`;
                box.appendChild(botDiv);
                box.scrollTop = box.scrollHeight;
            } catch (err) {
                typing.remove();
            } finally {
                btn.disabled = false;
            }
        }

        function escapeBotHtml(str) {
            const d = document.createElement('div');
            d.textContent = str;
            return d.innerHTML;
        }
        @endif

        @auth
        let __ultimoConteoNotif = null;
        let __sincronizandoNotif = false;
        async function sincronizarNotificacionesEnVivo() {
            if (__sincronizandoNotif) return;
            __sincronizandoNotif = true;
            const controller = new AbortController();
            const timerId = setTimeout(() => controller.abort(), 4000);
            try {
                const res = await fetch("{{ route('notificaciones.vivo') }}", {
                    headers: { 'Accept': 'application/json' },
                    signal: controller.signal
                });
                if (!res.ok) return;
                const data = await res.json();

                document.querySelectorAll('[data-notif-badge], #badge-notificaciones, #notif-badge').forEach(badge => {
                    badge.textContent = data.no_leidas;
                    if (data.no_leidas > 0) {
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                });

                const lista = document.querySelector('[data-notif-list], #lista-notificaciones');
                if (lista && Array.isArray(data.items) && data.items.length > 0) {
                    lista.innerHTML = data.items.map(n => `
                        <div class="p-3 rounded-xl border ${n.leida ? 'bg-slate-50/70 dark:bg-slate-900/50 border-slate-200 dark:border-slate-800' : 'bg-emerald-50/80 dark:bg-emerald-500/10 border-emerald-200 dark:border-emerald-500/30'} text-xs space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900 dark:text-white">${n.titulo}</span>
                                <span class="text-[10px] text-slate-500 shrink-0">${n.tiempo}</span>
                            </div>
                            <p class="text-[11px] text-slate-600 dark:text-slate-300 leading-relaxed">${n.mensaje}</p>
                        </div>
                    `).join('');
                }

                if (__ultimoConteoNotif !== null && data.no_leidas > __ultimoConteoNotif && data.items.length > 0) {
                    const nueva = data.items[0];
                    if (typeof Swal !== 'undefined' && !Swal.isVisible()) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'info',
                            title: nueva.titulo,
                            text: nueva.mensaje,
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true
                        });
                    }
                }
                __ultimoConteoNotif = data.no_leidas;
            } catch (e) {
            } finally {
                clearTimeout(timerId);
                __sincronizandoNotif = false;
            }
        }
        setTimeout(() => {
            sincronizarNotificacionesEnVivo();
            setInterval(sincronizarNotificacionesEnVivo, 15000);
        }, 2500);
        @endauth
    </script>
    @stack('scripts')
</body>
</html>