<x-Layout>
    <div class="mx-auto w-full max-w-[2000px] px-4 pb-10 pt-24 md:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[3fr_2fr]">

            <!-- LEFT SIDE -->
            <div class="left-side min-w-0">

                <!-- Upcoming events banner -->
                <div
                    class="mb-6 rounded-2xl bg-linear-to-r from-blue-800 via-blue-900 to-slate-900 p-5 text-white shadow-lg md:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-Open-Sans text-xs font-semibold uppercase tracking-wide text-blue-200">Draftly
                                events</p>
                            <h1 class="mt-1 font-Open-Sans text-2xl font-bold md:text-3xl">Upcoming events for writers
                            </h1>
                        </div>
                        <a href="/events"
                            class="hidden shrink-0 items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-4 py-2 font-Open-Sans text-sm font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/20 sm:flex">
                            Lihat semua <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    @php
                        $events = $events ?? [
                            [
                                'slug' => 'workshop-menulis-kreatif',
                                'img' => 'https://picsum.photos/seed/event1/400/300',
                                'title' => 'Workshop Menulis Kreatif untuk Pemula',
                                'date_day' => '24',
                                'date_month' => 'Agu',
                                'time' => '19.00 - 21.00 WIB',
                                'location' => 'Online via Zoom',
                            ],
                            [
                                'slug' => 'webinar-seo-blog',
                                'img' => 'https://picsum.photos/seed/event2/400/300',
                                'title' => 'Webinar: Optimasi SEO untuk Blog Pribadi',
                                'date_day' => '29',
                                'date_month' => 'Agu',
                                'time' => '15.00 - 16.30 WIB',
                                'location' => 'Online via Zoom',
                            ],
                            [
                                'slug' => 'writing-sprint-komunitas',
                                'img' => 'https://picsum.photos/seed/event3/400/300',
                                'title' => 'Writing Sprint Bareng Komunitas Draftly',
                                'date_day' => '02',
                                'date_month' => 'Sep',
                                'time' => '20.00 - 22.00 WIB',
                                'location' => 'Discord Draftly',
                            ],
                            [
                                'slug' => 'bedah-naskah-penulis-senior',
                                'img' => 'https://picsum.photos/seed/event4/400/300',
                                'title' => 'Bedah Naskah bersama Penulis Senior',
                                'date_day' => '07',
                                'date_month' => 'Sep',
                                'time' => '13.00 - 15.00 WIB',
                                'location' => 'Perpustakaan Kota, Jakarta',
                            ],
                            [
                                'slug' => 'kelas-copywriting-pemula',
                                'img' => 'https://picsum.photos/seed/event5/400/300',
                                'title' => 'Kelas Copywriting untuk Pemula',
                                'date_day' => '12',
                                'date_month' => 'Sep',
                                'time' => '10.00 - 12.00 WIB',
                                'location' => 'Online via Zoom',
                            ],
                        ];
                    @endphp
                    <div class="mt-5 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-1">
                        @forelse ($events as $event)
                            <a href="/events/{{ $event['slug'] }}"
                                class="w-[78%] shrink-0 snap-start sm:w-[45%] lg:w-[31%]">
                                <div
                                    class="flex h-full flex-col overflow-hidden rounded-xl border border-white/10 bg-white/10 backdrop-blur-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/15">
                                    <div class="relative">
                                        <img src="{{ $event['img'] }}" alt="{{ $event['title'] }}"
                                            class="h-28 w-full object-cover">
                                        <div
                                            class="absolute left-2 top-2 flex flex-col items-center rounded-lg bg-white px-2 py-1 leading-none text-blue-900 shadow">
                                            <span class="font-Roboto text-sm font-bold">{{ $event['date_day'] }}</span>
                                            <span
                                                class="font-Roboto text-[10px] font-semibold uppercase">{{ $event['date_month'] }}</span>
                                        </div>
                                    </div>
                                    <div class="flex flex-1 flex-col p-3">
                                        <h3 class="line-clamp-2 font-Open-Sans text-sm font-bold text-white">
                                            {{ $event['title'] }}</h3>
                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-blue-200">
                                            <i class="fa-solid fa-clock w-3 text-[10px]"></i> {{ $event['time'] }}
                                        </p>
                                        <p class="mt-1 flex items-center gap-1.5 text-xs text-blue-200">
                                            <i class="fa-solid fa-location-dot w-3 text-[10px]"></i>
                                            {{ $event['location'] }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div
                                class="flex w-full flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-white/20 bg-white/5 px-6 py-8 text-center">
                                <i class="fa-regular fa-calendar-xmark text-2xl text-blue-200"></i>
                                <p class="font-Open-Sans text-sm font-semibold text-white">Belum ada event mendatang</p>
                                <p class="text-xs text-blue-200">Pantau terus halaman ini untuk event terbaru dari
                                    Draftly.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Article grid -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @forelse ($articles as $article)
                        <div x-data="{ liked: false, likeCount: 3, saved: false, saveCount: 10 }"
                            @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                            @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}'"
                            role="link" tabindex="0"
                            class="group cursor-pointer overflow-hidden rounded-2xl border border-slate-200 bg-white outline-none transition-all duration-300 ease-out hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-lg focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                            <div class="relative">
                                <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                    class="h-64 w-full object-cover">
                                <span
                                    class="absolute left-3 top-3 rounded-md bg-blue-700 px-3 py-1 font-Roboto text-xs font-bold text-white">{{ $article->category }}</span>
                            </div>
                            <div class="p-4">
                                <h3
                                    class="line-clamp-2 font-Open-Sans text-lg font-bold text-slate-900 group-hover:text-blue-700">
                                    {{ $article->title }}</h3>
                                <a href="/autor" @click.stop
                                    class="mt-1.5 inline-flex items-center gap-1 font-Open-Sans text-sm font-semibold text-slate-600 hover:text-blue-700">
                                    <i class="fa-solid fa-feather-pointed text-xs"></i> {{ $article->user?->username }}
                                </a>
                                <p class="mt-2 line-clamp-2 text-sm text-slate-500">
                                    {{ Str::limit($article->body, 150) }}</p>
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                                    <span
                                        class="text-xs text-slate-400">{{ $article->created_at->translatedFormat('d F Y') }}</span>
                                    <div class="flex items-center gap-3" x-data="{
                                        liked: {{ auth()->check() &&$article->likes()->where('user_id', auth()->id())->exists()? 'true': 'false' }},
                                        likeCount: {{ $article->likes()->count() }},

                                        saved: {{ auth()->check() &&$article->saves()->where('user_id', auth()->id())->exists()? 'true': 'false' }},
                                        saveCount: {{ $article->saves()->count() }}
                                    }">
                                        {{-- LIKE --}}
                                        <form action="{{ route('articles.like', $article) }}" method="POST">
                                            @csrf

                                            <button type="submit" @click.stop
                                                :class="liked ? 'text-pink-600' : 'text-slate-500'"
                                                class="flex items-center gap-1 text-sm transition-colors hover:text-pink-600">
                                                <i :class="liked ? 'fa-solid' : 'fa-regular'" class="fa-heart"></i>

                                                <span x-text="likeCount" class="font-Roboto text-xs"></span>
                                            </button>
                                        </form>

                                        {{-- SAVE --}}
                                        <form action="{{ route('articles.save', $article) }}" method="POST">
                                            @csrf

                                            <button type="submit" @click.stop
                                                :class="saved ? 'text-amber-600' : 'text-slate-500'"
                                                class="flex items-center gap-1 text-sm transition-colors hover:text-amber-600">
                                                <i :class="saved ? 'fa-solid' : 'fa-regular'" class="fa-bookmark"></i>

                                                <span x-text="saveCount" class="font-Roboto text-xs"></span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="col-span-full flex flex-col items-center justify-center gap-3 rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                <i class="fa-solid fa-newspaper text-xl"></i>
                            </div>
                            <h3 class="font-Open-Sans text-lg font-bold text-slate-800">Belum ada artikel</h3>
                            <p class="max-w-sm text-sm text-slate-500">
                                Artikel baru dari para penulis Draftly akan muncul di sini. Coba cek lagi nanti, ya.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="right-side min-w-0">
                <div class="sticky top-24 flex flex-col gap-5">

                    <!-- Trending -->
                    <div class="trending-article rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Trending Article</h2>
                        <div class="container-card-trending mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-1">
                            @forelse ($articles as $article)
                                <a href="{{ route('article.detail', $article->slug) }}"
                                    class="w-[70%] shrink-0 snap-start sm:w-[45%]">
                                    <div
                                        class="overflow-hidden rounded-xl border border-slate-200 transition-all duration-300 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow">
                                        <div class="relative">
                                            <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                                class="h-32 w-full object-cover">
                                            <span
                                                class="absolute left-2 top-2 rounded-md bg-blue-700 px-2 py-0.5 font-Roboto text-[11px] font-bold text-white">{{ $article->category }}</span>
                                        </div>
                                        <div class="p-3">
                                            <h3 class="line-clamp-2 font-Open-Sans text-sm font-bold text-slate-900">
                                                {{ Str::limit($article->title, 30) }}</h3>
                                            <span
                                                class="mt-1 flex items-center gap-1 font-Open-Sans text-xs font-semibold text-slate-500">
                                                <i
                                                    class="fa-solid fa-feather-pointed"></i>{{ $article->user?->username }}
                                            </span>
                                            <p class="mt-1 line-clamp-2 text-xs text-slate-500">
                                                {{ Str::limit($article->body, 50) }}</p>
                                            <span
                                                class="mt-1 block text-[11px] text-slate-400">{{ $article->created_at->translatedFormat('d F Y') }}</span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div
                                    class="flex w-full flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                                    <i class="fa-solid fa-fire-flame-simple text-xl text-slate-300"></i>
                                    <p class="text-sm font-medium text-slate-500">Belum ada artikel trending</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recommended -->
                    <div class="recomend-list-article rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Recommended</h2>
                        <div
                            class="container-list-trending mt-3 flex max-h-[420px] flex-col gap-2 overflow-y-auto rounded-xl bg-slate-50 p-2">
                            @forelse ($articles as $article)
                                <a href="{{ route('article.detail', $article->slug) }}" class="block">
                                    <div
                                        class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-2 transition-all duration-300 hover:translate-x-1 hover:shadow">
                                        <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                            class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <h3
                                                class="truncate font-Open-Sans text-sm font-semibold text-slate-800 hover:text-blue-700">
                                                {{ $article->title }}</h3>
                                            <p class="truncate text-xs text-slate-500">{{ $article->user?->username }}
                                            </p>
                                            <p class="text-xs font-medium text-blue-600">{{ $article->category }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="flex flex-col items-center justify-center gap-2 px-4 py-10 text-center">
                                    <i class="fa-regular fa-compass text-xl text-slate-300"></i>
                                    <p class="text-sm font-medium text-slate-500">Belum ada rekomendasi</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-Layout>
