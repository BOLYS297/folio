<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console — Portfolio')</title>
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
    class="min-h-screen bg-slate-50 text-zinc-800 dark:bg-[#050507] dark:text-zinc-200 antialiased transition-colors duration-200"
    x-data="{
        theme: localStorage.getItem('theme') || 'dark',
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', this.theme);
            document.documentElement.classList.toggle('dark', this.theme === 'dark');
        }
    }"
>
    <div class="flex min-h-screen flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full border-b border-zinc-200 bg-white/90 p-5 dark:border-white/[0.07] dark:bg-zinc-950/90 md:w-64 md:border-b-0 md:border-r">
            <div class="flex items-center justify-between md:block">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-mono text-sm font-bold text-zinc-900 dark:text-white">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-500/40 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">&gt;_</span>
                    <span>ADMIN<span class="text-emerald-600 dark:text-emerald-400">.CONSOLE</span></span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="font-mono text-xs text-zinc-500 hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400 md:mt-2 md:inline-block">
                    Voir le site ↗
                </a>
            </div>

            <!-- Theme & Locale Switcher in Admin -->
            <div class="mt-4 flex items-center gap-2">
                @php $currentLocale = app()->getLocale(); @endphp
                <div class="flex items-center rounded-lg border border-zinc-200 bg-zinc-100 p-0.5 font-mono text-[11px] dark:border-white/10 dark:bg-zinc-900">
                    <a href="{{ route('locale.switch', 'fr') }}" class="rounded-md px-2 py-1 transition {{ $currentLocale === 'fr' ? 'bg-emerald-500 font-semibold text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}">FR</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="rounded-md px-2 py-1 transition {{ $currentLocale === 'en' ? 'bg-emerald-500 font-semibold text-zinc-950' : 'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}">EN</a>
                </div>

                <button
                    type="button"
                    @click="toggleTheme()"
                    title="{{ __('portfolio.toggle_theme') }}"
                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-100 text-zinc-600 transition hover:border-emerald-500/40 hover:text-zinc-900 dark:border-white/10 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:text-white"
                >
                    <svg x-show="theme === 'dark'" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                    <svg x-show="theme === 'light'" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>

            <nav class="mt-6 flex flex-wrap gap-1.5 md:flex-col">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard & Profil'],
                        ['route' => 'admin.projects.index', 'label' => 'Projets'],
                        ['route' => 'admin.articles.index', 'label' => 'Articles / Notes'],
                        ['route' => 'admin.skills.index', 'label' => 'Compétences'],
                        ['route' => 'admin.messages.index', 'label' => 'Messages'],
                        ['route' => 'admin.password.edit', 'label' => 'Mot de passe'],
                    ];
                @endphp
                @foreach($navItems as $item)
                    @php $active = request()->routeIs(str_replace('.index', '.*', $item['route'])); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-xl px-3.5 py-2 text-xs font-medium transition {{ $active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-400 dark:hover:bg-white/[0.04] dark:hover:text-white border border-transparent' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-6 border-t border-zinc-200 pt-4 dark:border-white/[0.07]">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-left font-mono text-xs text-zinc-600 transition hover:border-rose-500/40 hover:text-rose-600 dark:border-white/10 dark:text-zinc-400 dark:hover:text-rose-300">
                    Déconnexion
                </button>
            </form>
        </aside>

        <!-- Main -->
        <main class="flex-1 p-5 sm:p-8 lg:p-10">
            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-700 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-700 dark:text-rose-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
