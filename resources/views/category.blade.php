<x-Layout>
    <x-Navcategory />

    <div class="mx-auto w-full max-w-[1600px] px-4 pb-10 pt-32 md:pr-8 md:pl-72 md:pt-24">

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
                    <div x-data="{}"
                        @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                        @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}'" role="link"
                        tabindex="0"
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
                                    {{ strtoupper(substr($article->user->username, 0, 1))   }}
                                </a>
                                @endif

                                <a href="/autor" @click.stop
                                    class="font-open-sans text-sm font-semibold text-slate-600 hover:text-blue-700">
                                    {{ $article->user->username }}
                                </a>
                                <span class="text-slate-300">&middot;</span>
                                <span class="font-roboto text-xs text-slate-400">
                                    {{ max(1, (int) ceil(str_word_count(strip_tags($article['body'])) / 200)) }} menit
                                    baca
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
                @endforeach
            </div>
        @endif
    </div>
</x-Layout>
