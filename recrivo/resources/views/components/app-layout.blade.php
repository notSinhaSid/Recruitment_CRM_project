<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Recrivo' }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <style>
        .ql-toolbar.ql-snow {
            border-color: var(--color-border);
            border-radius: 0.5rem 0.5rem 0 0;
            background: var(--color-card);
        }
        .ql-container.ql-snow {
            border-color: var(--color-border);
            border-radius: 0 0 0.5rem 0.5rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            min-height: 120px;
        }
        .ql-editor { color: var(--color-text); min-height: 120px; }
        .ql-snow .ql-stroke { stroke: var(--color-text-secondary); }
        .ql-snow .ql-fill { fill: var(--color-text-secondary); }
        .ql-snow.ql-toolbar button:hover .ql-stroke,
        .ql-snow .ql-toolbar button.ql-active .ql-stroke { stroke: var(--color-primary); }
        .ql-snow.ql-toolbar button:hover .ql-fill,
        .ql-snow .ql-toolbar button.ql-active .ql-fill { fill: var(--color-primary); }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('scripts')
</head>
<body class="font-sans antialiased text-[var(--color-text)]"
      x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false">
    <div class="flex h-dvh overflow-hidden">

        {{-- Mobile backdrop --}}
        <div x-cloak
             x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-[var(--color-sidebar)]/50 backdrop-blur-sm lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar: off-canvas drawer below lg, static column at lg+ --}}
        <aside id="app-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-64 shrink-0 h-dvh bg-[var(--color-sidebar)] text-white flex flex-col overflow-y-auto shadow-[4px_0_16px_rgba(0,0,0,0.12)]
                      -translate-x-full transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]
                      lg:static lg:translate-x-0 lg:z-10"
               :class="{ '-translate-x-full': !sidebarOpen }">
            <div class="h-16 shrink-0 flex items-center justify-between px-6 border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <img src="{{ asset('images/recrivo-lockup-horizontal-white.png') }}" alt="Recrivo" class="h-9 w-auto object-contain">
                </a>
                <button type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden -mr-2 p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition"
                        aria-label="Close menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <x-icon.home class="w-5 h-5 shrink-0" />
                    Dashboard
                </x-nav-link>

                <x-nav-link :href="route('applications.index')" :active="request()->routeIs('applications.*')">
                    <x-icon.pipeline class="w-5 h-5 shrink-0" />
                    Pipeline
                </x-nav-link>

                <x-nav-link :href="route('candidates.index')" :active="request()->routeIs('candidates.*')">
                    <x-icon.users class="w-5 h-5 shrink-0" />
                    Candidates
                </x-nav-link>

                <x-nav-link :href="route('job-postings.index')" :active="request()->routeIs('job-postings.*')">
                    <x-icon.briefcase class="w-5 h-5 shrink-0" />
                    Job Postings
                </x-nav-link>

                <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')">
                    <x-icon.building class="w-5 h-5 shrink-0" />
                    Client Companies
                </x-nav-link>
            </nav>

            @php $tenant = auth()->user()->tenant ?? null; @endphp
            <a href="{{ route('profile.edit') }}"
               class="group flex items-center gap-3 mx-3 mb-1 px-3 py-3 rounded-lg border-t border-white/10 hover:bg-white/5 transition">
                @if($tenant?->logo_path)
                    <img src="{{ Storage::url($tenant->logo_path) }}"
                         alt="{{ $tenant->name }}"
                         class="w-9 h-9 rounded-lg object-cover shrink-0 bg-white/10">
                @else
                    <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <span class="text-white font-semibold text-sm">
                            {{ strtoupper(substr($tenant->name ?? 'R', 0, 1)) }}
                        </span>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ $tenant->name ?? 'Your company' }}</p>
                    <p class="text-white/50 text-xs truncate group-hover:text-white/70 transition">Workspace settings</p>
                </div>
            </a>

            <div class="px-3 py-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-[var(--color-coral)] bg-[var(--color-coral)]/10 hover:bg-[var(--color-coral)]/30 hover:text-white transition">
                        <x-icon.logout class="w-5 h-5" />
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-w-0 h-dvh overflow-y-auto">
            <header class="sticky top-0 h-16 shrink-0 bg-[var(--color-card)]/90 backdrop-blur-md border-b border-[var(--color-border)] flex items-center justify-between gap-3 px-4 sm:px-6 lg:px-8 shadow-[0_2px_8px_rgba(0,0,0,0.04)] z-20">
                @php
                    $routeName = request()->route()?->getName() ?? '';
                    $prefix = explode('.', $routeName)[0] ?? '';
                    $action = explode('.', $routeName)[1] ?? 'index';

                    $sections = [
                        'dashboard' => ['label' => 'Dashboard', 'route' => 'dashboard'],
                        'applications' => ['label' => 'Pipeline', 'route' => 'applications.index'],
                        'candidates' => ['label' => 'Candidates', 'route' => 'candidates.index'],
                        'job-postings' => ['label' => 'Job Postings', 'route' => 'job-postings.index'],
                        'companies' => ['label' => 'Client Companies', 'route' => 'companies.index'],
                        'profile' => ['label' => 'Profile', 'route' => 'profile.edit'],
                    ];

                    $section = $sections[$prefix] ?? null;
                    $showLeaf = $section && $action !== 'index' && ($header ?? '') !== $section['label'];
                    $userName = auth()->user()->first_name ?? auth()->user()->name ?? '';
                @endphp

                <div class="flex items-center gap-2 min-w-0">
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden -ml-1.5 p-2 rounded-lg text-[var(--color-text-secondary)] hover:text-[var(--color-text)] hover:bg-[var(--color-bg)] transition"
                            aria-label="Open menu"
                            aria-controls="app-sidebar"
                            :aria-expanded="sidebarOpen">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
                    </button>

                    <nav class="flex items-center gap-2 min-w-0">
                        @if ($section)
                            <a href="{{ route($section['route']) }}"
                               class="text-sm truncate transition
                                      {{ $showLeaf ? 'hidden sm:inline text-[var(--color-text-secondary)] hover:text-[var(--color-text)] font-medium' : 'text-[var(--color-text)] font-semibold' }}">
                                {{ $section['label'] }}
                            </a>
                            @if ($showLeaf)
                                <span class="hidden sm:inline text-[var(--color-text-secondary)]/50 text-sm">/</span>
                                <span class="text-sm font-semibold text-[var(--color-text)] truncate">{{ $header ?? '' }}</span>
                            @endif
                        @else
                            <h1 class="text-lg font-semibold text-[var(--color-text)] truncate">{{ $header ?? '' }}</h1>
                        @endif
                    </nav>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="group flex items-center gap-2 shrink-0 rounded-full sm:pl-1 sm:pr-3 py-1 text-sm text-[var(--color-text-secondary)] hover:text-[var(--color-text)] hover:bg-[var(--color-bg)] transition">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--color-primary)]/10 text-xs font-semibold text-[var(--color-primary)] transition group-hover:bg-[var(--color-primary)] group-hover:text-white">
                        {{ strtoupper(substr($userName ?: 'U', 0, 1)) }}
                    </span>
                    <span class="hidden sm:inline max-w-32 truncate">{{ $userName }}</span>
                </a>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 relative bg-[var(--color-bg)]">
                <div
                    class="pointer-events-none absolute inset-0"
                    style="
                        background-image:
                            radial-gradient(circle at 15% 0%, color-mix(in srgb, var(--color-primary) 6%, transparent) 0%, transparent 45%),
                            radial-gradient(circle at 100% 100%, color-mix(in srgb, var(--color-amber) 5%, transparent) 0%, transparent 50%),
                            radial-gradient(circle, color-mix(in srgb, var(--color-primary) 6%, transparent) 1px, transparent 1px);
                        background-size: auto, auto, 22px 22px;
                    "
                ></div>

                <x-toast />

                <div class="relative animate-fade-in-up">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
