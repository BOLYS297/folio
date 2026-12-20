@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[88rem] space-y-24 px-4 py-10 sm:px-6 lg:py-14">

    @php $fr = app()->getLocale() === 'fr'; @endphp
    @include('portfolio.hero')

    <section id="realizacje" class="space-y-8" x-data="{ activeCategory: 'all' }">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-[#ab3815] dark:text-orange-300">{{ __('portfolio.projects_kicker') }}</span>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ __('portfolio.projects_title') }}</h2>
            </div>

            @php
                $categories = $projects->pluck('category')->unique()->values();
            @endphp
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-[#161616] text-[#fffdf9] dark:bg-[#b98b6e] dark:text-[#161616] font-semibold' : 'bg-[#f4f0e9] text-[#161616]/70 border border-[#161616]/10 hover:text-[#161616] dark:bg-[#18181b] dark:text-zinc-400 dark:border-white/10 dark:hover:text-white'"
                    class="rounded-xl px-3.5 py-1.5 text-xs transition"
                >
                    {{ __('portfolio.filter_all') }}
                </button>
                @foreach($categories as $cat)
                    <button
                        type="button"
                        @click="activeCategory = '{{ $cat }}'"
                        :class="activeCategory === '{{ $cat }}' ? 'bg-[#161616] text-[#fffdf9] dark:bg-[#b98b6e] dark:text-[#161616] font-semibold' : 'bg-[#f4f0e9] text-[#161616]/70 border border-[#161616]/10 hover:text-[#161616] dark:bg-[#18181b] dark:text-zinc-400 dark:border-white/10 dark:hover:text-white'"
                        class="rounded-xl px-3.5 py-1.5 text-xs transition"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @forelse($projects as $project)
                <article
                    x-show="activeCategory === 'all' || activeCategory === '{{ $project->category }}'"
                    x-transition
                    class="nova-card group flex flex-col justify-between rounded-3xl p-7 sm:p-8"
                >
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full border border-[#b98b6e]/35 bg-[#fffdf9] px-3 py-1 font-mono text-[11px] text-[#ab3815] dark:text-orange-300 dark:bg-[#101012]">
                                {{ $project->category }}
                            </span>
                            @if($project->is_featured)
                                <span class="font-mono text-[11px] font-semibold text-[#ab3815] dark:text-orange-300">★ {{ $fr ? 'À la une' : 'Featured' }}</span>
                            @endif
                        </div>

                        @if($project->image_url)
                            <img class="mt-5 aspect-video w-full rounded-xl object-cover" loading="lazy" src="{{ $project->image_url }}" alt="{{ $project->title }}">
                        @endif
                        <h3 class="mt-5 text-2xl font-bold text-[#161616] transition group-hover:text-[#ab3815] dark:text-orange-300 dark:text-[#fffdf9]">
                            <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a>
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">
                            {{ $project->tagline }}
                        </p>

                        @if(!empty($project->metrics))
                            <div class="mt-6 grid grid-cols-3 gap-3 rounded-2xl border border-[#161616]/10 bg-[#fffdf9] p-4 dark:border-white/10 dark:bg-[#101012]">
                                @foreach($project->metrics as $label => $val)
                                    <div>
                                        <div class="font-mono text-[10px] uppercase text-[#161616]/50 dark:text-zinc-500">{{ $label }}</div>
                                        <div class="mt-0.5 font-mono text-sm font-bold text-[#161616] dark:text-white">{{ $val }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="mt-7 space-y-4">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($project->tech_stack ?? [] as $tech)
                                <span class="rounded-lg border border-[#161616]/10 bg-[#fffdf9] px-2.5 py-1 font-mono text-[11px] text-[#161616]/80 dark:border-white/10 dark:bg-[#101012] dark:text-zinc-300">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <div class="flex items-center justify-between border-t border-[#161616]/10 pt-4 text-xs dark:border-white/10">
                            <a href="{{ route('projects.show', $project->slug) }}" class="font-semibold text-[#161616] hover:text-[#ab3815] dark:text-orange-300 dark:text-[#ab3815] dark:text-orange-300">
                                {{ __('portfolio.read_arch') }}
                            </a>
                            <div class="flex items-center gap-3 font-mono text-[#161616]/60 dark:text-zinc-400">
                                @if($project->github_url)
                                    <a href="{{ $project->github_url }}" target="_blank" class="hover:text-[#161616] dark:hover:text-white">GitHub</a>
                                @endif
                                @if($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" class="hover:text-[#161616] dark:hover:text-white">Live ↗</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="nova-card col-span-2 rounded-3xl p-10 text-center text-zinc-500">
                    {{ __('portfolio.no_projects') }}
                </div>
            @endforelse
        </div>
    </section>


    <section id="parcours" class="grid gap-9 border-y border-current/15 py-14 lg:grid-cols-[1fr_1.6fr]">
        <div>
            <h2 class="text-4xl font-bold tracking-tight">{{ __('portfolio.nav_opinions') }}</h2>
            @if(!empty($settings['portrait']))
                <img src="{{ $settings['portrait'] }}" alt="{{ $settings['developer_name'] ?? 'Bolys' }}" loading="lazy" class="mt-6 aspect-[4/5] w-full max-w-sm rounded-t-full rounded-b-xl object-cover">
            @endif
            @if(!empty($settings['cv']))
                <a class="mt-6 inline-block font-semibold underline underline-offset-4" href="{{ $settings['cv'] }}" download>{{ $fr ? 'Télécharger mon CV' : 'Download my CV' }} (PDF) ↓</a>
            @endif
        </div>
        <div>
            <p class="text-lg leading-relaxed whitespace-pre-line">{{ $fr && !empty($settings['story']) ? $settings['story'] : __('portfolio.story') }}</p>
            <details class="mt-7">
                <summary class="mb-4 cursor-pointer font-mono">>_ Terminal</summary>
        <div
            class="flex flex-col overflow-hidden rounded-3xl border border-[#161616]/15 bg-[#161616] text-[#f4f0e9] shadow-xl lg:col-span-5"
            x-data="devTerminal()"
        >
            <div class="flex items-center justify-between border-b border-white/10 bg-black/30 px-5 py-3.5">
                <div class="flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#b98b6e]"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-white/30"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                </div>
                <span class="font-mono text-[11px] text-[#f4f0e9]/60">{{ strtolower($settings['developer_name'] ?? 'bolys') }}@prod:~</span>
                <button type="button" @click="clear()" class="font-mono text-[10px] text-[#f4f0e9]/50 hover:text-[#ab3815] dark:text-orange-300">clear</button>
            </div>

            <div class="flex-1 space-y-2 overflow-y-auto p-5 font-mono text-xs leading-relaxed max-h-72 min-h-60" x-ref="termBody">
                <template x-for="(line, i) in history" :key="i">
                    <div>
                        <template x-if="line.type === 'cmd'">
                            <div class="text-[#fffdf9]">
                                <span class="text-[#ab3815] dark:text-orange-300">➜</span>
                                <span class="text-white/50">~</span>
                                <span x-text="line.text"></span>
                            </div>
                        </template>
                        <template x-if="line.type === 'out'">
                            <div class="whitespace-pre-line text-[#f4f0e9]/75 pl-4" x-text="line.text"></div>
                        </template>
                    </div>
                </template>
            </div>

            <div class="border-t border-white/10 bg-black/25 p-4">
                <div class="mb-2.5 flex flex-wrap gap-1.5">
                    <template x-for="c in ['whoami', 'stack', 'metrics', 'help']" :key="c">
                        <button
                            type="button"
                            @click="runCmd(c)"
                            class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 font-mono text-[10px] text-[#f4f0e9]/75 transition hover:border-[#b98b6e] hover:text-[#ab3815] dark:text-orange-300"
                            x-text="c"
                        ></button>
                    </template>
                </div>
                <form @submit.prevent="submit()" class="flex items-center gap-2 font-mono text-xs">
                    <span class="text-[#ab3815] dark:text-orange-300">$</span>
                    <input
                        x-model="input"
                        type="text"
                        placeholder="{{ __('portfolio.term_placeholder') }}"
                        class="w-full bg-transparent text-white placeholder-white/35 focus:outline-none"
                    >
                </form>
            </div>
        </div>

            </details>
        </div>
    </section>
    <!-- #services : Engineering Services + Technical Stack Matrix -->
    <section id="services" class="space-y-8">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-[#ab3815] dark:text-orange-300">{{ __('portfolio.services_kicker') }}</span>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ __('portfolio.services_title') }}</h2>
        </div>

        <!-- 3 Editorial Service Pillars (Nova style) -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div class="nova-card rounded-3xl p-7">
                <div class="mb-4 font-mono text-xs font-bold text-[#ab3815] dark:text-orange-300">01</div>
                <h3 class="text-lg font-bold text-[#161616] dark:text-[#fffdf9]">{{ __('portfolio.srv_1_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.srv_1_desc') }}</p>
            </div>
            <div class="nova-card rounded-3xl p-7">
                <div class="mb-4 font-mono text-xs font-bold text-[#ab3815] dark:text-orange-300">02</div>
                <h3 class="text-lg font-bold text-[#161616] dark:text-[#fffdf9]">{{ __('portfolio.srv_2_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.srv_2_desc') }}</p>
            </div>
            <div class="nova-card rounded-3xl p-7">
                <div class="mb-4 font-mono text-xs font-bold text-[#ab3815] dark:text-orange-300">03</div>
                <h3 class="text-lg font-bold text-[#161616] dark:text-[#fffdf9]">{{ __('portfolio.srv_3_title') }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.srv_3_desc') }}</p>
            </div>
        </div>

    </section>
    <!-- #zespol : Engineering Notes & Articles -->
    <section id="zespol" class="space-y-8">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-[#ab3815] dark:text-orange-300">{{ __('portfolio.articles_kicker') }}</span>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ __('portfolio.articles_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="nova-card group flex flex-col justify-between rounded-3xl p-7">
                    <div>
                        <div class="flex items-center justify-between font-mono text-[11px] text-[#161616]/55 dark:text-zinc-400">
                            <span>{{ $article->published_at?->format('d M Y') }}</span>
                            <span>{{ $article->reading_time }} min • {{ $article->views_count }} {{ __('portfolio.views') }}</span>
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-[#161616] transition group-hover:text-[#ab3815] dark:text-orange-300 dark:text-[#fffdf9]">
                            {{ $article->title }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">{{ $article->excerpt }}</p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-1.5">
                        @foreach($article->tags ?? [] as $tag)
                            <span class="rounded-lg bg-[#fffdf9] px-2.5 py-1 font-mono text-[10px] text-[#ab3815] dark:text-orange-300 dark:bg-[#101012]">#{{ $tag }}</span>
                        @endforeach
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- #faq3 : Interactive FAQ Accordion -->
    <section id="faq3" class="space-y-8" x-data="{ openFaq: 0 }">
        <div>
            <span class="font-mono text-xs uppercase tracking-widest text-[#ab3815] dark:text-orange-300">{{ __('portfolio.faq_kicker') }}</span>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-[#161616] dark:text-[#fffdf9] sm:text-4xl">{{ __('portfolio.faq_title') }}</h2>
        </div>

        @php
            $faqs = app()->getLocale() === 'fr' ? [
                ['q' => 'Quels projets puis-je vous confier ?', 'a' => 'Une application mobile Flutter, une boutique en ligne, un outil de gestion ou une API Laravel.'],
                ['q' => 'Comment démarrer ?', 'a' => 'Décrivez votre activité, le problème à résoudre et les personnes qui utiliseront le produit dans le formulaire ci-dessous.'],
            ] : [
                ['q' => 'What do you build?', 'a' => 'Flutter mobile apps, online stores, business tools and Laravel APIs.'],
                ['q' => 'How do we start?', 'a' => 'Tell me about your business, the problem and your users in the form below.'],
            ];
        @endphp

        <div class="space-y-3">
            @foreach($faqs as $idx => $faq)
                <div class="nova-card overflow-hidden rounded-2xl">
                    <button
                        type="button"
                        @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                        class="flex w-full items-center justify-between px-6 py-5 text-left text-base font-bold text-[#161616] dark:text-[#fffdf9]"
                    >
                        <span>{{ $faq['q'] }}</span>
                        <span class="ml-4 font-mono text-lg text-[#ab3815] dark:text-orange-300" x-text="openFaq === {{ $idx }} ? '−' : '+'"></span>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" x-collapse x-cloak class="border-t border-[#161616]/10 px-6 py-4 text-sm leading-relaxed text-[#161616]/75 dark:border-white/10 dark:text-zinc-400">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- #contact : Editorial Contact -->
    <section id="contact" class="grid grid-cols-1 gap-6 lg:grid-cols-12" x-data="contactForm()">
        <div class="nova-card flex flex-col justify-between rounded-3xl p-8 lg:col-span-5">
            <div>
                <span class="font-mono text-xs uppercase tracking-widest text-[#ab3815] dark:text-orange-300">{{ __('portfolio.contact_kicker') }}</span>
                <h2 class="mt-2 text-3xl font-bold text-[#161616] dark:text-[#fffdf9]">{{ __('portfolio.contact_title') }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-[#161616]/70 dark:text-zinc-400">
                    {{ __('portfolio.contact_desc') }}
                </p>
            </div>

            <div class="mt-8 space-y-3 text-sm">
                <div class="flex items-center justify-between rounded-2xl border border-[#161616]/10 bg-[#fffdf9] p-4 dark:border-white/10 dark:bg-[#101012]">
                    <div>
                        <div class="font-mono text-[10px] text-[#ab3815] dark:text-orange-300">EMAIL</div>
                        <div class="font-mono text-xs font-medium text-[#161616] dark:text-white">{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}</div>
                    </div>
                    <button
                        type="button"
                        @click="copyEmail('{{ $settings['email_contact'] ?? 'contact@bolys.dev' }}')"
                        class="rounded-xl border border-[#161616]/15 px-3 py-1.5 font-mono text-[11px] text-[#161616] transition hover:border-[#b98b6e] dark:border-white/10 dark:text-zinc-300"
                        x-text="copied ? @json(__('portfolio.copied')) : @json(__('portfolio.copy'))"
                    ></button>
                </div>

                <div class="flex gap-3">
                    @if(!empty($settings['github_url']))
                        <a href="{{ $settings['github_url'] }}" target="_blank" class="flex-1 rounded-2xl border border-[#161616]/10 bg-[#fffdf9] py-3 text-center font-mono text-xs font-medium text-[#161616] transition hover:border-[#b98b6e] dark:border-white/10 dark:bg-[#101012] dark:text-zinc-300">
                            GitHub ↗
                        </a>
                    @endif
                    @if(!empty($settings['linkedin_url']))
                        <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="flex-1 rounded-2xl border border-[#161616]/10 bg-[#fffdf9] py-3 text-center font-mono text-xs font-medium text-[#161616] transition hover:border-[#b98b6e] dark:border-white/10 dark:bg-[#101012] dark:text-zinc-300">
                            LinkedIn ↗
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="nova-card rounded-3xl p-8 lg:col-span-7">
            <form @submit.prevent="submit()" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.form_name') }}</label>
                        <input x-model="form.name" type="text" required class="w-full rounded-xl border border-[#161616]/15 bg-[#fffdf9] px-4 py-3 text-sm text-[#161616] focus:border-[#b98b6e] focus:outline-none dark:border-white/10 dark:bg-[#101012] dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.form_email') }}</label>
                        <input x-model="form.email" type="email" required class="w-full rounded-xl border border-[#161616]/15 bg-[#fffdf9] px-4 py-3 text-sm text-[#161616] focus:border-[#b98b6e] focus:outline-none dark:border-white/10 dark:bg-[#101012] dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.form_subject') }}</label>
                        <input x-model="form.subject" type="text" required placeholder="{{ __('portfolio.form_subject_ph') }}" class="w-full rounded-xl border border-[#161616]/15 bg-[#fffdf9] px-4 py-3 text-sm text-[#161616] placeholder-[#161616]/35 focus:border-[#b98b6e] focus:outline-none dark:border-white/10 dark:bg-[#101012] dark:text-white dark:placeholder-zinc-600">
                    </div>
                    <div>
                        <label class="mb-1.5 block font-mono text-xs text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.form_budget') }}</label>
                        <select x-model="form.budget" class="w-full rounded-xl border border-[#161616]/15 bg-[#fffdf9] px-4 py-3 text-sm text-[#161616] focus:border-[#b98b6e] focus:outline-none dark:border-white/10 dark:bg-[#101012] dark:text-white">
                            <option value="">{{ __('portfolio.form_budget_none') }}</option>
                            <option value="< 5k€">&lt; 5k€</option>
                            <option value="5k€ - 15k€">5k€ - 15k€</option>
                            <option value="15k€+">15k€+</option>
                            <option value="CDI / Long terme">{{ __('portfolio.form_budget_long') }}</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block font-mono text-xs text-[#161616]/70 dark:text-zinc-400">{{ __('portfolio.form_message') }}</label>
                    <textarea x-model="form.message" rows="4" required minlength="10" placeholder="{{ __('portfolio.form_message_ph') }}" class="w-full rounded-xl border border-[#161616]/15 bg-[#fffdf9] px-4 py-3 text-sm text-[#161616] placeholder-[#161616]/35 focus:border-[#b98b6e] focus:outline-none dark:border-white/10 dark:bg-[#101012] dark:text-white dark:placeholder-zinc-600"></textarea>
                </div>

                <div x-show="feedback" x-cloak :class="isError ? 'border-rose-500/40 bg-rose-500/10 text-rose-600 dark:text-rose-300' : 'border-[#b98b6e]/50 bg-[#b98b6e]/15 text-[#161616] dark:text-[#fffdf9]'" class="rounded-xl border px-4 py-3 text-xs" x-text="feedback"></div>

                <button
                    type="submit"
                    :disabled="loading"
                    class="inline-flex items-center gap-2 rounded-2xl bg-[#161616] px-7 py-3.5 text-sm font-semibold text-[#fffdf9] transition hover:bg-[#b98b6e] hover:text-[#161616] disabled:opacity-50 dark:bg-[#b98b6e] dark:text-[#161616] dark:hover:bg-[#cfa488]"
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
                whoami: @json($settings['developer_name'] ?? 'Bolys'),
                stack: 'Flutter · Laravel · PHP · JavaScript',
                metrics: 'Projects: {{ $projects->count() }}',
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
