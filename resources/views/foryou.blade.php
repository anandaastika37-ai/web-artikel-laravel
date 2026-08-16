<x-Layout>
    <div class="mx-auto w-full max-w-[1600px] px-4 pb-10 pt-24 md:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_380px]">

            <!-- LEFT SIDE -->
            <div class="left-side min-w-0">

                <!-- Stats overview banner -->
                <div class="mb-6 rounded-2xl bg-linear-to-r from-blue-800 via-blue-900 to-slate-900 p-6 text-white shadow-lg md:p-8">
                    <p class="font-Open-Sans text-xs font-semibold uppercase tracking-wide text-blue-200">Draftly overview</p>
                    <h1 class="mt-1 font-Open-Sans text-2xl font-bold md:text-3xl">Here's what's happening today</h1>

                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <div class="flex items-center gap-1.5 text-blue-200">
                                <i class="fa-solid fa-newspaper text-xs"></i>
                                <span class="font-Roboto text-[11px] font-semibold uppercase tracking-wide">Articles</span>
                            </div>
                            <p class="mt-2 font-Roboto text-2xl font-bold">{{ $stats['total_articles'] ?? '1,284' }}</p>
                            <p class="text-xs text-blue-200">+{{ $stats['new_articles'] ?? 12 }} this week</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <div class="flex items-center gap-1.5 text-blue-200">
                                <i class="fa-solid fa-feather-pointed text-xs"></i>
                                <span class="font-Roboto text-[11px] font-semibold uppercase tracking-wide">Writers</span>
                            </div>
                            <p class="mt-2 font-Roboto text-2xl font-bold">{{ $stats['total_writers'] ?? 356 }}</p>
                            <p class="text-xs text-blue-200">+{{ $stats['new_writers'] ?? 4 }} this week</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <div class="flex items-center gap-1.5 text-blue-200">
                                <i class="fa-solid fa-eye text-xs"></i>
                                <span class="font-Roboto text-[11px] font-semibold uppercase tracking-wide">Reads</span>
                            </div>
                            <p class="mt-2 font-Roboto text-2xl font-bold">{{ $stats['total_reads'] ?? '48.2K' }}</p>
                            <p class="text-xs text-blue-200">this week</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-4 backdrop-blur-sm">
                            <div class="flex items-center gap-1.5 text-blue-200">
                                <i class="fa-solid fa-bolt text-xs"></i>
                                <span class="font-Roboto text-[11px] font-semibold uppercase tracking-wide">New today</span>
                            </div>
                            <p class="mt-2 font-Roboto text-2xl font-bold">{{ $stats['new_today'] ?? 7 }}</p>
                            <p class="text-xs text-blue-200">articles published</p>
                        </div>
                    </div>
                </div>

                <!-- Article grid -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($articles as $article)
                        <div x-data="{ liked: false, likeCount: 3, saved: false, saveCount: 10 }"
                            @click="location.href = '/detail'" @keydown.enter="location.href = '/detail'"
                            role="link" tabindex="0"
                            class="group cursor-pointer overflow-hidden rounded-2xl border border-slate-200 bg-white outline-none transition-all duration-300 ease-out hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-lg focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                            <div class="relative">
                                <img src="{{ $article->img }}" alt="{{ $article['title'] }}"
                                    class="h-52 w-full object-cover">
                                <span
                                    class="absolute left-3 top-3 rounded-md bg-blue-700 px-3 py-1 font-Roboto text-xs font-bold text-white">{{ $article['category'] }}</span>
                            </div>
                            <div class="p-4">
                                <h3
                                    class="line-clamp-2 font-Open-Sans text-lg font-bold text-slate-900 group-hover:text-blue-700">
                                    {{ $article['title'] }}</h3>
                                <a href="/autor" @click.stop
                                    class="mt-1.5 inline-flex items-center gap-1 font-Open-Sans text-sm font-semibold text-slate-600 hover:text-blue-700">
                                    <i class="fa-solid fa-feather-pointed text-xs"></i> {{ $article['autor'] }}
                                </a>
                                <p class="mt-2 line-clamp-2 text-sm text-slate-500">
                                    {{ Str::limit($article['body'], 150) }}</p>
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                                    <span
                                        class="text-xs text-slate-400">{{ $article['created_at']->translatedFormat('d F Y') }}</span>
                                    <div class="flex items-center gap-3">
                                        <button type="button" @click.stop="liked = !liked; likeCount += liked ? 1 : -1"
                                            :class="liked ? 'text-pink-600' : 'text-slate-500'"
                                            class="flex items-center gap-1 text-sm transition-colors hover:text-pink-600">
                                            <i :class="liked ? 'fa-solid' : 'fa-regular'" class="fa-heart"></i>
                                            <span x-text="likeCount" class="font-Roboto text-xs"></span>
                                        </button>
                                        <button type="button" @click.stop="saved = !saved; saveCount += saved ? 1 : -1"
                                            :class="saved ? 'text-amber-600' : 'text-slate-500'"
                                            class="flex items-center gap-1 text-sm transition-colors hover:text-amber-600">
                                            <i :class="saved ? 'fa-solid' : 'fa-regular'" class="fa-bookmark"></i>
                                            <span x-text="saveCount" class="font-Roboto text-xs"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="right-side">
                <div class="sticky top-24 flex flex-col gap-5">

                    <!-- Trending -->
                    <div class="trending-article rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Trending Article</h2>
                        <div class="container-card-trending mt-3 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-1">
                            @foreach ($trending as $article)
                                <a href="/detail" class="w-[70%] shrink-0 snap-start sm:w-[45%]">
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
                                                <i class="fa-solid fa-feather-pointed"></i>{{ $article->autor }}
                                            </span>
                                            <p class="mt-1 line-clamp-2 text-xs text-slate-500">
                                                {{ Str::limit($article->body, 50) }}</p>
                                            <span
                                                class="mt-1 block text-[11px] text-slate-400">{{ $article->created_at->translatedFormat('d F Y') }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Recommended -->
                    <div class="recomend-list-article rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Recommended</h2>
                        <div
                            class="container-list-trending mt-3 flex max-h-[420px] flex-col gap-2 overflow-y-auto rounded-xl bg-slate-50 p-2">
                            @foreach ($recomand as $article)
                                <a href="/detail" class="block">
                                    <div
                                        class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-2 transition-all duration-300 hover:translate-x-1 hover:shadow">
                                        <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                            class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <h3
                                                class="truncate font-Open-Sans text-sm font-semibold text-slate-800 hover:text-blue-700">
                                                {{ $article->title }}</h3>
                                            <p class="truncate text-xs text-slate-500">{{ $article->autor }}</p>
                                            <p class="text-xs font-medium text-blue-600">{{ $article->category }}</p>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-Layout>
