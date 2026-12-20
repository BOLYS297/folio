@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('admin.projects.index') }}" class="font-mono text-xs text-zinc-500 hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400">← Retour aux projets</a>
    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $project->exists ? 'Éditer le projet' : 'Nouveau projet' }}</h1>

    <form enctype="multipart/form-data" method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="bento-card space-y-4 rounded-3xl p-6 sm:p-8">
        @csrf

            <label class="block text-sm">Capture du projet · .jpg,.jpeg,.png,.webp · 2 Mo
                <input class="mt-2 block w-full text-xs file:rounded-lg file:bg-orange-100 file:p-2 file:text-black" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                @if(!empty($project->image_url))
                    <a class="underline" href="{{ $project->image_url }}" target="_blank">Voir le fichier actuel</a>
                @endif
            </label>

        @if($project->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Titre *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Slug (optionnel)</label>
                <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
        </div>

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Tagline *</label>
            <input type="text" name="tagline" value="{{ old('tagline', $project->tagline) }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Catégorie *</label>
                <input type="text" name="category" value="{{ old('category', $project->category ?: 'Full-Stack') }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Statut</label>
                <select name="status" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
                    <option value="published" @selected(old('status', $project->status) === 'published')>Publié</option>
                    <option value="draft" @selected(old('status', $project->status) === 'draft')>Brouillon</option>
                </select>
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Ordre</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
        </div>

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Stack (séparée par des virgules)</label>
            <input type="text" name="tech_stack_input" value="{{ old('tech_stack_input', implode(', ', $project->tech_stack ?? [])) }}" placeholder="Laravel 13, PostgreSQL, Docker" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        </div>

        @php
            $metricsText = collect($project->metrics ?? [])->map(fn($v, $k) => "$k: $v")->implode("\n");
        @endphp
        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Métriques (une par ligne : Clé: Valeur)</label>
            <textarea name="metrics_input" rows="3" placeholder="Latence: 14ms&#10;Uptime: 99.98%" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 font-mono text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">{{ old('metrics_input', $metricsText) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Live URL</label>
                <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
        </div>

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Description & Architecture *</label>
            <textarea name="description" rows="6" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">{{ old('description', $project->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-xs text-zinc-700 dark:text-zinc-300">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="rounded border-zinc-300 bg-white dark:border-white/20 dark:bg-zinc-900">
            <span>Mettre en avant (Featured)</span>
        </label>

        <button type="submit" class="rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-emerald-400">
            {{ $project->exists ? 'Mettre à jour' : 'Créer le projet' }}
        </button>
    </form>
</div>
@endsection
