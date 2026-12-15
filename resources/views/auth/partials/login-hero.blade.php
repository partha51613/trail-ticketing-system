<!-- Left Column: TRAIL Vector Hero Scene -->
<div
    class="relative hidden flex-col justify-between overflow-hidden border-r border-slate-850 bg-[#070b14] p-12 lg:flex lg:w-[54%] xl:p-16">
    <!-- Ambient Glow Spotlights -->
    <div
        class="pointer-events-none absolute -left-40 -top-40 h-[30rem] w-[30rem] rounded-full bg-orange-500/15 blur-[120px]">
    </div>
    <div
        class="pointer-events-none absolute -right-32 top-1/2 h-[28rem] w-[28rem] rounded-full bg-indigo-600/15 blur-[140px]">
    </div>
    <div
        class="pointer-events-none absolute -bottom-40 left-1/3 h-[26rem] w-[26rem] rounded-full bg-emerald-500/10 blur-[130px]">
    </div>

    <!-- Top Logo -->
    <div class="relative z-10 flex items-center gap-3.5">
        <div
            class="h-11 w-11 rounded-2xl bg-gradient-to-tr from-orange-600 via-orange-500 to-amber-400 p-[1px] shadow-lg shadow-orange-500/25">
            <div class="flex h-full w-full items-center justify-center rounded-[15px] bg-slate-950/90 backdrop-blur-sm">
                <x-heroicon-o-paper-airplane class="h-6 w-6 -rotate-45 text-orange-400" />
            </div>
        </div>
        <div>
            <div class="flex items-center gap-2 text-xl font-extrabold tracking-wider text-white">
                <span>TRAIL</span>
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-orange-500"></span>
            </div>
            <div class="font-mono text-[11px] uppercase tracking-widest text-slate-400">
                {{ __('Issue & Project Engine') }}
            </div>
        </div>
    </div>

    <!-- Vector Illustration: "The Living Trail" -->
    <div class="relative z-10 my-auto py-4">
        <div class="relative mx-auto w-full max-w-lg">
            <svg class="h-72 w-full" viewBox="0 0 480 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Subtle Window Frame -->
                <rect x="16" y="16" width="448" height="228" rx="20" fill="#0b1120" stroke="#1e293b" stroke-width="1" />
                <line x1="16" y1="60" x2="464" y2="60" stroke="#1e293b" stroke-width="1" />
                <!-- Window Dots -->
                <circle cx="38" cy="38" r="4" fill="#334155" />
                <circle cx="54" cy="38" r="4" fill="#334155" />
                <circle cx="70" cy="38" r="4" fill="#334155" />

                <!-- Connecting Pipeline Lines -->
                <line x1="145" y1="150" x2="175" y2="150" stroke="#f97316" stroke-width="2" stroke-dasharray="4 3" />
                <line x1="305" y1="150" x2="335" y2="150" stroke="#10b981" stroke-width="2" stroke-dasharray="4 3" />

                <!-- Column 1: Triaged -->
                <rect x="36" y="84" width="110" height="134" rx="12" fill="#0f172a" stroke="#334155" stroke-width="1.2" />
                <circle cx="52" cy="102" r="4" fill="#94a3b8" />
                <rect x="64" y="98" width="52" height="8" rx="4" fill="#334155" />
                <rect x="48" y="122" width="86" height="36" rx="8" fill="#1e293b" />
                <rect x="56" y="132" width="44" height="6" rx="3" fill="#64748b" />
                <rect x="56" y="144" width="66" height="5" rx="2.5" fill="#475569" />
                <rect x="48" y="166" width="86" height="36" rx="8" fill="#1e293b" opacity="0.6" />
                <rect x="56" y="176" width="38" height="6" rx="3" fill="#64748b" />
                <rect x="56" y="188" width="58" height="5" rx="2.5" fill="#475569" />

                <!-- Column 2: Active Sprint (Highlighted) -->
                <rect x="175" y="78" width="130" height="146" rx="14" fill="#111827" stroke="#f97316" stroke-width="1.5" stroke-opacity="0.7" />
                <circle cx="193" cy="98" r="4.5" fill="#f97316" />
                <rect x="206" y="94" width="64" height="8" rx="4" fill="#f97316" fill-opacity="0.35" />
                <rect x="189" y="118" width="102" height="44" rx="9" fill="#1e293b" stroke="#f97316" stroke-opacity="0.35" stroke-width="1" />
                <rect x="199" y="129" width="54" height="6" rx="3" fill="#fb923c" />
                <rect x="199" y="141" width="80" height="5" rx="2.5" fill="#94a3b8" />
                <rect x="199" y="151" width="32" height="4" rx="2" fill="#475569" />
                <rect x="189" y="170" width="102" height="40" rx="9" fill="#1e293b" opacity="0.75" />
                <rect x="199" y="181" width="46" height="6" rx="3" fill="#fbbf24" />
                <rect x="199" y="193" width="72" height="5" rx="2.5" fill="#64748b" />

                <!-- Column 3: Resolved -->
                <rect x="335" y="84" width="110" height="134" rx="12" fill="#0f172a" stroke="#10b981" stroke-opacity="0.5" stroke-width="1.2" />
                <circle cx="351" cy="102" r="4" fill="#10b981" />
                <rect x="363" y="98" width="56" height="8" rx="4" fill="#10b981" fill-opacity="0.3" />
                <rect x="347" y="122" width="86" height="36" rx="8" fill="#1e293b" />
                <path d="M 357 140 L 361 144 L 368 136" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="376" y="137" width="46" height="6" rx="3" fill="#94a3b8" />
                <rect x="347" y="166" width="86" height="36" rx="8" fill="#1e293b" opacity="0.6" />
                <path d="M 357 184 L 361 188 L 368 180" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <rect x="376" y="181" width="40" height="6" rx="3" fill="#64748b" />
            </svg>
        </div>

        <!-- Headline Copy -->
        <div class="mt-6">
            <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-white xl:text-4xl">
                Navigate issues from report to resolution with
                <span
                    class="bg-gradient-to-r from-orange-400 via-amber-300 to-emerald-300 bg-clip-text text-transparent">total
                    velocity.</span>
            </h1>
            <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-400">Precision ticket dispatching, state-machine
                transitions, and team workload orchestration built for engineering speed.</p>
        </div>
    </div>
</div>
