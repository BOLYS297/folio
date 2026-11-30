@extends('admin.layout')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <a href="{{ route('admin.articles.index') }}" class="font-mono text-xs text-zinc-500 hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400">← Retour aux articles</a>
    <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $article->exists ? 'Éditer l\'article' : 'Nouvel article' }}</h1>

    <form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="bento-card space-y-4 rounded-3xl p-6 sm:p-8">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Titre *</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Slug (optionnel)</label>
                <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Tags (virgules)</label>
                <input type="text" name="tags_input" value="{{ old('tags_input', implode(', ', $article->tags ?? [])) }}" placeholder="Laravel, Architecture" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
            <div>
                <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Lecture (min)</label>
                <input type="number" name="reading_time" value="{{ old('reading_time', $article->reading_time ?? 5) }}" min="1" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">
            </div>
        </div>

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Résumé (Excerpt) *</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div>
            <label class="mb-1 block font-mono text-xs text-zinc-600 dark:text-zinc-400">Contenu Markdown *</label>
            <textarea name="content" rows="10" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2 font-mono text-xs text-zinc-900 dark:border-white/10 dark:bg-zinc-950 dark:text-white">{{ old('content', $article->content) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-xs text-zinc-700 dark:text-zinc-300">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->exists ? $article->is_published : true)) class="rounded border-zinc-300 bg-white dark:border-white/20 dark:bg-zinc-900">
            <span>Publier immédiatement</span>
        </label>

        <button type="submit" class="rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-emerald-400">
            {{ $article->exists ? 'Enregistrer' : 'Publier l\'article' }}
        </button>
    </form>
</div>
@endsection
