<x-app-layout>

<div class="max-w-2xl mx-auto py-12">

    {{-- HEADER --}}
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-white tracking-tight">
            Create <span class="ocean-text-gradient italic">New Listing</span>
        </h1>
        <p class="text-slate-500 mt-3 text-xs font-semibold uppercase tracking-[0.25em]">
            Share your community
        </p>
    </div>

    {{-- FORM CARD --}}
    <div class="card !p-8 lg:!p-10">

        <form method="POST" action="/add-server" class="space-y-7">
            @csrf

            {{-- TYPE --}}
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Platform
                </label>

                <select id="type" name="type" class="input !bg-[#0f172a]">
                    <option value="discord" {{ old('type') === 'discord' ? 'selected' : '' }}>
                        Discord Server
                    </option>
                    <option value="website" {{ old('type') === 'website' ? 'selected' : '' }}>
                        Website
                    </option>
                </select>
            </div>

            {{-- NAME --}}
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Name
                </label>

                <input type="text" name="name"
                       value="{{ old('name') }}"
                       required
                       class="input"
                       placeholder="My Community">

                @error('name')
                    <p class="text-red-400 text-xs">{{ $message }}</p>
                @enderror
            </div>

            {{-- DISCORD --}}
            <div id="discordFields" class="space-y-2">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Discord Link
                </label>

                <input type="text" name="discord_link"
                       value="{{ old('discord_link') }}"
                       class="input"
                       placeholder="discord.gg/...">

                @error('discord_link')
                    <p class="text-red-400 text-xs">{{ $message }}</p>
                @enderror
            </div>

            {{-- WEBSITE --}}
            <div id="websiteFields" class="space-y-2 hidden">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Website URL
                </label>

                <input type="text" name="website_url"
                       value="{{ old('website_url') }}"
                       class="input"
                       placeholder="https://...">

                @error('website_url')
                    <p class="text-red-400 text-xs">{{ $message }}</p>
                @enderror
            </div>

            {{-- CATEGORY --}}
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Category
                </label>

                <select name="category" class="input !bg-[#0f172a]">
                    <option value="gaming" {{ old('category') === 'gaming' ? 'selected' : '' }}>🎮 Gaming</option>
                    <option value="crypto" {{ old('category') === 'crypto' ? 'selected' : '' }}>💰 Crypto</option>
                    <option value="community" {{ old('category') === 'community' ? 'selected' : '' }}>🌍 Community</option>
                    <option value="coding" {{ old('category') === 'coding' ? 'selected' : '' }}>💻 Coding</option>
                </select>
            </div>

            {{-- DESCRIPTION --}}
            <div class="space-y-2">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="textarea"
                          placeholder="Describe your server...">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-400 text-xs">{{ $message }}</p>
                @enderror
            </div>

            {{-- SUBMIT --}}
            <div class="pt-2">
                <button class="btn-primary w-full h-12 text-sm">
                    Create Server
                </button>
            </div>

        </form>

    </div>

    {{-- BACK --}}
    <div class="mt-6 text-center">
        <a href="/servers" class="text-slate-500 hover:text-cyan-400 text-xs transition">
            ← Back
        </a>
    </div>

</div>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('type');
    const discordFields = document.getElementById('discordFields');
    const websiteFields = document.getElementById('websiteFields');

    function toggleFields() {
        if (typeSelect.value === 'discord') {
            discordFields.classList.remove('hidden');
            websiteFields.classList.add('hidden');
        } else {
            discordFields.classList.add('hidden');
            websiteFields.classList.remove('hidden');
        }
    }

    typeSelect.addEventListener('change', toggleFields);
    toggleFields();

});
</script>

</x-app-layout>