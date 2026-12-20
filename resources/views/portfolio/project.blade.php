@extends('layouts.app')

@section('title', $project->title . ' — ' . ($settings['developer_name'] ?? 'Bolys'))

@section('content')
<div class="mx-auto max-w-4xl space-y-8 px-4 py-12 sm:px-6">
    <a href="{{ route('home') }}#realizacje" class="inline-flex items-center gap-2 font-mono text-xs text-[#161616]/60 transition hover:text-[#b98b6e] dark:text-zinc-400">
        {{ __('portfolio.back_projects') }}
    </a>

    <div class="nova-card rounded-3xl p-8 sm:p-12">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="rounded-full border border-[#b98b6e]/40 bg-[#fffdf9] px-3.5 py-1 font-mono text-xs text-[#b98b6e] dark:bg-[#101012]">
                {{ $project->category }}
            </span>
            <div class="flex gap-3 font-mono text-xs">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="rounded-xl border border-[#161616]/15 px-3.5 py-1.5 text-[#161616] hover:border-[#b98b6e] dark:border-white/10 dark:text-zinc-300">GitHub ↗</a>
                @endif
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" class="rounded-xl bg-[#161616] px-3.5 py-1.5 font-semibold text-[#fffdf9] hover:bg-[#b98b6e] hover:text-[#161616] dark:bg-[#b98b6e] dark:text-[#161616]">Live Demo ↗</a>
                @endif
            </div>
        </div>

        <h1 class="mt-6 text-3xl font-extrabold text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ $project->title }}</h1>
        <p class="mt-3 text-base text-[#161616]/70 dark:text-zinc-400">{{ $project->tagline }}</p>

        @if($project->image_url)
            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="mt-6 w-full rounded-2xl">
        @endif

        @if(!empty($project->metrics))
            <div class="mt-8 grid grid-cols-2 gap-4 rounded-2xl border border-[#161616]/10 bg-[#fffdf9] p-5 dark:border-white/10 dark:bg-[#101012] sm:grid-cols-3">
                @foreach($project->metrics as $label => $val)
                    <div>
                        <div class="font-mono text-xs uppercase text-[#161616]/50 dark:text-zinc-500">{{ $label }}</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-[#b98b6e]">{{ $val }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8 space-y-4 border-t border-[#161616]/10 pt-8 text-sm leading-relaxed text-[#161616]/85 dark:border-white/10 dark:text-zinc-300 whitespace-pre-line">
            {{ $project->description }}
        </div>

        <div class="mt-8 border-t border-[#161616]/10 pt-6 dark:border-white/10">
            <div class="mb-3 font-mono text-xs uppercase text-[#161616]/50 dark:text-zinc-500">{{ __('portfolio.tech_stack') }}</div>
            <div class="flex flex-wrap gap-2">
                @foreach($project->tech_stack ?? [] as $tech)
                    <span class="rounded-xl border border-[#161616]/10 bg-[#fffdf9] px-3 py-1 font-mono text-xs text-[#161616] dark:border-white/10 dark:bg-[#101012] dark:text-zinc-200">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
