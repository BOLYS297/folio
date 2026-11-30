<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['developer_name'] ?? 'Bolys') . ' — Full-Stack Architect')</title>
    <script>
        (function () {
            const saved = localStorage.getItem('theme') || 'dark';
            document.documentElement.classList.toggle('dark', saved === 'dark');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|jetbrains-mono:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-slate-50 text-zinc-800 dark:bg-[#050507] dark:text-zinc-200 antialiased bg-grid-pattern selection:bg-emerald-500/30 transition-colors duration-200"
    x-data="appShell()"
    @keydown.window.cmd.k.prevent="toggle()"
    @keydown.window.ctrl.k.prevent="toggle()"
    @keydown.window.escape="open = false"
>
    <!-- Ambient Top Glow -->
    <div class="pointer-events-none fixed inset-x-0 top-0 z-0 h-96 bg-gradient-to-b from-emerald-500/[0.08] via-cyan-500/[0.03] to-transparent"></div>

    <!-- Navbar -->
    <header class="sticky top-0 z-40 border-b border-zinc-200/80 bg-white/80 dark:border-white/[0.06] dark:bg-[#050507]/80 backdrop-blur-xl">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 font-mono text-sm font-semibold tracking-tight text-zinc-900 dark:text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 transition group-hover:bg-emerald-500/20">
                    &gt;_
                </span>
                <span>{{ strtolower($settings['developer_name'] ?? 'bolys') }}<span class="text-emerald-600 dark:text-emerald-400">.dev</span></span>
            </a>

            <nav class="hidden items-center gap-6 text-sm text-zinc-600 dark:text-zinc-400 md:flex">
                <a href="{{ route('home') }}#projects" class="transition hover:text-zinc-950 dark:hover:text-white">{{ __('portfolio.nav_projects') }}</a>
                <a href="{{ route('home') }}#skills" class="transition hover:text-zinc-950 dark:hover:text-white">{{ __('portfolio.nav_stack') }}</a>
                <a href="{{ route('home') }}#articles" class="transition hover:text-zinc-950 dark:hover:text-white">{{ __('portfolio.nav_notes') }}</a>
                <a href="{{ route('home') }}#contact" class="transition hover:text-zinc-950 dark:hover:text-white">{{ __('portfolio.nav_contact') }}</a>
                <a href="{{ route('api.overview') }}" target="_blank" class="font-mono text-xs text-zinc-500 transition hover:text-emerald-600 dark:hover:text-emerald-400">/api/v1</a>
            </nav>

            <div class="flex items-center gap-2">
                <!-- Language Switcher FR <-> EN -->
                @php $currentLocale = app()->getLocale(); @endphp
                <div class="flex items-center rounded-lg border border-zinc-200 bg-zinc-100/80 p-0.5 font-mono text-[11px] dark:border-white/10 dark:bg-zinc-900/80" title="{{ __('portfolio.switch_lang') }}">
                    <a
                        href="{{ route('locale.switch', 'fr') }}"
                        class="rounded-md px-2 py-1 transition {{ $currentLocale === 'fr' ? 'bg-emerald-500 font-semibold text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}"
                    >FR</a>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        class="rounded-md px-2 py-1 transition {{ $currentLocale === 'en' ? 'bg-emerald-500 font-semibold text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}"
                    >EN</a>
                </div>

                <!-- Theme Toggle -->
                <button
                    type="button"
                    @click="toggleTheme()"
                    title="{{ __('portfolio.toggle_theme') }}"
                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-100/80 text-zinc-600 transition hover:border-emerald-500/40 hover:text-zinc-900 dark:border-white/10 dark:bg-zinc-900/80 dark:text-zinc-400 dark:hover:text-white"
                >
                    <!-- Sun (shown in dark mode) -->
                    <svg x-show="theme === 'dark'" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <!-- Moon (shown in light mode) -->
                    <svg x-show="theme === 'light'" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- Cmd+K Button -->
                <button
                    type="button"
                    @click="toggle()"
                    class="hidden items-center gap-2 rounded-lg border border-zinc-200 bg-zinc-100/80 px-3 py-1.5 text-xs text-zinc-600 transition hover:border-emerald-500/40 hover:text-zinc-900 dark:border-white/10 dark:bg-zinc-900/80 dark:text-zinc-400 dark:hover:text-white sm:flex"
                >
                    <span>{{ __('portfolio.search') }}</span>
                    <kbd class="rounded border border-zinc-300 bg-white px-1.5 py-0.5 font-mono text-[10px] text-zinc-600 dark:border-white/10 dark:bg-zinc-800 dark:text-zinc-300">⌘K</kbd>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300 transition hover:bg-emerald-500/20">
                        {{ __('portfolio.admin') }}
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" class="rounded-lg border border-zinc-200 px-3 py-1.5 text-xs text-zinc-600 transition hover:border-zinc-400 hover:text-zinc-900 dark:border-white/10 dark:text-zinc-400 dark:hover:border-white/25 dark:hover:text-white">
                        {{ __('portfolio.console') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 mt-20 border-t border-zinc-200/80 bg-white/70 dark:border-white/[0.06] dark:bg-[#050507]/90">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-zinc-500 sm:flex-row sm:px-6">
            <div class="flex items-center gap-2 font-mono">
                <span class="h-2 w-2 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                <span>{{ __('portfolio.footer_powered') }}</span>
            </div>
            <div>
                &copy; {{ date('Y') }} {{ $settings['developer_name'] ?? 'Bolys' }} — Full-Stack Engineering.
            </div>
        </div>
    </footer>

    <!-- Command Palette (Cmd+K / Ctrl+K) -->
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        class="fixed inset-0 z-50 flex items-start justify-center bg-black/60 dark:bg-black/75 px-4 pt-24 backdrop-blur-sm"
        @click.self="open = false"
    >
        <div
            class="w-full max-w-xl overflow-hidden rounded-2xl border border-zinc-200 bg-white dark:border-white/10 dark:bg-zinc-950 shadow-2xl shadow-emerald-500/10"
            @keydown.arrow-down.prevent="move(1)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter.prevent="executeSelected()"
        >
            <div class="flex items-center border-b border-zinc-200 dark:border-white/[0.08] px-4 py-3">
                <svg class="mr-3 h-4 w-4 text-emerald-500 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    x-ref="searchInput"
                    x-model="query"
                    type="text"
                    placeholder="{{ __('portfolio.cmd_placeholder') }}"
                    class="w-full bg-transparent text-sm text-zinc-900 placeholder-zinc-400 dark:text-white dark:placeholder-zinc-500 focus:outline-none"
                >
                <kbd class="rounded border border-zinc-200 bg-zinc-100 px-1.5 py-0.5 font-mono text-[10px] text-zinc-500 dark:border-white/10 dark:bg-zinc-900 dark:text-zinc-400">ESC</kbd>
            </div>

            <div class="max-h-80 overflow-y-auto p-2">
                <template x-if="filteredItems.length === 0">
                    <div class="py-8 text-center font-mono text-xs text-zinc-500">
                        {{ __('portfolio.cmd_empty') }} "<span x-text="query"></span>"
                    </div>
                </template>

                <template x-for="(item, idx) in filteredItems" :key="item.id">
                    <button
                        type="button"
                        @click="run(item)"
                        @mouseenter="selected = idx"
                        :class="selected === idx ? 'bg-emerald-500/15 text-zinc-900 dark:text-white border-emerald-500/30' : 'text-zinc-700 dark:text-zinc-300 border-transparent hover:bg-zinc-100 dark:hover:bg-white/[0.04]'"
                        class="flex w-full items-center justify-between rounded-xl border px-3.5 py-2.5 text-left text-sm transition"
                    >
                        <div class="flex items-center gap-3">
                            <span class="rounded-md bg-zinc-100 dark:bg-zinc-900 px-2 py-0.5 font-mono text-[10px] uppercase text-emerald-600 dark:text-emerald-400" x-text="item.type"></span>
                            <span class="font-medium" x-text="item.label"></span>
                        </div>
                        <span class="font-mono text-xs text-zinc-500" x-text="item.hint"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>

    <script>
        function appShell() {
            const nextLocale = '{{ app()->getLocale() === 'fr' ? 'en' : 'fr' }}';
            const baseItems = [
                { id: 'nav-projects', type: 'nav', label: @json(__('portfolio.cmd_nav_projects')), hint: '#projects', action: 'url', value: '{{ route('home') }}#projects' },
                { id: 'nav-skills', type: 'nav', label: @json(__('portfolio.cmd_nav_skills')), hint: '#skills', action: 'url', value: '{{ route('home') }}#skills' },
                { id: 'nav-articles', type: 'nav', label: @json(__('portfolio.cmd_nav_articles')), hint: '#articles', action: 'url', value: '{{ route('home') }}#articles' },
                { id: 'nav-contact', type: 'nav', label: @json(__('portfolio.cmd_nav_contact')), hint: '#contact', action: 'url', value: '{{ route('home') }}#contact' },
                { id: 'act-theme', type: 'ui', label: @json(__('portfolio.cmd_toggle_theme')), hint: 'Dark / Light', action: 'theme', value: '' },
                { id: 'act-lang', type: 'i18n', label: @json(__('portfolio.cmd_switch_lang')), hint: nextLocale.toUpperCase(), action: 'url', value: '{{ route('locale.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}' },
                { id: 'act-email', type: 'action', label: @json(__('portfolio.cmd_copy_email')), hint: '{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}', action: 'copy', value: '{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}' },
                { id: 'act-api', type: 'api', label: @json(__('portfolio.cmd_open_api')), hint: '/api/v1/portfolio', action: 'url', value: '{{ route('api.overview') }}' },
                { id: 'act-admin', type: 'admin', label: @json(__('portfolio.cmd_open_admin')), hint: '/admin', action: 'url', value: '{{ route('admin.dashboard') }}' },
                @isset($projects)
                    @foreach($projects as $p)
                        { id: 'proj-{{ $p->id }}', type: 'projet', label: @json($p->title), hint: @json($p->category), action: 'url', value: '{{ route('projects.show', $p) }}' },
                    @endforeach
                @endisset
                @isset($articles)
                    @foreach($articles as $a)
                        { id: 'art-{{ $a->id }}', type: 'article', label: @json($a->title), hint: '{{ $a->reading_time }} min', action: 'url', value: '{{ route('articles.show', $a) }}' },
                    @endforeach
                @endisset
            ];

            return {
                theme: localStorage.getItem('theme') || 'dark',
                open: false,
                query: '',
                selected: 0,
                items: baseItems,
                toggleTheme() {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('theme', this.theme);
                    document.documentElement.classList.toggle('dark', this.theme === 'dark');
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.query = '';
                        this.selected = 0;
                        this.$nextTick(() => this.$refs.searchInput?.focus());
                    }
                },
                get filteredItems() {
                    const q = this.query.trim().toLowerCase();
                    if (!q) return this.items;
                    return this.items.filter(i =>
                        i.label.toLowerCase().includes(q) ||
                        i.type.toLowerCase().includes(q) ||
                        (i.hint && i.hint.toLowerCase().includes(q))
                    );
                },
                move(delta) {
                    const len = this.filteredItems.length;
                    if (!len) return;
                    this.selected = (this.selected + delta + len) % len;
                },
                executeSelected() {
                    const item = this.filteredItems[this.selected];
                    if (item) this.run(item);
                },
                run(item) {
                    this.open = false;
                    if (item.action === 'theme') {
                        this.toggleTheme();
                        return;
                    }
                    if (item.action === 'copy') {
                        navigator.clipboard?.writeText(item.value);
                        return;
                    }
                    window.location.href = item.value;
                }
            };
        }
    </script>
</body>
</html>
