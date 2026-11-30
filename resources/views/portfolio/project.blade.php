@extends('layouts.app')

@section('title', $project->title . ' — ' . ($settings['developer_name'] ?? 'Bolys'))

@section('content')
<div class="mx-auto max-w-4xl space-y-8 px-4 py-12 sm:px-6">
    <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-2 font-mono text-xs text-zinc-500 transition hover:text-emerald-600 dark:text-zinc-400 dark:hover:text-emerald-400">
        {{ __('portfolio.back_projects') }}
    </a>

    <div class="bento-card rounded-3xl p-7 sm:p-10">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 font-mono text-xs text-emerald-700 dark:text-emerald-300">
                {{ $project->category }}
            </span>
            <div class="flex gap-3 font-mono text-xs">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="rounded-lg border border-zinc-300 px-3 py-1.5 text-zinc-700 hover:border-zinc-500 hover:text-zinc-950 dark:border-white/10 dark:text-zinc-300 dark:hover:border-white/25 dark:hover:text-white">GitHub ↗</a>
                @endif
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" class="rounded-lg bg-emerald-500 px-3 py-1.5 font-semibold text-zinc-950 hover:bg-emerald-400">Live Demo ↗</a>
                @endif
            </div>
        </div>

        <h1 class="mt-5 text-3xl font-bold text-zinc-900 dark:text-white sm:text-4xl">{{ $project->title }}</h1>
        <p class="mt-3 text-base text-zinc-600 dark:text-zinc-400">{{ $project->tagline }}</p>

        @if(!empty($project->metrics))
            <div class="mt-8 grid grid-cols-2 gap-4 rounded-2xl border border-zinc-200 bg-white/70 p-5 dark:border-white/[0.07] dark:bg-zinc-950/70 sm:grid-cols-3">
                @foreach($project->metrics as $label => $val)
                    <div>
                        <div class="font-mono text-xs uppercase text-zinc-500">{{ $label }}</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $val }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8 space-y-4 border-t border-zinc-200 pt-8 text-sm leading-relaxed text-zinc-700 dark:border-white/[0.07] dark:text-zinc-300 whitespace-pre-line">
            {{ $project->description }}
        </div>

        <div class="mt-8 border-t border-zinc-200 pt-6 dark:border-white/[0.07]">
            <div class="mb-3 font-mono text-xs uppercase text-zinc-500">{{ __('portfolio.tech_stack') }}</div>
            <div class="flex flex-wrap gap-2">
                @foreach($project->tech_stack ?? [] as $tech)
                    <span class="rounded-lg border border-zinc-200 bg-zinc-100 px-3 py-1 font-mono text-xs text-zinc-800 dark:border-white/10 dark:bg-zinc-900 dark:text-zinc-200">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
