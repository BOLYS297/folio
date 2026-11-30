@extends('layouts.app')

@section('title', $article->title . ' — ' . ($settings['developer_name'] ?? 'Bolys'))

@section('content')
<article class="mx-auto max-w-3xl space-y-8 px-4 py-12 sm:px-6">
    <a href="{{ route('home') }}#articles" class="inline-flex items-center gap-2 font-mono text-xs text-zinc-500 transition hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400">
        {{ __('portfolio.back_articles') }}
    </a>

    <div class="bento-card rounded-3xl p-7 sm:p-10">
        <div class="flex flex-wrap items-center gap-3 font-mono text-xs text-zinc-500 dark:text-zinc-400">
            <span>{{ $article->published_at?->format('d M Y') }}</span>
            <span>•</span>
            <span>{{ $article->reading_time }} {{ __('portfolio.min_read') }}</span>
            <span>•</span>
            <span>{{ $article->views_count }} {{ __('portfolio.views') }}</span>
        </div>

        <h1 class="mt-4 text-3xl font-bold text-zinc-900 dark:text-white sm:text-4xl">{{ $article->title }}</h1>
        <p class="mt-3 text-base text-zinc-600 dark:text-zinc-400">{{ $article->excerpt }}</p>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach($article->tags ?? [] as $tag)
                <span class="rounded-md bg-zinc-100 px-2.5 py-1 font-mono text-xs text-emerald-700 dark:bg-zinc-900 dark:text-emerald-400">#{{ $tag }}</span>
            @endforeach
        </div>

        <div class="mt-8 border-t border-zinc-200 pt-8 text-sm leading-7 text-zinc-700 dark:border-white/[0.08] dark:text-zinc-300 space-y-4">
            {!! \Illuminate\Support\Str::markdown($article->content) !!}
        </div>
    </div>
</article>
@endsection
