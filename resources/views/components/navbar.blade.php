<nav class="fixed top-0 z-50 w-full" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div
        class="flex h-17 md:h-18 items-center justify-between gap-3 bg-linear-to-r from-blue-800 via-blue-900 to-slate-900 px-4 shadow-[0_4px_24px_-4px_rgba(15,23,42,0.45)] md:px-6">

        <!-- Logo -->
        <a href="/" class="flex shrink-0 items-center gap-2 transition-opacity hover:opacity-90">
            <img src="{{ asset('img/draftly-logo-white.png') }}" alt="Draftly logo" class="h-8 w-8">
            <span class="font-Open-Sans text-lg font-bold tracking-tight text-white md:text-xl">
                Draftly<span class="font-extrabold">.ID</span>
            </span>
        </a>

        <!-- Search -->
        <div class="relative min-w-0 flex-1 max-w-[150px] sm:max-w-[200px] md:max-w-xs" x-data="{
            query: '',
            results: [],
            loading: false,
            open: false,
            highlighted: -1,
            async search() {
                if (this.query.trim().length < 2) {
                    this.results = [];
                    this.open = false;
                    return;
                }
                this.loading = true;
                try {
                    const response = await fetch('{{ route('search') }}?q=' + encodeURIComponent(this.query));
                    this.results = await response.json();
                    this.open = true;
                    this.highlighted = -1;
                } catch (error) {
                    console.error('Search error:', error);
                } finally {
                    this.loading = false;
                }
            },
            goTo(slug) {
                this.open = false;
                window.location.href = '/detail/' + slug;
            },
            highlightNext() {
                if (this.results.length) this.highlighted = (this.highlighted + 1) % this.results.length;
            },
            highlightPrev() {
                if (this.results.length) this.highlighted = (this.highlighted - 1 + this.results.length) % this.results.length;
            },
            selectHighlighted() {
                if (this.highlighted >= 0 && this.results[this.highlighted]) {
                    this.goTo(this.results[this.highlighted].slug);
                }
            }
        }"
            @click.outside="open = false">

            <div class="relative">
                <input type="text" placeholder="Search articles…" x-model="query" autocomplete="off"
                    @input.debounce.400ms="search()" @keydown.down.prevent="highlightNext()"
                    @keydown.up.prevent="highlightPrev()" @keydown.enter.prevent="selectHighlighted()"
                    @keydown.escape="open = false" @focus="if (results.length) open = true"
                    class="w-full rounded-lg border border-white/15 bg-white/10 py-2 pl-3.5 pr-9 text-sm text-white backdrop-blur-sm transition-colors placeholder:text-blue-100/60 focus:border-white/30 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/20">
                <button type="button" @click="search()"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-blue-100/70 hover:text-white">
                    <i class="fa-solid"
                        :class="loading ? 'fa-spinner fa-spin text-sm' : 'fa-magnifying-glass text-sm'"></i>
                </button>
            </div>

            <!-- Dropdown hasil, dibatasi (hanya top 6 dari server, tanpa halaman "lihat semua") -->
            <div x-show="open && query.trim().length >= 2" x-transition.origin.top
                class="absolute left-0 z-50 mt-2 w-[min(88vw,22rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"
                style="display: none;">

                <template x-if="!loading && results.length === 0">
                    <p class="px-4 py-6 text-center text-sm text-slate-400">
                        Tidak ada hasil untuk "<span x-text="query"></span>"
                    </p>
                </template>

                <ul class="max-h-80 overflow-y-auto py-1.5">
                    <template x-for="(result, index) in results" :key="result.slug">
                        <li @click="goTo(result.slug)" @mouseenter="highlighted = index"
                            :class="highlighted === index ? 'bg-blue-50' : ''"
                            class="flex cursor-pointer items-center gap-3 px-3 py-2.5 transition-colors">
                            <img :src="result.img" class="h-10 w-10 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800" x-text="result.title"></p>
                                <p class="text-[11px] font-bold uppercase tracking-wide text-blue-700"
                                    x-text="result.category"></p>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <!-- Desktop nav -->
        <ul class="hidden items-center gap-1 font-Montserrat font-medium md:flex">
            <x-NavbarLink href="/" :active="request()->is('/')">Home</x-NavbarLink>
            <x-NavbarLink href="/foryou" :active="request()->is('foryou')">For You</x-NavbarLink>
            <x-NavbarLink href="/category" :active="request()->is('category')">Category</x-NavbarLink>
            <x-NavbarLink href="{{ route('dashboard.index') }}" :active="request()->routeIs('dashboard.*')">Dashboard</x-NavbarLink>
        </ul>

        <!-- Actions -->
        <div class="flex shrink-0 items-center gap-2">
            <a href="/write"
                class="flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-2 font-Roboto text-sm font-extrabold text-blue-700 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-50 hover:shadow-lg sm:px-3.5">
                <i class="fa-solid fa-pen text-xs"></i>
                <span class="hidden sm:inline">Write</span>
            </a>
            @guest
                <a href="/login"
                    class="flex items-center gap-1.5 rounded-lg border border-white/25 px-2.5 py-2 text-sm font-medium text-white transition-colors hover:border-white/40 hover:bg-white/10 sm:px-3.5">
                    <i class="fa-solid fa-user text-xs sm:hidden"></i>
                    <span class="hidden sm:inline">Log in</span>
                </a>
            @endguest

            {{-- Auth: tampilkan profile + username --}}
            @auth
                <div x-data="{ open: false }" @click.outside="open = false" class="relative flex shrink-0 items-center">
                    <button type="button" @click="open = !open"
                        class="flex h-full items-center gap-2 rounded-lg border border-white/45 px-2.5 py-2 text-sm font-medium text-white transition-colors hover:border-white/40 hover:bg-white/10 sm:px-3.5">
                        @if (auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->username }}"
                                class="h-6 w-6 shrink-0 rounded-full object-cover border border-white">
                        @else
                            <span
                                class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-blue-50 font-roboto text-[10px] font-bold text-blue-700">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                        @endif
                        <span
                            class="font-Roboto text-sm">{{ auth()->user()->username }}</span>
                        <i class="fa-solid fa-chevron-down hidden text-[10px] transition-transform sm:inline"
                            :class="open && 'rotate-180'"></i>
                    </button>

                    <div x-show="open" x-transition.origin.top.right
                        class="absolute right-0 top-full z-50 mt-2 w-48 overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg"
                        style="display: none;">
                        <p class="truncate px-3 py-2 text-xs text-slate-400">Masuk sebagai</p>
                        <p class="mb-1 truncate px-3 text-sm font-semibold text-slate-800">{{ auth()->user()->username }}
                        </p>
                        <hr class="my-1 border-slate-100">
                        <a href="{{ route('dashboard.profile') }}"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
                            <i class="fa-regular fa-user w-4 text-xs text-slate-400"></i> Profil Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-right-from-bracket w-4 text-xs"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
            <button type="button" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-white transition-all duration-150 hover:bg-white/10 active:scale-90 md:hidden">
                <i class="fa-solid" :class="open ? 'fa-xmark' : 'fa-bars'"></i>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="open" x-cloak x-transition.opacity @click.outside="open = false"
        class="border-t border-white/10 bg-linear-to-b from-blue-900 to-slate-900 px-4 py-3 md:hidden">
        <ul class="flex flex-col gap-1.5 font-Montserrat font-medium">
            <x-NavbarLink href="/" :active="request()->is('/')">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10">
                    <i class="fa-solid fa-house text-xs"></i>
                </span>
                Home
            </x-NavbarLink>
            <x-NavbarLink href="/foryou" :active="request()->is('foryou')">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10">
                    <i class="fa-solid fa-newspaper text-xs"></i>
                </span>
                For You
            </x-NavbarLink>
            <x-NavbarLink href="/category" :active="request()->is('category')">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10">
                    <i class="fa-solid fa-table-list text-xs"></i>
                </span>
                Category
            </x-NavbarLink>
            <x-NavbarLink href="{{ route('dashboard.index') }}" :active="request()->routeIs('dashboard.*')">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10">
                    <i class="fa-solid fa-suitcase text-xs"></i>
                </span>
                Dashboard
            </x-NavbarLink>
        </ul>
    </div>
</nav>
