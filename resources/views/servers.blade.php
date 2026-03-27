<x-app-layout>

    {{-- ALERTS --}}
    @if(session('error'))
        <div class="mb-8 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-400">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-8 p-4 rounded-2xl bg-cyan-500/10 border border-cyan-500/20 text-cyan-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="mb-16">
        <div class="flex flex-col md:flex-row justify-between gap-8">
            <div>
                <h1 class="text-4xl font-extrabold text-white">
                    Find Your <span class="ocean-text-gradient italic">Next Community</span>
                </h1>
                <p class="text-slate-400 mt-3">
                    Discover the most active servers.
                </p>
            </div>

            {{-- SEARCH --}}
            <form action="{{ route('servers.search') }}" method="GET" class="relative w-full md:w-[350px]">
                <input type="text" name="q"
                       class="input pr-24 h-12"
                       placeholder="Search...">

                <button class="absolute right-2 top-2 bottom-2 btn-primary px-4 text-sm">
                    Search
                </button>
            </form>
        </div>
    </div>

    {{-- GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        @forelse($servers as $server)

            @php
                $categoryColors = [
                    'gaming' => 'bg-purple-500/10 text-purple-300 border-purple-500/30 shadow-[0_0_10px_rgba(168,85,247,0.2)]',
                    'crypto' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30 shadow-[0_0_10px_rgba(16,185,129,0.2)]',
                    'community' => 'bg-blue-500/10 text-blue-300 border-blue-500/30 shadow-[0_0_10px_rgba(59,130,246,0.2)]',
                    'coding' => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30 shadow-[0_0_10px_rgba(34,211,238,0.2)]',
                ];

                $categoryKey = strtolower($server->category ?? '');

                if (!isset($categoryColors[$categoryKey])) {
                    $randomColors = [
                        'bg-pink-500/10 text-pink-300 border-pink-500/30 shadow-[0_0_10px_rgba(236,72,153,0.2)]',
                        'bg-yellow-500/10 text-yellow-300 border-yellow-500/30 shadow-[0_0_10px_rgba(234,179,8,0.2)]',
                        'bg-indigo-500/10 text-indigo-300 border-indigo-500/30 shadow-[0_0_10px_rgba(99,102,241,0.2)]',
                    ];

                    $categoryClass = $randomColors[array_rand($randomColors)];
                } else {
                    $categoryClass = $categoryColors[$categoryKey];
                }

                $remaining = null;

                if (!empty($server->last_bump)) {
                    $lastBump = \Carbon\Carbon::parse($server->last_bump);
                    $minutesPassed = $lastBump->diffInMinutes(now());

                    if ($minutesPassed < 60) {
                        $remaining = max(1, ceil(60 - $minutesPassed));
                    }
                }
            @endphp

            <div class="card flex flex-col {{ $server->is_vip ? 'vip-card' : '' }}">

                {{-- TOP --}}
                <div class="flex justify-between mb-4">

                    <div>
                        <h3 class="text-lg font-bold text-white hover:text-cyan-400 transition">
                            <a href="{{ route('servers.show', $server->id) }}">
                                {{ $server->name }}
                            </a>
                        </h3>

                        <span class="tag {{ $categoryClass }} backdrop-blur-sm">
                            {{ $server->category }}
                        </span>
                    </div>

                    <div class="text-orange-400 font-bold text-sm">
                        {{ $server->bumps }} 🔥
                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                    {{ \Illuminate\Support\Str::limit($server->description ?? 'No description', 120) }}
                </p>

                <div class="mt-auto flex gap-3 items-center">

                    {{-- MAIN BUTTON --}}
                    @if($server->type === 'discord' && $server->discord_link)
                        <a href="{{ $server->discord_link }}" target="_blank" class="btn-primary flex-1 text-center">
                            Join
                        </a>
                    @elseif($server->website_url)
                        <a href="{{ $server->website_url }}" target="_blank" class="btn-secondary flex-1 text-center">
                            Visit
                        </a>
                    @endif

                    {{-- OWNER ACTIONS --}}
                    @auth
                        @if(auth()->id() === $server->user_id)

                            {{-- BUMP --}}
                            @if($remaining)
                                <span class="px-3 py-2 rounded-xl bg-white/5 text-slate-400 text-xs font-bold">
                                    {{ $remaining }}m
                                </span>
                            @else
                                <form method="POST" action="{{ route('servers.bump', $server->id) }}">
                                    @csrf
                                    <button class="btn-bump px-3 py-2">
                                        ↑
                                    </button>
                                </form>
                            @endif

                            {{-- EDIT --}}
                            <a href="{{ route('servers.edit', $server->id) }}" class="btn-secondary px-3 py-2">
                                ✏️
                            </a>

                        @endif
                    @endauth

                </div>

            </div>

        @empty
            <div class="col-span-full text-center py-20">
                <h3 class="text-xl text-white mb-4">No servers found</h3>
                <a href="{{ route('servers.create') }}" class="btn-primary">
                    Add server
                </a>
            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-16 flex justify-center">
        {{ $servers->links() }}
    </div>

</x-app-layout>