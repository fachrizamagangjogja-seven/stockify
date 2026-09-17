<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="#">
    <meta name="author" content="#">
    <meta name="generator" content="Laravel">

    <title>Stockify</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="canonical" href="{{ request()->fullUrl() }}">

    @if(isset($page->params['robots']))
        <meta name="robots" content="{{ $page->params['robots'] }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" href="/favicon.ico">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@">
    <meta name="twitter:creator" content="@">
    <meta name="twitter:title" content="title">
    <meta name="twitter:description" content="description">
    <meta name="twitter:image" content="#">
    <!-- Facebook -->
    <meta property="og:url" content="#">
    <meta property="og:title" content="title">
    <meta property="og:description" content="description">
    <meta property="og:type" content="website">
    <meta property="og:image" content="#">
    <meta property="og:image:type" content="image/png">

    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>

    <style>
    /* ==========================================================================
       STOCKIFY DESIGN SYSTEM (MODERN, PROFESSIONAL & SOFT)
       ========================================================================== */
    :root {
        /* Mode Terang (Light Mode - Bersih & Lembut) */
        --stk-bg-card: #ffffff;
        --stk-border-card: #e2e8f0;
        --stk-text-title: #0f172a;
        --stk-text-body: #334155;
        --stk-text-muted: #64748b;
        
        --stk-table-head-bg: #f8fafc;
        --stk-table-head-text: #475569;
        --stk-table-border: #f1f5f9;
        --stk-table-hover: #f8fafc;

        --stk-btn-sec-bg: #f8fafc;
        --stk-btn-sec-text: #334155;
        --stk-btn-sec-border: #cbd5e1;
        --stk-btn-sec-hover: #f1f5f9;
    }

    html.dark, .dark {
        /* Mode Gelap (Dark Mode - Slate Navy Elegan & Tidak Silau) */
        --stk-bg-card: #1e293b;
        --stk-border-card: #334155;
        --stk-text-title: #f8fafc;
        --stk-text-body: #cbd5e1;
        --stk-text-muted: #94a3b8;

        --stk-table-head-bg: #0f172a;
        --stk-table-head-text: #94a3b8;
        --stk-table-border: #1e293b;
        --stk-table-hover: #27354a;

        --stk-btn-sec-bg: #334155;
        --stk-btn-sec-text: #f1f5f9;
        --stk-btn-sec-border: #475569;
        --stk-btn-sec-hover: #3e4f68;
    }

    /* 1. KARTU & CONTAINER (SOFT ROUNDED) */
    .stk-card {
        background-color: var(--stk-bg-card) !important;
        border: 1px solid var(--stk-border-card) !important;
        border-radius: 1rem; /* 16px */
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        transition: all 0.2s ease;
    }

    /* 2. TIPOGRAFI */
    .stk-title {
        color: var(--stk-text-title) !important;
        font-weight: 800;
        letter-spacing: -0.025em;
    }
    .stk-body {
        color: var(--stk-text-body) !important;
    }
    .stk-muted {
        color: var(--stk-text-muted) !important;
    }

    /* 3. TOMBOL KONSISTEN */
    .stk-btn-primary {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-radius: 0.75rem; /* 12px */
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.25);
        transition: all 0.15s ease;
    }
    .stk-btn-primary:hover {
        background-color: #1d4ed8 !important;
        transform: translateY(-1px);
    }
    .stk-btn-primary:active {
        transform: scale(0.98);
    }

    .stk-btn-secondary {
        background-color: var(--stk-btn-sec-bg) !important;
        color: var(--stk-btn-sec-text) !important;
        border: 1px solid var(--stk-btn-sec-border) !important;
        border-radius: 0.75rem;
        padding: 0.625rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }
    .stk-btn-secondary:hover {
        background-color: var(--stk-btn-sec-hover) !important;
    }

    .stk-btn-danger {
        background-color: #dc2626 !important;
        color: #ffffff !important;
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        transition: opacity 0.15s ease;
    }
    .stk-btn-danger:hover {
        opacity: 0.9;
    }

    .stk-btn-edit {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-radius: 0.5rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        transition: opacity 0.15s ease;
    }
    .stk-btn-edit:hover {
        opacity: 0.9;
    }

    /* 4. TABEL MODERN (TIDAK AKAN PUTIH DI HOVER DARK MODE) */
    .stk-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .stk-table th {
        background-color: var(--stk-table-head-bg) !important;
        color: var(--stk-table-head-text) !important;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 0.875rem 1rem;
        border-bottom: 1px solid var(--stk-border-card) !important;
    }
    .stk-table td {
        padding: 0.875rem 1rem;
        border-bottom: 1px solid var(--stk-table-border) !important;
        background-color: transparent !important;
        vertical-align: middle;
    }
    .stk-table tr:hover td {
        background-color: var(--stk-table-hover) !important;
    }

    /* 5. SOFT BADGES (LENCANA STATUS LEMBUT) */
    .stk-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 9999px;
    }
    .stk-badge-blue {
        background-color: rgba(37, 99, 235, 0.12) !important;
        color: #3b82f6 !important;
        border: 1px solid rgba(59, 130, 246, 0.3) !important;
    }
    .stk-badge-green {
        background-color: rgba(16, 185, 129, 0.12) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
    }
    .stk-badge-red {
        background-color: rgba(239, 68, 68, 0.12) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
    }
    .stk-badge-amber {
        background-color: rgba(245, 158, 11, 0.12) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
    }

    /* KODE SKU */
    .stk-sku {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.5rem;
        font-size: 0.75rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        border-radius: 0.5rem;
        background-color: rgba(37, 99, 235, 0.12);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .badge-sku {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.65rem;
        font-size: 0.75rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        border-radius: 0.5rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    html.dark .badge-sku,
    .dark .badge-sku {
        background-color: #172554 !important;
        color: #60a5fa !important;
        border: 1px solid #1d4ed8 !important;
    }

    div[id*="modal"] button[type="submit"],
        div[tabindex="-1"] button[type="submit"],
        div[aria-hidden] button[type="submit"],
        button.bg-primary-700,
        button.bg-primary-600 {
            background-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1) !important;
        }
        div[id*="modal"] button[type="submit"]:hover,
        div[tabindex="-1"] button[type="submit"]:hover,
        button.bg-primary-700:hover,
        button.bg-primary-600:hover {
            background-color: #1d4ed8 !important;
        }

        /* 2. TOMBOL BATAL - MODE TERANG */
        html:not(.dark) div[id*="modal"] .border-t button:not([type="submit"]),
        html:not(.dark) div[tabindex="-1"] .border-t button:not([type="submit"]) {
            background-color: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
            font-weight: 500 !important;
        }
        html:not(.dark) div[id*="modal"] .border-t button:not([type="submit"]):hover,
        html:not(.dark) div[tabindex="-1"] .border-t button:not([type="submit"]):hover {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }

        /* 3. TOMBOL BATAL - MODE GELAP (TEKS PUTIH BERSIH, ANTI-BURAM) */
        html.dark div[id*="modal"] .border-t button:not([type="submit"]),
        html.dark div[tabindex="-1"] .border-t button:not([type="submit"]) {
            background-color: #374151 !important; /* Latar abu-abu kontras */
            color: #ffffff !important;           /* Teks putih terang jelas */
            border: 1px solid #4b5563 !important;
            font-weight: 500 !important;
        }
        html.dark div[id*="modal"] .border-t button:not([type="submit"]):hover,
        html.dark div[tabindex="-1"] .border-t button:not([type="submit"]):hover {
            background-color: #4b5563 !important;
            color: #ffffff !important;
        }

        /* BADGE SKU GLOBAL (TERANG & GELAP) */
        .badge-sku {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.5rem;
            font-size: 0.75rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-weight: 700;
            border-radius: 0.375rem;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            line-height: 1.25;
        }

        html.dark .badge-sku,
        .dark .badge-sku {
            background-color: #172554 !important;
            color: #60a5fa !important;
            border: 1px solid #1d4ed8 !important;
        }
</style>



</head>
@php
    $whiteBg = isset($params['white_bg']) && $params['white_bg'];
@endphp
<body class="{{ $whiteBg ? 'bg-white dark:bg-gray-900' : 'bg-gray-50 dark:bg-gray-800' }}">
    <x-navbar-dashboard/>
    <div class="flex pt-16 overflow-hidden bg-gray-50 dark:bg-gray-900">
        <x-sidebar.admin-sidebar/>
        <div id="main-content" class="relative w-full h-full overflow-y-auto bg-gray-50 lg:ml-64 dark:bg-gray-900">
            <main>
                @yield('content')
            </main>
            <x-footer-dashboard/>
        </div>
    </div>
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.2/datepicker.min.js"></script>
</body>
</html>
