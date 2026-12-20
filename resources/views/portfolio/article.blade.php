@extends('layouts.app')

@section('title', $article->title . ' — ' . ($settings['developer_name'] ?? 'Bolys'))

@section('content')
<article class="mx-auto max-w-3xl space-y-8 px-4 py-12 sm:px-6">
    <a href="{{ route('home') }}#zespol" class="inline-flex items-center gap-2 font-mono text-xs text-[#161616]/60 transition hover:text-[#b98b6e] dark:text-zinc-400">
        {{ __('portfolio.back_articles') }}
    </a>

    <div class="nova-card rounded-3xl p-8 sm:p-12">
        <div class="flex flex-wrap items-center gap-3 font-mono text-xs text-[#161616]/55 dark:text-zinc-400">
            <span>{{ $article->published_at?->format('d M Y') }}</span>
            <span>•</span>
            <span>{{ $article->reading_time }} {{ __('portfolio.min_read') }}</span>
            <span>•</span>
            <span>{{ $article->views_count }} {{ __('portfolio.views') }}</span>
        </div>

        <h1 class="mt-4 text-3xl font-extrabold text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ $article->title }}</h1>
        <p class="mt-3 text-base text-[#161616]/70 dark:text-zinc-400">{{ $article->excerpt }}</p>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach($article->tags ?? [] as $tag)
                <span class="rounded-lg bg-[#fffdf9] px-2.5 py-1 font-mono text-xs text-[#b98b6e] dark:bg-[#101012]">#{{ $tag }}</span>
            @endforeach
        </div>

        <div class="mt-8 border-t border-[#161616]/10 pt-8 text-sm leading-7 text-[#161616]/85 dark:border-white/10 dark:text-zinc-300 space-y-4">
            {!! \Illuminate\Support\Str::markdown($article->content) !!}
        </div>
    </div>
</article>
@endsection
