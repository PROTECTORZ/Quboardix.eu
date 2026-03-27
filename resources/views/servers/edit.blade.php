<x-app-layout>

    <div class="max-w-2xl mx-auto px-6 py-10">

        {{-- 🔙 BACK --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition mb-6 text-sm font-medium">
            ← Back to Dashboard
        </a>

        <h1 class="text-3xl font-black text-white mb-8">
            Edit <span class="ocean-text-gradient">{{ $server->name }}</span>
        </h1>

        {{-- ERRORS --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-400 rounded-xl">
                <ul class="text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card relative overflow-hidden">

            <form method="POST"
                  action="{{ route('servers.update', $server->id) }}"
                  class="space-y-6">
                @csrf
                @method('PUT')

                {{-- TYPE + CATEGORY --}}
                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <label class="text-xs text-slate-400 uppercase">Type</label>
                        <select id="type" name="type" class="input-field w-full">
                            <option value="discord" {{ old('type', $server->type) === 'discord' ? 'selected' : '' }}>
                                Discord
                            </option>
                            <option value="website" {{ old('type', $server->type) === 'website' ? 'selected' : '' }}>
                                Website
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-xs text-slate-400 uppercase">Category</label>
                        <select name="category" class="input-field w-full">
                            <option value="gaming" {{ old('category', $server->category) == 'gaming' ? 'selected' : '' }}>Gaming</option>
                            <option value="crypto" {{ old('category', $server->category) == 'crypto' ? 'selected' : '' }}>Crypto</option>
                            <option value="community" {{ old('category', $server->category) == 'community' ? 'selected' : '' }}>Community</option>
                            <option value="coding" {{ old('category', $server->category) == 'coding' ? 'selected' : '' }}>Coding</option>
                        </select>
                    </div>

                </div>

                {{-- NAME --}}
                <div>
                    <label class="text-xs text-slate-400 uppercase">Name</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $server->name) }}"
                           class="input-field w-full"
                           required>
                </div>

                {{-- LINKS --}}
                <div class="space-y-4">

                    <div id="discordFields">
                        <label class="text-xs text-[#5865F2] uppercase">Discord Link</label>
                        <input type="text"
                               name="discord_link"
                               value="{{ old('discord_link', $server->discord_link) }}"
                               class="input-field w-full">
                    </div>

                    <div id="websiteFields">
                        <label class="text-xs text-cyan-400 uppercase">Website URL</label>
                        <input type="text"
                               name="website_url"
                               value="{{ old('website_url', $server->website_url) }}"
                               class="input-field w-full">
                    </div>

                </div>

                {{-- DESCRIPTION --}}
                <div>
                    <label class="text-xs text-slate-400 uppercase">Description</label>
                    <textarea name="description"
                              rows="5"
                              class="input-field w-full">{{ old('description', $server->description) }}</textarea>
                </div>

                {{-- BUTTONS --}}
                <div class="flex gap-4">
                    <button class="btn-primary px-8">
                        Save
                    </button>

                    <a href="{{ route('dashboard') }}" class="btn-secondary px-8 text-center">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const type = document.getElementById('type');
            const discord = document.getElementById('discordFields');
            const website = document.getElementById('websiteFields');

            function toggle() {
                if (type.value === 'discord') {
                    discord.style.display = 'block';
                    website.style.display = 'none';
                } else {
                    discord.style.display = 'none';
                    website.style.display = 'block';
                }
            }

            toggle();
            type.addEventListener('change', toggle);

        });
    </script>

</x-app-layout>