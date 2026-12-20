<section id="hero" class="grid items-center gap-10 text-[#192e2b] lg:grid-cols-2 dark:text-[#f8f7f2]" x-data="{ api: false }">
    <div>
        <p class="font-mono text-xs uppercase tracking-widest text-[#b73813] dark:text-orange-300">{{ $fr ? ($settings['role_title'] ?? 'Développeur Flutter & Laravel') : 'Flutter & Laravel developer' }}</p>
        <h1 class="my-7 text-[clamp(2.65rem,11vw,6rem)] leading-[1.01] font-extrabold tracking-[-.07em] lg:text-[clamp(3.5rem,6vw,6rem)]">
            {{ $fr ? 'Une appli,' : 'One app,' }}<br>{{ $fr ? 'du premier' : 'from first' }}<br>
            <em class="font-serif font-normal tracking-[-.055em] text-[#b73813] dark:text-orange-300">{{ $fr ? 'geste à l’API.' : 'tap to API.' }}</em>
        </h1>
        <p class="max-w-lg text-lg leading-relaxed">{{ $fr ? 'Je suis' : 'I’m' }} {{ $settings['developer_name'] ?? 'Bolys' }}.
            {{ $fr ? ($settings['bio_short'] ?? 'Je crée des applications mobiles Flutter et des plateformes web Laravel.') : 'I build mobile apps with Flutter and web platforms with Laravel to solve problems I see around me.' }}
        </p>
        <div class="mt-8 flex flex-wrap items-center gap-6 font-semibold">
            <a class="rounded-full bg-[#192e2b] px-6 py-4 text-white hover:bg-[#b73813] dark:bg-orange-200 dark:text-black" href="#realizacje">{{ __('portfolio.explore_work') }} ↓</a>
            <a class="hover:underline" href="#contact">{{ __('portfolio.start_project') }} ↗</a>
        </div>
    </div>
    <figure class="relative isolate grid min-h-[490px] place-items-center overflow-hidden rounded-t-[50%] rounded-b-xl bg-radial-[at_60%_36%] from-[#ffe6bc] to-[#f99759] text-[#192e2b] sm:min-h-[560px]">
        <svg class="absolute inset-0 -z-10 size-full" viewBox="0 0 500 525" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g transform="rotate(-32 250 265)" fill="none" stroke="#29261f" opacity=".24">
                @for($i = 0; $i < 32; $i++)
                    <ellipse cx="250" cy="280" rx="{{ 80 + $i * 12 }}" ry="{{ 100 + $i * 7 }}"/>
                @endfor
            </g>
        </svg>
        <div class="w-[228px] overflow-hidden rounded-[36px] border-[7px] border-[#17191a] bg-[#fffdf6] shadow-2xl">

            <svg class="w-full bg-[#dce6cb]" viewBox="0 0 214 233" aria-hidden="true">
                <path fill="#a6c6a0" d="M0 0H95L60 98 0 123ZM214 72L148 93 117 177 214 207Z"/>
                <path stroke="#8ec8d3" stroke-width="21" fill="none" d="M-10 188Q80 157 62 109T142 -9"/>
                <path stroke="white" stroke-width="5" fill="none" d="M-5 40L225 163M0 113L220 37M22 0L190 240M99 235L200 0M0 207L214 124M0 68L214 198"/>
                <path stroke="#f45324" stroke-width="6" stroke-linejoin="round" fill="none" d="M53 173L29 105 135 68 170 95 147 151 53 173"/>
                <circle cx="53" cy="173" r="8" fill="#183a31" stroke="white" stroke-width="3"/>

                <rect x="74" y="6" width="66" height="17" rx="9" fill="#17191a"/>
            </svg>
            <div class="p-4" aria-live="polite">
                <div x-show="!api">
                    <small class="font-mono">TRACE / 01</small>
                    <b class="block text-2xl">{{ $fr ? 'La boucle' : 'The loop' }}</b>
                    <div class="mt-3 flex justify-between"><span>5,2 km</span><span>32 min</span></div>
                </div>
                <div x-show="api" x-cloak>
                    <small class="font-mono">{{ $fr ? 'API SIMULÉE' : 'MOCK API' }}</small>
                    <b class="block text-2xl">POST /runs</b>
                    <div class="mt-3">201 · {{ $fr ? 'Sortie créée' : 'Run saved' }}</div>
                </div>
                <button type="button" @click="api = !api" class="mt-4 w-full cursor-pointer rounded-full bg-[#183a31] py-3 text-sm text-white hover:bg-[#b73813]">
                    <span x-show="!api">{{ $fr ? 'Enregistrer la sortie' : 'Save run' }}</span>
                    <span x-cloak x-show="api">{{ $fr ? 'Retour à la carte' : 'Back to map' }}</span>
                </button>
            </div>
        </div>
        <figcaption class="absolute bottom-2 left-4 font-mono text-xs uppercase">Trace / {{ $fr ? 'Démo fictive' : 'Concept demo' }}</figcaption>
    </figure>
</section>
