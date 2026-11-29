<!-- Left Column: TRAIL Vector Hero Scene -->
<div class="relative hidden lg:flex lg:w-[54%] flex-col justify-between p-12 xl:p-16 overflow-hidden bg-[#070b14] border-r border-slate-850">
    <!-- Ambient Glow Spotlights -->
    <div class="absolute -top-40 -left-40 w-[30rem] h-[30rem] bg-orange-500/15 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute top-1/2 -right-32 w-[28rem] h-[28rem] bg-indigo-600/15 rounded-full blur-[140px] pointer-events-none"></div>
    <div class="absolute -bottom-40 left-1/3 w-[26rem] h-[26rem] bg-emerald-500/10 rounded-full blur-[130px] pointer-events-none"></div>

    <!-- Top Logo -->
    <div class="relative z-10 flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-orange-600 via-orange-500 to-amber-400 p-[1px] shadow-lg shadow-orange-500/25">
            <div class="w-full h-full bg-slate-950/90 rounded-[15px] flex items-center justify-center backdrop-blur-sm">
                <x-heroicon-o-paper-airplane class="w-6 h-6 text-orange-400 -rotate-45" />
            </div>
        </div>
        <div>
            <div class="text-xl font-extrabold tracking-wider text-white flex items-center gap-2">
                <span>TRAIL</span>
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-orange-500"></span>
            </div>
            <div class="text-[11px] font-mono uppercase tracking-widest text-slate-400">
                {{ __('Issue & Project Engine') }}
            </div>
        </div>
    </div>

    <!-- Vector Illustration: "The Living Trail" -->
    <div class="relative z-10 my-auto py-8">
        <div class="relative w-full max-w-lg mx-auto">
            <svg class="w-full h-80 overflow-visible" viewBox="0 0 500 320" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 260 C 120 290, 280 230, 490 270" stroke="#334155" stroke-width="1" stroke-dasharray="4 6" opacity="0.3" />
                <path d="M10 200 C 150 160, 310 240, 490 180" stroke="#334155" stroke-width="1" stroke-dasharray="4 6" opacity="0.3" />
                <path d="M10 120 C 130 150, 320 80, 490 110" stroke="#334155" stroke-width="1" stroke-dasharray="4 6" opacity="0.25" />

                <path d="M 50 250 C 150 250, 130 150, 240 150 C 350 150, 330 60, 440 60" stroke="#f97316" stroke-width="8" stroke-linecap="round" opacity="0.2" filter="blur(8px)" />
                <path d="M 50 250 C 150 250, 130 150, 240 150 C 350 150, 330 60, 440 60" stroke="url(#trailGradient)" stroke-width="3" stroke-linecap="round" />

                <defs>
                    <linearGradient id="trailGradient" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#ea580c" />
                        <stop offset="45%" stop-color="#f97316" />
                        <stop offset="75%" stop-color="#fbbf24" />
                        <stop offset="100%" stop-color="#10b981" />
                    </linearGradient>
                </defs>

                <g transform="translate(50, 250)">
                    <circle r="12" fill="#0f172a" stroke="#64748b" stroke-width="2" />
                    <circle r="4" fill="#94a3b8" />
                </g>

                <g transform="translate(190, 185)">
                    <circle r="16" fill="#f97316" fill-opacity="0.15" />
                    <circle r="12" fill="#0f172a" stroke="#f97316" stroke-width="2.5" />
                    <circle r="4" fill="#f97316" />
                </g>

                <g transform="translate(300, 110)">
                    <circle r="12" fill="#0f172a" stroke="#fbbf24" stroke-width="2" />
                    <circle r="4" fill="#fbbf24" />
                </g>

                <g transform="translate(440, 60)">
                    <circle r="20" fill="#10b981" fill-opacity="0.15" class="animate-pulse" />
                    <circle r="14" fill="#0f172a" stroke="#10b981" stroke-width="2.5" />
                    <path d="M -4 0 L -1 3 L 4 -3" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </g>
            </svg>

            <!-- Floating Status Cards -->
            <div class="absolute left-2 bottom-4 p-2.5 rounded-xl bg-slate-900/80 border border-slate-700/60 backdrop-blur-md shadow-xl flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                <div class="text-[11px] font-mono text-slate-300">TR-102 &bull; Triaged</div>
            </div>

            <div class="absolute left-36 top-28 p-2.5 rounded-xl bg-slate-900/90 border border-orange-500/40 backdrop-blur-md shadow-xl shadow-orange-500/10 flex items-center gap-2.5">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                </span>
                <div>
                    <div class="text-[11px] font-semibold text-white">Active Sprint Flow</div>
                    <div class="text-[10px] text-orange-300/80 font-mono">3 Assignees Working</div>
                </div>
            </div>

            <div class="absolute right-4 top-2 p-2.5 rounded-xl bg-slate-900/85 border border-emerald-500/40 backdrop-blur-md shadow-xl shadow-emerald-500/10 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <div class="text-[11px] font-semibold text-emerald-300 font-mono">Resolved &amp; Verified</div>
            </div>
        </div>

        <!-- Headline Copy -->
        <div class="mt-8">
            <h1 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight">
                Navigate issues from report to resolution with
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 via-amber-300 to-emerald-300">total velocity.</span>
            </h1>
            <p class="mt-3 text-sm text-slate-400 max-w-md leading-relaxed">
                Precision ticket dispatching, state-machine transitions, and team workload orchestration built for engineering speed.
            </p>
        </div>
    </div>

    <div class="relative z-10 flex items-center justify-between text-xs text-slate-500 border-t border-slate-800/80 pt-6">
        <div class="font-mono text-[11px] text-slate-500">TRAIL v1.1</div>
    </div>
</div>
