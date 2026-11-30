@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-20 px-4 py-12 sm:px-6 lg:py-16">

    <!-- HERO BENTO GRID -->
    <section class="grid grid-cols-1 gap-5 lg:grid-cols-12">
        <!-- Main Identity Card -->
        <div class="bento-card flex flex-col justify-between rounded-3xl p-7 sm:p-10 lg:col-span-7">
            <div>
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                    </span>
                    {{ $settings['availability'] ?? 'Disponible pour missions & architecture' }}
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white sm:text-5xl sm:leading-[1.1]">
                    {{ $settings['developer_name'] ?? 'Bolys' }}
                    <span class="block bg-gradient-to-r from-emerald-500 via-cyan-500 to-zinc-700 dark:from-emerald-400 dark:via-cyan-300 dark:to-zinc-200 bg-clip-text text-transparent">
                        {{ $settings['role_title'] ?? 'Full-Stack Architect' }}
                    </span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-zinc-600 dark:text-zinc-400">
                    {{ $settings['bio_short'] ?? 'Je conçois des systèmes web haute performance, des APIs résilientes et des interfaces chirurgicales.' }}
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#contact" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-emerald-400">
                    {{ __('portfolio.start_project') }}
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="#projects" class="inline-flex items-center gap-2 rounded-xl border border-zinc-300 bg-white/70 px-5 py-2.5 text-sm font-medium text-zinc-800 transition hover:border-zinc-400 hover:bg-white dark:border-white/10 dark:bg-white/[0.03] dark:text-white dark:hover:border-white/25 dark:hover:bg-white/[0.07]">
                    {{ __('portfolio.explore_work') }}
                </a>
                <button
                    type="button"
                    @click="toggle()"
                    class="inline-flex items-center gap-2 rounded-xl border border-zinc-300 px-4 py-2.5 font-mono text-xs text-zinc-600 transition hover:border-emerald-500/40 hover:text-emerald-600 dark:border-white/10 dark:text-zinc-400 dark:hover:text-emerald-300"
                >
                    <span>⌘K</span>
                    <span>Command Palette</span>
                </button>
            </div>
        </div>

        <!-- Interactive Terminal Bento (always dark terminal aesthetics) -->
        <div
            class="flex flex-col overflow-hidden rounded-3xl border border-zinc-800 bg-zinc-950 text-zinc-200 shadow-xl lg:col-span-5"
            x-data="devTerminal()"
        >
            <div class="flex items-center justify-between border-b border-white/[0.07] bg-zinc-900/90 px-4 py-3">
                <div class="flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-amber-500/80"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500/80"></span>
                </div>
                <span class="font-mono text-[11px] text-zinc-400">bolys@prod:~ (interactive)</span>
                <button type="button" @click="clear()" class="font-mono text-[10px] text-zinc-500 hover:text-zinc-300">clear</button>
            </div>

            <div class="flex-1 space-y-2 overflow-y-auto p-4 font-mono text-xs leading-relaxed max-h-64 min-h-56" x-ref="termBody">
                <template x-for="(line, i) in history" :key="i">
                    <div>
                        <template x-if="line.type === 'cmd'">
                            <div class="text-zinc-300">
                                <span class="text-emerald-400">➜</span>
                                <span class="text-cyan-400">~</span>
                                <span x-text="line.text"></span>
                            </div>
                        </template>
                        <template x-if="line.type === 'out'">
                            <div class="whitespace-pre-line text-zinc-400 pl-4" x-text="line.text"></div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Quick command chips + input -->
            <div class="border-t border-white/[0.07] bg-zinc-900/60 p-3">
                <div class="mb-2 flex flex-wrap gap-1.5">
                    <template x-for="c in ['whoami', 'stack', 'metrics', 'help']" :key="c">
                        <button
                            type="button"
                            @click="runCmd(c)"
                            class="rounded-md border border-white/10 bg-zinc-900 px-2 py-0.5 font-mono text-[10px] text-zinc-400 transition hover:border-emerald-500/40 hover:text-emerald-300"
                            x-text="c"
                        ></button>
                    </template>
                </div>
                <form @submit.prevent="submit()" class="flex items-center gap-2 font-mono text-xs">
                    <span class="text-emerald-400">$</span>
                    <input
                        x-model="input"
                        type="text"
                        placeholder="{{ __('portfolio.term_placeholder') }}"
                        class="w-full bg-transparent text-white placeholder-zinc-600 focus:outline-none"
                    >
                </form>
            </div>
        </div>
    </section>

    <!-- METRICS STRIP BENTO -->
    <section class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">{{ __('portfolio.metric_exp') }}</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $settings['years_exp'] ?? '5+' }} {{ __('portfolio.metric_years') }}</div>
            <div class="mt-1 text-xs text-emerald-600 dark:text-emerald-400">{{ __('portfolio.metric_exp_sub') }}</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">{{ __('portfolio.metric_projects') }}</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $projects->count() }}</div>
            <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('portfolio.metric_projects_sub') }}</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">{{ __('portfolio.metric_stack') }}</div>
            <div class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $skills->flatten()->count() }}</div>
            <div class="mt-1 text-xs text-cyan-600 dark:text-cyan-400">{{ __('portfolio.metric_stack_sub') }}</div>
        </div>
        <div class="bento-card rounded-2xl p-5">
            <div class="font-mono text-xs text-zinc-500">{{ __('portfolio.metric_api') }}</div>
            <div class="mt-1 font-mono text-lg font-bold text-emerald-600 dark:text-emerald-400">200 OK</div>
            <a href="{{ route('api.overview') }}" target="_blank" class="mt-1 inline-block font-mono text-xs text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">GET /api/v1/portfolio →</a>
        </div>
    </section>

    <!-- PROJECTS BENTO -->
    <section id="projects" class="space-y-6" x-data="{ activeCategory: 'all' }">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('portfolio.projects_kicker') }}</span>
                <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white sm:text-3xl">{{ __('portfolio.projects_title') }}</h2>
            </div>

            @php
                $categories = $projects->pluck('category')->unique()->values();
            @endphp
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-emerald-500 text-zinc-950 font-semibold' : 'bg-white text-zinc-600 border border-zinc-200 hover:text-zinc-900 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:text-white dark:border-white/10'"
                    class="rounded-lg px-3 py-1.5 text-xs transition"
                >
                    {{ __('portfolio.filter_all') }}
                </button>
                @foreach($categories as $cat)
                    <button
                        type="button"
                        @click="activeCategory = '{{ $cat }}'"
                        :class="activeCategory === '{{ $cat }}' ? 'bg-emerald-500 text-zinc-950 font-semibold' : 'bg-white text-zinc-600 border border-zinc-200 hover:text-zinc-900 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:text-white dark:border-white/10'"
                        class="rounded-lg px-3 py-1.5 text-xs transition"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @forelse($projects as $project)
                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $project->category }}'"
                    x-transition
                    class="bento-card group flex flex-col justify-between rounded-3xl p-6 sm:p-7 {{ $project->is_featured ? 'md:col-span-1 ring-1 ring-emerald-500/20' : '' }}"
                >
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full border border-zinc-200 bg-zinc-100 px-3 py-1 font-mono text-[11px] text-emerald-700 dark:border-white/10 dark:bg-zinc-900 dark:text-emerald-400">
                                {{ $project->category }}
                            </span>
                            @if($project->is_featured)
                                <span class="font-mono text-[11px] text-amber-600 dark:text-amber-300">★ Featured</span>
                            @endif
                        </div>

                        <h3 class="mt-4 text-xl font-bold text-zinc-900 dark:text-white transition group-hover:text-emerald-600 dark:group-hover:text-emerald-300">
                            <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                            {{ $project->tagline }}
                        </p>

                        @if(!empty($project->metrics))
                            <div class="mt-5 grid grid-cols-3 gap-2 rounded-2xl border border-zinc-200/80 bg-white/70 p-3 dark:border-white/[0.06] dark:bg-zinc-950/60">
                                @foreach($project->metrics as $label => $val)
                                    <div>
                                        <div class="font-mono text-[10px] uppercase text-zinc-500">{{ $label }}</div>
                                        <div class="font-mono text-sm font-semibold text-zinc-900 dark:text-white">{{ $val }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($project->tech_stack ?? [] as $tech)
                                <span class="rounded-md border border-zinc-200 bg-zinc-100/80 px-2.5 py-1 font-mono text-[11px] text-zinc-700 dark:border-white/[0.07] dark:bg-white/[0.03] dark:text-zinc-300">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between border-t border-zinc-200/80 pt-4 text-xs dark:border-white/[0.06]">
                            <a href="{{ route('projects.show', $project) }}" class="font-medium text-emerald-600 hover:text-emerald-500 dark:text-emerald-400 dark:hover:text-emerald-300">
                                {{ __('portfolio.read_arch') }}
                            </a>
                            <div class="flex items-center gap-3 font-mono text-zinc-500 dark:text-zinc-400">
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="hover:text-zinc-900 dark:hover:text-white">GitHub</a>
                                @endif
                                @if($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" class="hover:text-zinc-900 dark:hover:text-white">Live ↗</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bento-card col-span-2 rounded-3xl p-10 text-center text-zinc-500">
                    {{ __('portfolio.no_projects') }}
                </div>
            @endforelse
        </div>
    </section>

    <!-- SKILLS MATRIX BENTO -->
    <section id="skills" class="space-y-6">
        <div>
            <span class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('portfolio.skills_kicker') }}</span>
            <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white sm:text-3xl">{{ __('portfolio.skills_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach($skills as $category => $items)
                <div class="bento-card rounded-3xl p-6">
                    <h3 class="mb-5 flex items-center justify-between font-mono text-sm font-semibold text-zinc-900 dark:text-white">
                        <span>{{ $category }}</span>
                        <span class="text-xs text-zinc-500">{{ $items->count() }} {{ __('portfolio.modules') }}</span>
                    </h3>
                    <div class="space-y-4">
                        @foreach($items as $skill)
                            <div>
                                <div class="mb-1.5 flex items-center justify-between text-xs">
                                    <span class="font-medium text-zinc-800 dark:text-zinc-200">{{ $skill->name }}</span>
                                    <span class="font-mono text-zinc-500 dark:text-zinc-400">{{ $skill->years_experience }}{{ app()->getLocale() === 'fr' ? 'a' : 'y' }} • {{ $skill->level }}%</span>
                                </div>
                                <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800/90">
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-cyan-400"
                                        style="width: {{ $skill->level }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ENGINEERING NOTES / ARTICLES -->
    <section id="articles" class="space-y-6">
        <div>
            <span class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('portfolio.articles_kicker') }}</span>
            <h2 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white sm:text-3xl">{{ __('portfolio.articles_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach($articles as $article)
                <a href="{{ route('articles.show', $article) }}" class="bento-card group flex flex-col justify-between rounded-3xl p-6">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-zinc-500">
                            <span>{{ $article->published_at?->format('d M Y') }}</span>
                            <span>{{ $article->reading_time }} min • {{ $article->views_count }} {{ __('portfolio.views') }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-zinc-900 dark:text-white transition group-hover:text-emerald-600 dark:group-hover:text-emerald-300">
                            {{ $article->title }}
                        </h3>
                        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ $article->excerpt }}</p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-1.5">
                        @foreach($article->tags ?? [] as $tag)
                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 font-mono text-[10px] text-zinc-600 dark:bg-zinc-900 dark:text-zinc-400">#{{ $tag }}</span>
                        @endforeach
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- CONTACT BENTO -->
    <section id="contact" class="grid grid-cols-1 gap-5 lg:grid-cols-12" x-data="contactForm()">
        <div class="bento-card flex flex-col justify-between rounded-3xl p-7 lg:col-span-5">
            <div>
                <span class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('portfolio.contact_kicker') }}</span>
                <h2 class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">{{ __('portfolio.contact_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400">
                    {{ __('portfolio.contact_desc') }}
                </p>
            </div>

            <div class="mt-8 space-y-3 text-sm">
                <div class="flex items-center justify-between rounded-2xl border border-zinc-200 bg-white/80 p-3.5 dark:border-white/[0.07] dark:bg-zinc-950/60">
                    <div>
                        <div class="font-mono text-[10px] text-zinc-500">EMAIL</div>
                        <div class="font-mono text-xs text-zinc-900 dark:text-white">{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}</div>
                    </div>
                    <button
                        type="button"
                        @click="copyEmail('{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}')"
                        class="rounded-lg border border-zinc-200 px-2.5 py-1 font-mono text-[11px] text-zinc-600 hover:border-emerald-500/40 hover:text-emerald-600 dark:border-white/10 dark:text-zinc-300 dark:hover:text-emerald-300"
                        x-text="copied ? @json(__('portfolio.copied')) : @json(__('portfolio.copy'))"
                    ></button>
                </div>

                <div class="flex gap-3">
                    @if(!empty($settings['github_url']))
                        <a href="{{ $settings['github_url'] }}" target="_blank" class="flex-1 rounded-xl border border-zinc-200 bg-white/80 py-2.5 text-center font-mono text-xs text-zinc-700 transition hover:border-zinc-400 hover:text-zinc-950 dark:border-white/[0.07] dark:bg-zinc-950/60 dark:text-zinc-300 dark:hover:border-white/25 dark:hover:text-white">
                            GitHub ↗
                        </a>
                    @endif
                    @if(!empty($settings['linkedin_url']))
                        <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="flex-1 rounded-xl border border-zinc-200 bg-white/80 py-2.5 text-center font-mono text-xs text-zinc-700 transition hover:border-zinc-400 hover:text-zinc-950 dark:border-white/[0.07] dark:bg-zinc-950/60 dark:text-zinc-300 dark:hover:border-white/25 dark:hover:text-white">
                            LinkedIn ↗
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="bento-card rounded-3xl p-7 lg:col-span-7">
            <form @submit.prevent="submit()" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">{{ __('portfolio.form_name') }}</label>
                        <input x-model="form.name" type="text" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950/80 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">{{ __('portfolio.form_email') }}</label>
                        <input x-model="form.email" type="email" required class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950/80 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">{{ __('portfolio.form_subject') }}</label>
                        <input x-model="form.subject" type="text" required placeholder="{{ __('portfolio.form_subject_ph') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950/80 dark:text-white dark:placeholder-zinc-600">
                    </div>
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">{{ __('portfolio.form_budget') }}</label>
                        <select x-model="form.budget" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950/80 dark:text-white">
                            <option value="">{{ __('portfolio.form_budget_none') }}</option>
                            <option value="< 5k€">&lt; 5k€</option>
                            <option value="5k€ - 15k€">5k€ - 15k€</option>
                            <option value="15k€+">15k€+</option>
                            <option value="CDI / Long terme">{{ __('portfolio.form_budget_long') }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block font-mono text-xs text-zinc-600 dark:text-zinc-400">{{ __('portfolio.form_message') }}</label>
                    <textarea x-model="form.message" rows="4" required minlength="10" placeholder="{{ __('portfolio.form_message_ph') }}" class="w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 placeholder-zinc-400 focus:border-emerald-500 focus:outline-none dark:border-white/10 dark:bg-zinc-950/80 dark:text-white dark:placeholder-zinc-600"></textarea>
                </div>

                <div x-show="feedback" x-cloak :class="isError ? 'border-rose-500/40 bg-rose-500/10 text-rose-600 dark:text-rose-300' : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300'" class="rounded-xl border px-4 py-2.5 text-xs" x-text="feedback"></div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-6 py-2.5 text-sm font-semibold text-zinc-950 transition hover:bg-emerald-400 disabled:opacity-50"
                >
                    <span x-show="!loading">{{ __('portfolio.form_submit') }}</span>
                    <span x-show="loading" x-cloak>{{ __('portfolio.form_sending') }}</span>
                </button>
            </form>
        </div>
    </section>

</div>

<script>
    function devTerminal() {
        return {
            input: '',
            history: [
                { type: 'out', text: @json(__('portfolio.term_welcome', ['name' => strtolower($settings['developer_name'] ?? 'bolys')])) },
            ],
            commands: {
                help: @json(__('portfolio.term_help')),
                whoami: '{{ $settings['developer_name'] ?? 'Bolys' }} — {{ $settings['role_title'] ?? 'Full-Stack Architect' }} ({{ $settings['location'] ?? 'Remote' }})',
                stack: 'Backend: PHP 8.5, Laravel 13, Go\nFrontend: Tailwind v4, Alpine.js, TypeScript/React\nData: PostgreSQL, Redis, ClickHouse, Docker',
                metrics: 'Projects: {{ $projects->count() }} | Exp: {{ $settings['years_exp'] ?? '5+' }} | Uptime SLA: 99.98%',
                api: 'REST Endpoint: GET /api/v1/portfolio',
                admin: @json(__('portfolio.term_redirect_admin')),
            },
            submit() {
                const cmd = this.input.trim().toLowerCase();
                if (!cmd) return;
                this.input = '';
                this.runCmd(cmd);
            },
            runCmd(cmd) {
                if (cmd === 'clear') {
                    this.clear();
                    return;
                }
                this.history.push({ type: 'cmd', text: cmd });
                if (cmd === 'admin') {
                    this.history.push({ type: 'out', text: this.commands.admin });
                    setTimeout(() => window.location.href = '{{ route('admin.dashboard') }}', 500);
                } else if (this.commands[cmd]) {
                    this.history.push({ type: 'out', text: this.commands[cmd] });
                } else {
                    this.history.push({ type: 'out', text: `bash: ${cmd}: ` + @json(__('portfolio.term_not_found')) });
                }
                this.$nextTick(() => {
                    const el = this.$refs.termBody;
                    if (el) el.scrollTop = el.scrollHeight;
                });
            },
            clear() {
                this.history = [];
            }
        };
    }

    function contactForm() {
        return {
            copied: false,
            loading: false,
            feedback: '',
            isError: false,
            form: { name: '', email: '', subject: '', budget: '', message: '' },
            copyEmail(email) {
                navigator.clipboard?.writeText(email);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },
            async submit() {
                this.loading = true;
                this.feedback = '';
                this.isError = false;
                try {
                    const res = await fetch('{{ route('contact.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify(this.form),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.isError = true;
                        this.feedback = data.message || @json(__('portfolio.form_error'));
                    } else {
                        this.feedback = data.message;
                        this.form = { name: '', email: '', subject: '', budget: '', message: '' };
                    }
                } catch {
                    this.isError = true;
                    this.feedback = @json(__('portfolio.form_net_error'));
                } finally {
                    this.loading = false;
                }
            }
        };
    }
</script>
@endsection
