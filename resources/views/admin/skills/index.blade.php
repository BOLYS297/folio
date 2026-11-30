@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div>
        <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">CRUD // SKILLS</span>
        <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">Compétences Techniques</h1>
    </div>

    <!-- Quick Add -->
    <form method="POST" action="{{ route('admin.skills.store') }}" class="bento-card grid grid-cols-1 gap-3 rounded-3xl p-5 sm:grid-cols-5">
        @csrf
        <input type="text" name="name" placeholder="Nom (ex: Rust)" required class="rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        <input type="text" name="category" placeholder="Catégorie (ex: Backend)" required class="rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        <input type="number" name="level" placeholder="Niveau %" min="1" max="100" value="85" required class="rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        <input type="number" name="years_experience" placeholder="Années" min="0" max="40" value="2" required class="rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400">+ Ajouter</button>
    </form>

    <div class="bento-card overflow-hidden rounded-3xl">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-zinc-200 bg-zinc-100/80 font-mono text-xs text-zinc-600 dark:border-white/[0.07] dark:bg-zinc-900/50 dark:text-zinc-400">
                <tr>
                    <th class="px-5 py-3">Compétence</th>
                    <th class="px-5 py-3">Catégorie</th>
                    <th class="px-5 py-3">Niveau</th>
                    <th class="px-5 py-3">Exp</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-white/[0.06]">
                @foreach($skills as $skill)
                    <tr>
                        <td class="px-5 py-3 font-medium text-zinc-900 dark:text-white">{{ $skill->name }}</td>
                        <td class="px-5 py-3 text-xs text-zinc-600 dark:text-zinc-400">{{ $skill->category }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-emerald-600 dark:text-emerald-400">{{ $skill->level }}%</td>
                        <td class="px-5 py-3 font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $skill->years_experience }} ans</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/30 px-2.5 py-1 text-xs text-rose-600 hover:bg-rose-500/10 dark:text-rose-300">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
