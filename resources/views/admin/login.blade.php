<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion Console — Bolys</title>
    <script>
        (function () {
            const saved = localStorage.getItem('theme') || 'dark';
            document.documentElement.classList.toggle('dark', saved === 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4 text-zinc-800 dark:bg-[#050507] dark:text-zinc-200 bg-grid-pattern transition-colors duration-200">
    <div class="bento-card w-full max-w-md rounded-3xl p-8">
        <div class="mb-6">
            <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">&gt;_ AUTHENTICATION</span>
            <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">Console Full-Stack</h1>
            <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Connectez-vous pour gérer projets, articles, stack et messages.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-700 dark:text-rose-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@bolys.dev') }}" required autofocus class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>

            <div>
                <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Mot de passe</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>

            <label class="flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-400">
                <input type="checkbox" name="remember" class="rounded border-zinc-300 bg-white text-emerald-500 dark:border-white/20 dark:bg-zinc-900">
                <span>Rester connecté</span>
            </label>

            <button type="submit" class="w-full rounded-xl bg-emerald-500 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-emerald-400">
                Accéder au Panel
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="font-mono text-xs text-zinc-500 hover:text-zinc-900 dark:hover:text-zinc-300">← Retour au portfolio</a>
        </div>
    </div>
</body>
</html>
