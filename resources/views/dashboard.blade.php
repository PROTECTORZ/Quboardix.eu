<x-app-layout>

    <div class="max-w-6xl mx-auto py-10">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <h1 class="text-3xl md:text-4xl font-black text-white">
                    Welcome back, 
                    <span class="ocean-text-gradient">
                        {{ auth()->user()->name ?? 'User' }}
                    </span> 👋
                </h1>
                <p class="text-slate-400 mt-2">Manage your servers.</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('servers.create') }}" class="btn-primary">+ Add Server</a>
                <a href="{{ route('servers.index') }}" class="btn-secondary">Browse</a>
            </div>
        </div>

        {{-- TITLE --}}
        <div class="flex items-center gap-3 mb-8">
            <div class="h-8 w-1 bg-cyan-500 rounded-full"></div>
            <h3 class="text-xl font-bold text-white">My Servers</h3>
            <span class="bg-white/5 border border-white/10 text-slate-400 text-xs px-2 py-1 rounded">
                {{ $servers->count() }}
            </span>
        </div>

        @if($servers->isEmpty())

            {{-- EMPTY --}}
            <div class="card text-center py-16">
                <h4 class="text-xl text-white mb-4">No servers yet</h4>
                <a href="{{ route('servers.create') }}" class="btn-primary">Create one</a>
            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                @foreach($servers as $server)

                    @php
                        $colors = [
                            'gaming' => 'bg-purple-500/10 text-purple-300 border-purple-500/30',
                            'crypto' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30',
                            'community' => 'bg-blue-500/10 text-blue-300 border-blue-500/30',
                            'coding' => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30',
                        ];

                        $categoryClass = $colors[strtolower($server->category ?? '')] 
                            ?? 'bg-slate-500/10 text-slate-300 border-slate-500/30';

                        $remaining = null;

                        if (!empty($server->last_bump)) {
                            $minutesPassed = now()->diffInMinutes($server->last_bump);

                            if ($minutesPassed < 60) {
                                $remaining = max(1, ceil(60 - $minutesPassed));
                            }
                        }
                    @endphp

                    <div class="card relative flex flex-col {{ $server->is_vip ? 'vip-card' : '' }}">

                        {{-- VIP BADGE --}}
                        @if($server->is_vip)
                            <div class="absolute top-3 right-3 badge-vip">
                                VIP
                            </div>
                        @endif

                        {{-- NAME --}}
                        <div class="mb-4">
                            <h4 class="text-lg font-bold text-white hover:text-cyan-400 transition">
                                {{ $server->name }}
                            </h4>

                            <span class="tag {{ $categoryClass }} backdrop-blur-sm">
                                {{ $server->category }}
                            </span>
                        </div>

                        {{-- STATS --}}
                        <div class="flex items-center justify-between mb-6 text-sm">
                            <span class="text-orange-400 font-bold">
                                {{ $server->bumps }} bumps
                            </span>

                            <a href="{{ route('servers.show', $server->id) }}" 
                               class="text-slate-400 hover:text-cyan-400 transition">
                                View →
                            </a>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="mt-auto flex justify-between items-center gap-3">

                            <div class="flex gap-2">

                                {{-- BUMP --}}
                                @if($remaining)
                                    <button disabled
                                        class="px-4 py-2 rounded-xl bg-white/5 text-slate-500 text-xs font-bold cursor-not-allowed">
                                        {{ $remaining }}m
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('servers.bump', $server->id) }}">
                                        @csrf
                                        <button class="btn-bump px-4 py-2">
                                            Bump
                                        </button>
                                    </form>
                                @endif

                                {{-- EDIT --}}
                                <a href="{{ route('servers.edit', $server->id) }}" 
                                   class="btn-secondary px-3 py-2">
                                    ✏️
                                </a>

                                {{-- DELETE --}}
                                <form method="POST" action="{{ route('servers.destroy', $server->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-secondary px-3 py-2 hover:text-red-400">
                                        🗑
                                    </button>
                                </form>

                            </div>

                            {{-- VIP (FIXED ROUTE) --}}
                            @if(auth()->user()->is_admin)
                                <form method="POST" action="{{ route('servers.vip', $server->id) }}">
                                    @csrf
                                    <button class="text-xs font-bold px-3 py-2 rounded-lg border transition
                                        {{ $server->is_vip
                                            ? 'text-cyan-400 border-cyan-400/30 bg-cyan-500/10'
                                            : 'text-amber-400 border-amber-500/20 bg-amber-500/10'
                                        }}">
                                        {{ $server->is_vip ? 'VIP ON' : 'MAKE VIP' }}
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</x-app-layout>