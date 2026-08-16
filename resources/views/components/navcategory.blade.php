<div class="fixed inset-x-0 top-17 z-40 w-full border-b border-white/10 bg-blue-950 md:top-18">
    <div class="no-scrollbar mx-auto flex max-w-[1600px] items-center gap-1 overflow-x-auto px-4 py-2 md:px-8">
        @php
            $categories = [
                ['label' => 'All', 'slug' => null],
                ['label' => 'News', 'slug' => 'news'],
                ['label' => 'Technology', 'slug' => 'technology'],
                ['label' => 'Sports', 'slug' => 'sports'],
                ['label' => 'Entertainment', 'slug' => 'entertainment'],
                ['label' => 'Gaming', 'slug' => 'gaming'],
                ['label' => 'Education', 'slug' => 'education'],
                ['label' => 'Lifestyle', 'slug' => 'lifestyle'],
            ];
        @endphp
        @foreach ($categories as $cat)
            @php
                $href = $cat['slug'] ? '/category/' . $cat['slug'] : '/category';
                $isActive = $cat['slug'] ? request()->is('category/' . $cat['slug']) : request()->is('category');
            @endphp
            <a href="{{ $href }}"
                class="shrink-0 whitespace-nowrap rounded-full px-4 py-1.5 font-Roboto text-sm font-semibold transition-colors duration-200 {{ $isActive ? 'bg-white text-blue-900' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                {{ $cat['label'] }}
            </a>
        @endforeach
    </div>
</div>

<style>
    .no-scrollbar {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
</style>
