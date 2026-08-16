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
        <div class="min-w-0 flex-1 max-w-[150px] sm:max-w-[200px] md:max-w-xs">
            <div class="relative">
                <input type="text" placeholder="Search articles…"
                    class="w-full rounded-lg border border-white/15 bg-white/10 py-2 pl-3.5 pr-9 text-sm text-white backdrop-blur-sm transition-colors placeholder:text-blue-100/60 focus:border-white/30 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/20">
                <button type="submit"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-blue-100/70 hover:text-white">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Desktop nav -->
        <ul class="hidden items-center gap-1 font-Montserrat font-medium md:flex">
            <x-NavbarLink href="/" :active="request()->is('/')">Home</x-NavbarLink>
            <x-NavbarLink href="/foryou" :active="request()->is('foryou')">For You</x-NavbarLink>
            <x-NavbarLink href="/category" :active="request()->is('category')">Category</x-NavbarLink>
            <x-NavbarLink href="/dashboard" :active="request()->is('dashboard')">Dashboard</x-NavbarLink>
        </ul>

        <!-- Actions -->
        <div class="flex shrink-0 items-center gap-2">
            <a href="/write"
                class="flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-2 font-Roboto text-sm font-extrabold text-blue-700 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-blue-50 hover:shadow-lg sm:px-3.5">
                <i class="fa-solid fa-pen text-xs"></i>
                <span class="hidden sm:inline">Write</span>
            </a>
            <a href="/login"
                class="flex items-center gap-1.5 rounded-lg border border-white/25 px-2.5 py-2 text-sm font-medium text-white transition-colors hover:border-white/40 hover:bg-white/10 sm:px-3.5">
                <i class="fa-solid fa-user text-xs sm:hidden"></i>
                <span class="hidden sm:inline">Log in</span>
            </a>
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
            <x-NavbarLink href="/dashboard" :active="request()->is('dashboard')">
                <span class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10">
                    <i class="fa-solid fa-suitcase text-xs"></i>
                </span>
                Dashboard
            </x-NavbarLink>
        </ul>
    </div>
</nav>
