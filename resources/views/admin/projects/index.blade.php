@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">CRUD // PROJECTS</span>
            <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">Projets</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-zinc-950 hover:bg-emerald-400">
            + Nouveau Projet
        </a>
    </div>

    <div class="bento-card overflow-hidden rounded-3xl">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-zinc-200 bg-zinc-100/80 font-mono text-xs text-zinc-600 dark:border-white/[0.07] dark:bg-zinc-900/50 dark:text-zinc-400">
                <tr>
                    <th class="px-5 py-3.5">Titre</th>
                    <th class="px-5 py-3.5">Catégorie</th>
                    <th class="px-5 py-3.5">Statut</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-white/[0.06]">
                @forelse($projects as $project)
                    <tr class="hover:bg-zinc-100/50 dark:hover:bg-white/[0.02]">
                        <td class="px-5 py-4">
                            <div class="font-medium text-zinc-900 dark:text-white">{{ $project->title }}</div>
                            <div class="font-mono text-xs text-zinc-500">{{ $project->slug }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs text-zinc-600 dark:text-zinc-300">{{ $project->category }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-md px-2 py-0.5 font-mono text-[10px] uppercase {{ $project->status === 'published' ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' }}">
                                {{ $project->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex gap-2">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="rounded-lg border border-zinc-300 px-3 py-1 text-xs text-zinc-700 hover:text-zinc-950 dark:border-white/10 dark:text-zinc-300 dark:hover:text-white">Éditer</a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Supprimer ce projet ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-500/30 px-3 py-1 text-xs text-rose-600 hover:bg-rose-500/10 dark:text-rose-300">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-xs text-zinc-500">Aucun projet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
