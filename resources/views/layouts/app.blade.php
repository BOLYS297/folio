<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['developer_name'] ?? 'Bolys') . ' — Flutter & Laravel')</title>
    <script>
        (function () {
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.classList.toggle('dark', saved === 'dark');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|jetbrains-mono:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-[#f8f7f2] text-[#192e2b] dark:bg-[#101012] dark:text-[#f4f0e9] antialiased selection:bg-[#b98b6e]/30 transition-colors duration-200"
    x-data="appShell()"
    @keydown.window.cmd.k.prevent="toggle()"
    @keydown.window.ctrl.k.prevent="toggle()"
    @keydown.window.escape="open = false"
>
    <!-- Nova Floating Rounded Header -->
    <header class="sticky top-3 z-40 mx-auto w-[min(100%-1.5rem,88rem)] rounded-2xl border border-[#161616]/10 bg-[#f4f0e9]/85 px-4 py-3 backdrop-blur-xl transition dark:border-white/10 dark:bg-[#18181b]/85 sm:px-7">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 text-sm font-bold tracking-tight text-[#161616] dark:text-[#fffdf9]">
                <span class="text-3xl font-extrabold tracking-tighter">{{ strtolower($settings['developer_name'] ?? 'bolys') }}<sup class="text-[#b73813] dark:text-orange-300">✳</sup></span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-[#161616]/70 dark:text-[#f4f0e9]/70 lg:flex">
                <a href="{{ route('home') }}#realizacje" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_projects') }}</a>
                <a href="{{ route('home') }}#services" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_services') }}</a>
                <a href="{{ route('home') }}#zespol" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_notes') }}</a>
                <a href="{{ route('home') }}#parcours" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_opinions') }}</a>
                <a href="{{ route('home') }}#faq3" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_faq') }}</a>
                <a href="{{ route('home') }}#contact" class="transition hover:text-[#161616] dark:hover:text-white">{{ __('portfolio.nav_contact') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <!-- Language Switcher FR <-> EN -->
                @php $currentLocale = app()->getLocale(); @endphp
                <div class="flex items-center rounded-xl border border-[#161616]/10 bg-[#fffdf9] p-0.5 font-mono text-[11px] dark:border-white/10 dark:bg-[#101012]" title="{{ __('portfolio.switch_lang') }}">
                    <a
                        href="{{ route('locale.switch', 'fr') }}"
                        class="rounded-lg px-2 py-1 transition {{ $currentLocale === 'fr' ? 'bg-[#161616] font-semibold text-[#fffdf9] dark:bg-[#b98b6e] dark:text-[#161616]' : 'text-[#161616]/60 hover:text-[#161616] dark:text-zinc-400 dark:hover:text-white' }}"
                    >FR</a>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        class="rounded-lg px-2 py-1 transition {{ $currentLocale === 'en' ? 'bg-[#161616] font-semibold text-[#fffdf9] dark:bg-[#b98b6e] dark:text-[#161616]' : 'text-[#161616]/60 hover:text-[#161616] dark:text-zinc-400 dark:hover:text-white' }}"
                    >EN</a>
                </div>

                <!-- Theme Toggle -->
                <button
                    type="button"
                    @click="toggleTheme()"
                    title="{{ __('portfolio.toggle_theme') }}"
                    class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#161616]/10 bg-[#fffdf9] text-[#161616]/75 transition hover:border-[#b98b6e] hover:text-[#161616] dark:border-white/10 dark:bg-[#101012] dark:text-zinc-300 dark:hover:text-white"
                >
                    <svg x-show="theme === 'dark'" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <svg x-show="theme === 'light'" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                <!-- Cmd+K -->
                <button
                    type="button"
                    @click="toggle()"
                    class="hidden items-center gap-2 rounded-xl border border-[#161616]/10 bg-[#fffdf9] px-3 py-1.5 text-xs text-[#161616]/70 transition hover:border-[#b98b6e] dark:border-white/10 dark:bg-[#101012] dark:text-zinc-300 sm:flex"
                >
                    <span>{{ __('portfolio.search') }}</span>
                    <kbd class="rounded bg-[#f4f0e9] px-1.5 py-0.5 font-mono text-[10px] dark:bg-zinc-800">⌘K</kbd>
                </button>

                <div class="hidden sm:block">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-[#161616] px-3.5 py-1.5 text-xs font-semibold text-[#fffdf9] transition hover:bg-[#b98b6e] dark:bg-[#b98b6e] dark:text-[#161616] dark:hover:bg-[#cfa488]">
                        {{ __('portfolio.admin') }}
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" class="rounded-xl bg-[#161616] px-3.5 py-1.5 text-xs font-semibold text-[#fffdf9] transition hover:bg-[#b98b6e] dark:bg-[#b98b6e] dark:text-[#161616] dark:hover:bg-[#cfa488]">
                        {{ __('portfolio.console') }}
                    </a>
                @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Nova Editorial Footer -->
    <footer class="mx-auto mt-16 w-[min(100%-1.5rem,88rem)] rounded-t-3xl bg-[#161616] px-6 py-12 text-[#f4f0e9] dark:border-t dark:border-white/10 sm:px-10">
        <div class="flex flex-col justify-between gap-8 sm:flex-row sm:items-end">
            <div>
                <div class="flex items-center gap-2.5 text-lg font-bold">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#b98b6e] font-mono text-xs text-[#161616]">&gt;_</span>
                    <span>{{ strtolower($settings['developer_name'] ?? 'bolys') }}.dev</span>
                </div>
                <p class="mt-3 max-w-md text-xs leading-relaxed text-[#f4f0e9]/65">
                    {{ $settings['bio_short'] ?? '' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-5 font-mono text-xs text-[#f4f0e9]/70">
                <a href="{{ route('api.overview') }}" target="_blank" class="hover:text-[#b98b6e]">GET /api/v1/portfolio</a>
                @if(!empty($settings['github_url']))
                    <a href="{{ $settings['github_url'] }}" target="_blank" class="hover:text-[#b98b6e]">GitHub ↗</a>
                @endif
                @if(!empty($settings['linkedin_url']))
                    <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="hover:text-[#b98b6e]">LinkedIn ↗</a>
                @endif
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-[#f4f0e9]/50 sm:flex-row">
            <span>{{ __('portfolio.footer_powered') }}</span>
            <span>&copy; {{ date('Y') }} {{ $settings['developer_name'] ?? 'Bolys' }}</span>
        </div>
    </footer>

    <!-- Command Palette (Cmd+K / Ctrl+K) -->
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.150ms
        class="fixed inset-0 z-50 flex items-start justify-center bg-black/60 px-4 pt-24 backdrop-blur-sm"
        @click.self="open = false"
    >
        <div
            class="w-full max-w-xl overflow-hidden rounded-2xl border border-[#161616]/15 bg-[#fffdf9] shadow-2xl dark:border-white/10 dark:bg-[#18181b]"
            @keydown.arrow-down.prevent="move(1)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter.prevent="executeSelected()"
        >
            <div class="flex items-center border-b border-[#161616]/10 px-4 py-3 dark:border-white/10">
                <svg class="mr-3 h-4 w-4 text-[#b98b6e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    x-ref="searchInput"
                    x-model="query"
                    type="text"
                    placeholder="{{ __('portfolio.cmd_placeholder') }}"
                    class="w-full bg-transparent text-sm text-[#161616] placeholder-[#161616]/40 focus:outline-none dark:text-white dark:placeholder-zinc-500"
                >
                <kbd class="rounded bg-[#f4f0e9] px-1.5 py-0.5 font-mono text-[10px] text-[#161616]/60 dark:bg-zinc-800 dark:text-zinc-400">ESC</kbd>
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
                        :class="selected === idx ? 'bg-[#b98b6e]/15 text-[#161616] dark:text-white border-[#b98b6e]/40' : 'text-[#161616]/75 dark:text-zinc-300 border-transparent hover:bg-[#f4f0e9] dark:hover:bg-white/[0.04]'"
                        class="flex w-full items-center justify-between rounded-xl border px-3.5 py-2.5 text-left text-sm transition"
                    >
                        <div class="flex items-center gap-3">
                            <span class="rounded-md bg-[#f4f0e9] px-2 py-0.5 font-mono text-[10px] uppercase text-[#b98b6e] dark:bg-zinc-900" x-text="item.type"></span>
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
                { id: 'nav-projects', type: 'nav', label: @json(__('portfolio.cmd_nav_projects')), hint: '#realizacje', action: 'url', value: '{{ route('home') }}#realizacje' },
                { id: 'nav-skills', type: 'nav', label: @json(__('portfolio.cmd_nav_skills')), hint: '#services', action: 'url', value: '{{ route('home') }}#services' },
                { id: 'nav-articles', type: 'nav', label: @json(__('portfolio.cmd_nav_articles')), hint: '#zespol', action: 'url', value: '{{ route('home') }}#zespol' },
                { id: 'nav-contact', type: 'nav', label: @json(__('portfolio.cmd_nav_contact')), hint: '#contact', action: 'url', value: '{{ route('home') }}#contact' },
                { id: 'act-theme', type: 'ui', label: @json(__('portfolio.cmd_toggle_theme')), hint: 'Light / Dark', action: 'theme', value: '' },
                { id: 'act-lang', type: 'i18n', label: @json(__('portfolio.cmd_switch_lang')), hint: nextLocale.toUpperCase(), action: 'url', value: '{{ route('locale.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}' },
                { id: 'act-email', type: 'action', label: @json(__('portfolio.cmd_copy_email')), hint: '{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}', action: 'copy', value: '{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}' },
                { id: 'act-api', type: 'api', label: @json(__('portfolio.cmd_open_api')), hint: '/api/v1/portfolio', action: 'url', value: '{{ route('api.overview') }}' },
                { id: 'act-admin', type: 'admin', label: @json(__('portfolio.cmd_open_admin')), hint: '/admin', action: 'url', value: '{{ route('admin.dashboard') }}' },
                @isset($projects)
                    @foreach($projects as $p)
                        { id: 'proj-{{ $p->id }}', type: 'projet', label: @json($p->title), hint: @json($p->category), action: 'url', value: '{{ route('projects.show', $p->slug) }}' },
                    @endforeach
                @endisset
                @isset($articles)
                    @foreach($articles as $a)
                        { id: 'art-{{ $a->id }}', type: 'article', label: @json($a->title), hint: '{{ $a->reading_time }} min', action: 'url', value: '{{ route('articles.show', $a->slug) }}' },
                    @endforeach
                @endisset
            ];

            return {
                theme: localStorage.getItem('theme') || 'light',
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
