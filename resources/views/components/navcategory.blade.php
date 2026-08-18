<div x-data="{ mobileOpen: false }">

    <!-- Mobile trigger bar (sidebar becomes a slide-in drawer on small screens) -->
    <div class="fixed inset-x-0 top-17 z-40 flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-2.5 md:hidden">
        <button @click="mobileOpen = true"
            class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 font-Roboto text-sm font-semibold text-slate-700 active:scale-95 transition">
            <i class="fa-solid fa-bars text-xs"></i> Categories
        </button>
        <span class="font-Open-Sans text-sm font-semibold text-slate-900">
            @php
                $activeCategory = request()->segment(2);
            @endphp
            {{ $activeCategory ? ucfirst($activeCategory) : 'All' }}
        </span>
    </div>

    <!-- Mobile backdrop -->
    <div x-show="mobileOpen" x-transition.opacity x-cloak @click="mobileOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/50 md:hidden"></div>

    <!-- Sidebar -->
    <aside :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed left-0 top-17 bottom-0 z-50 flex w-64 flex-col bg-blue-950 pt-6 transition-transform duration-300 ease-out md:top-18 md:z-30 md:translate-x-0">

        <div class="flex items-center justify-between px-5 pb-5">
            <div>
                <p class="font-Roboto text-xs font-semibold uppercase tracking-wide text-blue-300">Browse</p>
                <h2 class="mt-1 font-Open-Sans text-lg font-bold text-white">Categories</h2>
            </div>
            <button @click="mobileOpen = false" class="text-blue-200 hover:text-white md:hidden">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-6">
            @php
                $categories = [
                    ['label' => 'All', 'slug' => null, 'icon' => 'fa-layer-group'],
                    ['label' => 'News', 'slug' => 'news', 'icon' => 'fa-newspaper'],
                    ['label' => 'Technology', 'slug' => 'technology', 'icon' => 'fa-microchip'],
                    ['label' => 'Sports', 'slug' => 'sports', 'icon' => 'fa-futbol'],
                    ['label' => 'Entertainment', 'slug' => 'entertainment', 'icon' => 'fa-clapperboard'],
                    ['label' => 'Gaming', 'slug' => 'gaming', 'icon' => 'fa-gamepad'],
                    ['label' => 'Education', 'slug' => 'education', 'icon' => 'fa-graduation-cap'],
                    ['label' => 'Lifestyle', 'slug' => 'lifestyle', 'icon' => 'fa-mug-hot'],
                ];
            @endphp
            @foreach ($categories as $cat)
                @php
                    $href = $cat['slug'] ? route('category.show' , $cat['slug']) : route('category.index');
                    $isActive = $cat['slug'] ? request()->is('category/' . $cat['slug']) : request()->is('category');
                @endphp
                <a href="{{ $href }}"
                    class="flex items-center gap-3 rounded-lg px-4 py-2.5 font-Roboto text-sm font-semibold transition-colors duration-200 {{ $isActive ? 'bg-white text-blue-900' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid {{ $cat['icon'] }} w-4 text-center {{ $isActive ? 'text-blue-700' : 'text-blue-300' }}"></i>
                    {{ $cat['label'] }}
                </a>
            @endforeach
        </nav>
    </aside>
</div>
