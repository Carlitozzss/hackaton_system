<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SmartLoad — @yield('title', 'GRC Scheduling System')</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#800020',
                            50:  '#fff0f3',
                            100: '#ffd9e0',
                            200: '#ffb3c1',
                            300: '#ff8099',
                            400: '#cc0035',
                            500: '#800020',
                            600: '#600018',
                            700: '#4d0013',
                            800: '#3a000f',
                            900: '#26000a',
                        },
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-link { transition: all 0.15s ease; }
        .sidebar-link.active { background: rgba(255,255,255,0.95); color: #800020; font-weight: 600; }
        .sidebar-link:not(.active):hover { background: rgba(255,255,255,0.12); }
        .badge-expertise { background: #fef3c7; color: #92400e; }
        .badge-availability { background: #dbeafe; color: #1e40af; }
        .badge-manual { background: #f3e8ff; color: #7c3aed; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f5f5f5; }
        ::-webkit-scrollbar-thumb { background: #d4d4d4; border-radius: 99px; }

        /* Toast animation */
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast { animation: slideInRight 0.3s ease; }

        /* Loading spinner */
        .spinner {
            width: 20px; height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* File drop zone */
        .drop-zone.dragover { background: #fff0f3; border-color: #800020; }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-64 flex-shrink-0 bg-primary-500 flex flex-col h-screen overflow-hidden shadow-xl">

        {{-- Logo --}}
        <div class="p-6 border-b border-primary-600">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-lg flex items-center justify-center">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#800020" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <div class="text-white font-bold text-sm leading-tight">SmartLoad</div>
                    <div class="text-white/60 text-xs">Global Reciprocal College</div>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'dashboard',  'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'upload',     'icon' => 'upload-cloud',     'label' => 'Upload Files'],
                    ['route' => 'validation', 'icon' => 'shield-check',     'label' => 'Data Validation'],
                    ['route' => 'assignment', 'icon' => 'users',            'label' => 'AI Assignment'],
                    ['route' => 'reports',    'icon' => 'file-text',        'label' => 'Reports'],
                    ['route' => 'settings',   'icon' => 'settings',         'label' => 'Settings'],
                ];
            @endphp

            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-white/90 text-sm
                          {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 flex-shrink-0"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Bottom info --}}
        <div class="p-4 border-t border-primary-600">
            <div class="text-white/50 text-xs">© 2026 GRC SmartLoad v1.0</div>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="flex-1 flex flex-col overflow-hidden">

        {{-- Top bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="text-lg font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                <p class="text-sm text-gray-500">@yield('page-subtitle', 'Global Reciprocal College Scheduling System')</p>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $academicYear = \DB::table('settings')->where('key', 'academic_year')->value('value') ?? '2025-2026';
                    $semester = \DB::table('settings')->where('key', 'semester')->value('value') ?? 'First Semester';
                @endphp
                <span class="text-xs bg-primary-50 text-primary-600 border border-primary-200 px-3 py-1.5 rounded-full font-medium">
                    {{ $academicYear }} · {{ $semester }}
                </span>
                <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white text-xs font-bold">
                    PC
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('message') || session('status'))
            <div class="fixed top-4 right-4 z-50 space-y-2" id="flash-messages">
                @php
                    $status = session('status', 'success');
                    $message = session('message', '');
                    $bgColors = [
                        'success' => 'bg-green-50 border-green-400 text-green-800',
                        'error'   => 'bg-red-50 border-red-400 text-red-800',
                        'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
                    ];
                    $icons = ['success' => 'check-circle', 'error' => 'x-circle', 'warning' => 'alert-triangle'];
                @endphp
                <div class="toast flex items-start gap-3 p-4 rounded-xl border shadow-lg max-w-sm {{ $bgColors[$status] ?? $bgColors['success'] }}">
                    <i data-lucide="{{ $icons[$status] ?? 'info' }}" class="w-5 h-5 mt-0.5 flex-shrink-0"></i>
                    <div class="flex-1 text-sm">{{ $message }}</div>
                    <button onclick="this.parentElement.remove()" class="opacity-60 hover:opacity-100">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        <div class="flex-1 overflow-y-auto">
            @yield('content')
        </div>

    </main>
</div>

<script>
    lucide.createIcons();

    // Auto-dismiss flash messages
    setTimeout(() => {
        document.getElementById('flash-messages')?.remove();
    }, 5000);

    // Confirm dialogs
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', (e) => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // Form submit with loading state
    document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', function() {
            const btn = this.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner inline-block mr-2"></span>' + (btn.dataset.loadingText || 'Processing...');
            }
        });
    });
</script>

@stack('scripts')
</body>
</html>
