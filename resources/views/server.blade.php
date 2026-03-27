<x-app-layout>

<div class="max-w-4xl mx-auto py-8">

    {{-- 🔙 BACK NAVIGATION --}}
    <a href="/servers" class="group inline-flex items-center gap-2 text-slate-500 hover:text-cyan-400 mb-8 transition-colors font-medium text-sm">
        <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Explore
    </a>

    @php
        $categoryColors = [
            'gaming' => 'text-purple-400',
            'crypto' => 'text-emerald-400',
            'community' => 'text-blue-400',
            'coding' => 'text-cyan-400',
        ];

        $categoryColor = $categoryColors[strtolower($server->category ?? '')] ?? 'text-slate-400';
    @endphp

    {{-- 💎 CARD --}}
    <div class="card !p-0 overflow-hidden relative">

        {{-- SUBTLE TOP GLOW --}}
        <div class="absolute top-0 inset-x-0 h-32 bg-gradient-to-b from-white/[0.04] to-transparent pointer-events-none"></div>

        <div class="p-8 md:p-12 relative z-10">
            
            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-8 mb-10">
                
                <div class="space-y-4">

                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight">
                            {{ $server->name }}
                        </h1>

                        @if($server->is_vip)
                            <span class="badge-vip !text-[11px] !px-3 !py-1">
                                VIP
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 text-xs font-semibold uppercase tracking-widest">

                        <span class="flex items-center gap-1.5 {{ $categoryColor }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            {{ $server->category }}
                        </span>

                        <span class="w-1 h-1 rounded-full bg-white/20"></span>

                        <span class="text-slate-400">
                            @if($server->type === 'discord') Discord @else Website @endif
                        </span>

                    </div>

                </div>

                {{-- ACTION BUTTON --}}
                <div class="shrink-0">
                    @if($server->type === 'discord')
                        <a href="{{ $server->discord_link }}" target="_blank"
                           class="btn-primary flex items-center gap-3 !px-6 !py-3 text-base">
                            Join
                        </a>
                    @else
                        <a href="{{ $server->website_url }}" target="_blank"
                           class="btn-primary flex items-center gap-3 !px-6 !py-3 text-base">
                            Visit
                        </a>
                    @endif
                </div>

            </div>

            {{-- DESCRIPTION --}}
            <div class="mb-10">
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider text-slate-400">
                    About
                </h3>

                <div class="bg-white/[0.03] border border-white/5 rounded-2xl p-6">
                    <p class="text-slate-300 leading-relaxed text-sm md:text-base whitespace-pre-line">
                        {{ $server->description ?? 'No description provided.' }}
                    </p>
                </div>
            </div>

            {{-- STATS --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                {{-- BUMPS --}}
                <div class="bg-white/[0.03] border border-white/5 p-5 rounded-xl">
                    <p class="text-[10px] uppercase text-slate-500 mb-1">Bumps</p>
                    <p class="text-lg font-bold text-white">{{ $server->bumps }}</p>
                </div>

                {{-- CATEGORY --}}
                <div class="bg-white/[0.03] border border-white/5 p-5 rounded-xl">
                    <p class="text-[10px] uppercase text-slate-500 mb-1">Category</p>
                    <p class="text-lg font-bold {{ $categoryColor }}">
                        {{ ucfirst($server->category) }}
                    </p>
                </div>

                {{-- STATUS --}}
                <div class="bg-white/[0.03] border border-white/5 p-5 rounded-xl">
                    <p class="text-[10px] uppercase text-slate-500 mb-1">Status</p>
                    <p class="text-lg font-bold text-white">
                        {{ $server->is_vip ? 'VIP' : 'Normal' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="bg-white/[0.02] px-8 py-4 border-t border-white/5 flex justify-between text-xs text-slate-500">
            <span>#{{ $server->id }}</span>
            <span>{{ $server->created_at->diffForHumans() }}</span>
        </div>

    </div>

</div>

</x-app-layout>