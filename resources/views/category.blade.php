<x-Layout>
    <x-Navcategory />

    <div class="mx-auto w-full max-w-[1600px] px-4 pb-10 pt-28 md:pr-8 md:pl-72 md:pt-24">

        <!-- Header -->
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="font-Roboto text-xs font-semibold uppercase tracking-wide text-blue-600">Category</p>
                <h1 class="mt-1 font-Open-Sans text-2xl font-bold text-slate-900 md:text-3xl">
                    {{ $category ?? 'All Categories' }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ count($articles) }}
                    article{{ count($articles) === 1 ? '' : 's' }} found</p>
            </div>
            <form method="GET" class="flex items-center gap-2">
                <label for="sort" class="font-Open-Sans text-sm font-medium text-slate-600">Sort by</label>
                <select id="sort" name="sort" onchange="this.form.submit()"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2 font-Open-Sans text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                </select>
            </form>
        </div>

        <!-- Empty state -->
        @if (count($articles) === 0)
            <div
                class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center">
                <i class="fa-solid fa-inbox text-3xl text-slate-300"></i>
                <p class="mt-3 font-Open-Sans font-semibold text-slate-600">No articles found</p>
                <p class="mt-1 font-Open-Sans text-sm text-slate-400">Try a different category or check back later.
                </p>
            </div>
        @else
            <!-- Article grid -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($articles as $article)
                    <div x-data="{ liked: false, likeCount: 3, saved: false, saveCount: 10 }"
                        @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                        @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}}}'"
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
                                <i class="fa-solid fa-feather-pointed text-xs"></i> {{ $article->user->username }}
                            </a>
                            <p class="mt-2 line-clamp-2 text-sm text-slate-500">
                                {{ Str::limit($article['body'], 150) }}</p>
                            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                                <span
                                    class="text-xs text-slate-400">{{ $article['created_at']->translatedFormat('d F Y') }}</span>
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
                @endforeach
            </div>
        @endif
    </div>
</x-Layout>
