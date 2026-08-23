<x-Layout>
    <div class="mx-auto w-full max-w-[2000px] px-4 pb-10 pt-24 md:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[3fr_1.5fr]">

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
                        <div x-data="{}"
                            @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                            @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}'"
                            role="link" tabindex="0"
                            class="group relative cursor-pointer overflow-hidden rounded-2xl border border-slate-200/70 bg-white outline-none transition-all duration-300 ease-out hover:-translate-y-1 hover:border-blue-100 hover:shadow-2xl hover:shadow-blue-950/10 focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 motion-reduce:transition-none motion-reduce:hover:translate-y-0">

                            <img src="{{ $article->img }}" alt="{{ $article['title'] }}"
                                class="aspect-[16/10] w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">

                            <div class="p-5">
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block h-3 w-1 rounded-full bg-blue-600"></span>
                                    <span
                                        class="font-roboto text-[11px] font-bold uppercase tracking-[0.14em] text-blue-700">
                                        {{ $article['category'] }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-2.5 line-clamp-2 font-open-sans text-lg font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-blue-700">
                                    {{ $article['title'] }}
                                </h3>

                                <div class="mt-2.5 flex items-center gap-2">
                                    @if ($article->user->avatar)
                                        <img src="{{ $article->user->avatar }}" alt="{{ $article->user->username }}"
                                            class="h-6 w-6 shrink-0 rounded-full object-cover ">
                                    @else
                                        <a href="/autor" @click.stop
                                            class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-blue-50 font-roboto text-[10px] font-bold text-blue-700">
                                            {{ strtoupper(substr($article->user->username, 0, 1)) }}
                                        </a>
                                    @endif
                                    <a href="/autor" @click.stop
                                        class="font-open-sans text-sm font-semibold text-slate-600 hover:text-blue-700">
                                        {{ $article->user->username }}
                                    </a>
                                    <span class="text-slate-300">&middot;</span>
                                    <span class="font-roboto text-xs text-slate-400">
                                        {{ max(1, (int) ceil(str_word_count(strip_tags($article['body'])) / 200)) }}
                                        menit baca
                                    </span>
                                </div>

                                <p class="mt-3 line-clamp-2 text-sm leading-relaxed text-slate-600">
                                    {{ Str::limit($article['body'], 150) }}
                                </p>

                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                    <span
                                        class="font-roboto text-xs text-slate-400">{{ $article['created_at']->translatedFormat('d F Y') }}</span>

                                    <div class="flex items-center gap-2">
                                        <div x-data="{
                                            liked: {{ auth()->check() &&$article->likes()->where('user_id', auth()->id())->exists()? 'true': 'false' }},
                                            likeCount: {{ $article->likes()->count() }},

                                            async toggleLike() {
                                                @if (!auth()->check()) window.location.href = '{{ route('login') }}'; return; @endif

                                                try {
                                                    const response = await fetch('{{ route('articles.like', $article) }}', {
                                                        method: 'POST',
                                                        headers: {
                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                            'Accept': 'application/json',
                                                            'Content-Type': 'application/json',
                                                        }
                                                    });

                                                    const data = await response.json();

                                                    if (data.success) {
                                                        this.liked = data.liked;
                                                        this.likeCount = data.likes_count;
                                                    }
                                                } catch (error) {
                                                    console.error('Like error:', error);
                                                }
                                            }
                                        }">
                                            <button type="button" @click.stop="toggleLike()"
                                                :class="liked ? 'bg-rose-50 text-rose-600' :
                                                    'bg-slate-100 text-slate-500 hover:bg-rose-50 hover:text-rose-600'"
                                                class="flex items-center gap-1.5 rounded-full px-3 py-1.5 transition-colors">
                                                <i :class="liked ? 'fa-solid' : 'fa-regular'"
                                                    class="fa-heart text-base"></i>
                                                <span x-text="likeCount" class="font-roboto text-xs"></span>
                                            </button>
                                        </div>

                                        <div x-data="{
                                            saved: {{ auth()->check() &&$article->saves()->where('user_id', auth()->id())->exists()? 'true': 'false' }},
                                            saveCount: {{ $article->saves()->count() }},

                                            async toggleSave() {
                                                @if (!auth()->check()) window.location.href = '{{ route('login') }}'; return; @endif

                                                try {
                                                    const response = await fetch('{{ route('articles.save', $article) }}', {
                                                        method: 'POST',
                                                        headers: {
                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                            'Accept': 'application/json',
                                                            'Content-Type': 'application/json',
                                                        }
                                                    });

                                                    const data = await response.json();

                                                    if (data.success) {
                                                        this.saved = data.saved;
                                                        this.saveCount = data.save_count;
                                                    }
                                                } catch (error) {
                                                    console.error('Save error:', error);
                                                }
                                            }
                                        }">
                                            <button type="button" @click.stop="toggleSave()"
                                                :class="saved ? 'bg-amber-50 text-amber-700' :
                                                    'bg-slate-100 text-slate-500 hover:bg-amber-50 hover:text-amber-700'"
                                                class="flex items-center gap-1.5 rounded-full px-3 py-1.5 transition-colors">
                                                <i :class="saved ? 'fa-solid' : 'fa-regular'"
                                                    class="fa-bookmark text-base"></i>
                                                <span x-text="saveCount" class="font-roboto text-xs"></span>
                                            </button>
                                        </div>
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
                            @forelse ($trendingArticles as $article)
                                <div x-data="{}"
                                    @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                                    @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}'"
                                    role="link" tabindex="0"
                                    class="w-[70%] shrink-0 snap-start cursor-pointer outline-none sm:w-[45%]">
                                    <div
                                        class="group overflow-hidden rounded-xl border border-slate-200/70 bg-white transition-all duration-300 ease-out hover:-translate-y-0.5 hover:border-blue-100 hover:shadow-xl hover:shadow-blue-950/10 motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                                        <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                            class="aspect-[16/10] w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">

                                        <div class="p-3">
                                            <div class="flex items-center gap-1">
                                                <span class="inline-block h-2.5 w-0.5 rounded-full bg-blue-600"></span>
                                                <span
                                                    class="font-roboto text-[10px] font-bold uppercase tracking-[0.12em] text-blue-700">
                                                    {{ $article->category }}
                                                </span>
                                            </div>

                                            <h3
                                                class="mt-1.5 line-clamp-2 font-open-sans text-sm font-bold leading-snug tracking-tight text-slate-900 transition-colors group-hover:text-blue-700">
                                                {{ Str::limit($article->title, 30) }}
                                            </h3>

                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                @if ($article->user->avatar)
                                                    <img src="{{ $article->user->avatar }}"
                                                        alt="{{ $article->user->username }}"
                                                        class="h-6 w-6 shrink-0 rounded-full object-cover ">
                                                @else
                                                    <a href="/autor" @click.stop
                                                        class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-blue-50 font-roboto text-[10px] font-bold text-blue-700">
                                                        {{ strtoupper(substr($article->user->username, 0, 1)) }}
                                                    </a>
                                                @endif
                                                <span class="font-open-sans text-xs font-semibold text-slate-500">
                                                    {{ $article->user?->username }}
                                                </span>
                                            </div>

                                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                                {{ Str::limit($article->body, 50) }}
                                            </p>

                                            <span class="mt-1.5 block font-roboto text-[11px] text-slate-400">
                                                {{ $article->created_at->translatedFormat('d F Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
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
                                @forelse ($recommendedArticles as $article)
                                    <a href="{{ route('article.detail', $article->slug) }}" class="block">
                                        <div
                                            class="group flex items-center gap-3 rounded-lg border border-slate-200/70 bg-white p-2 transition-all duration-300 ease-out hover:translate-x-1 hover:border-blue-100 hover:shadow-lg hover:shadow-blue-950/10 motion-reduce:transition-none motion-reduce:hover:translate-x-0">
                                            <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                                class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                            <div class="min-w-0">
                                                <h3
                                                    class="truncate font-open-sans text-sm font-semibold text-slate-800 transition-colors group-hover:text-blue-700">
                                                    {{ $article->title }}
                                                </h3>
                                                <p class="truncate text-xs text-slate-500">{{ $article->user?->username }}
                                                </p>
                                                <p
                                                    class="mt-0.5 font-roboto text-[10px] font-bold uppercase tracking-[0.1em] text-blue-700">
                                                    {{ $article->category }}
                                                </p>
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
