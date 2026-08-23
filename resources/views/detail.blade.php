<x-Layout>

    @php
        $plainBody = trim(strip_tags($article->body));
        $wordCount = $plainBody === '' ? 0 : count(preg_split('/\s+/', $plainBody));
        $readingTime = max(1, (int) ceil($wordCount / 200));
    @endphp

    <div class="mx-auto w-full max-w-[1400px] px-4 pb-16 pt-24 md:px-8">

        <!-- Breadcrumb -->
        <nav class="mb-6 flex items-center gap-2 font-Roboto text-xs text-slate-500">
            <a href="/" class="hover:text-blue-700">Home</a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <a href="{{ route('category.show', $article->category) }}"
                class="hover:text-blue-700">{{ $article->category }}</a>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
            <span class="truncate text-slate-400">{{ Str::limit($article->title, 40) }}</span>
        </nav>




        <!-- Article head -->
        <div class="max-w-3xl">
            <span
                class="inline-block rounded-md bg-blue-700 px-3 py-1 font-Roboto text-xs font-bold text-white">{{ $article->category }}</span>
            <h1 class="mt-4 font-Open-Sans text-3xl font-bold leading-tight text-slate-900 md:text-4xl lg:text-5xl">
                {{ $article->title }}</h1>

            <div
                class="mt-5 flex flex-wrap items-center justify-start gap-x-4 gap-y-2 font-Roboto text-sm text-slate-500">
                <a href="/autor" class="flex items-center gap-2 font-semibold text-slate-700 hover:text-blue-700">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                        <i class="fa-solid fa-feather-pointed text-xs"></i>
                    </span>
                    {{ $article->user->fullname }}
                </a>
                <span class="text-slate-300">•</span>
                <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
                <span class="text-slate-300">•</span>
                <span>{{ $readingTime }} min read</span>
            </div>
        </div>

        <!-- Hero image -->
        <div class="mt-8 max-w-5xl overflow-hidden rounded-2xl">
            <img src="{{ $article->img }}" alt="{{ $article->title }}"
                class="h-[280px] w-full object-cover sm:h-[380px] lg:h-[460px]">
        </div>

        <!-- Content + sidebar -->
        <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-[1fr_320px]">

            <!-- Article body -->
            <div x-data="{
                liked: {{ $article->is_liked ?? false ? 'true' : 'false' }},
                likeCount: {{ $article->likes_count ?? 0 }},
                saved: {{ $article->is_saved ?? false ? 'true' : 'false' }},
                saveCount: {{ $article->saves_count ?? 0 }},
                csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content'),
                async toggleLike() {
                    this.liked = !this.liked;
                    this.likeCount += this.liked ? 1 : -1;
                    try {
                        const res = await fetch('{{ route('articles.like', $article) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                        });
                        if (!res.ok) throw new Error('request failed');
                    } catch (e) {
                        this.liked = !this.liked;
                        this.likeCount += this.liked ? 1 : -1;
                    }
                },
                async toggleSave() {
                    this.saved = !this.saved;
                    this.saveCount += this.saved ? 1 : -1;
                    try {
                        const res = await fetch('{{ route('articles.save', $article) }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                        });
                        if (!res.ok) throw new Error('request failed');
                    } catch (e) {
                        this.saved = !this.saved;
                        this.saveCount += this.saved ? 1 : -1;
                    }
                }
            }" class="min-w-0">
                <article
                    class="font-Roboto text-base leading-8 text-slate-600 [&>blockquote]:mt-6 [&>blockquote]:border-l-4 [&>blockquote]:border-blue-200 [&>blockquote]:pl-4 [&>blockquote]:italic [&>blockquote]:text-slate-500 [&>h2]:mt-8 [&>h2]:font-Open-Sans [&>h2]:text-2xl [&>h2]:font-bold [&>h2]:text-slate-900 [&>p]:mt-4 [&>ul]:mt-4 [&>ul]:list-disc [&>ul]:pl-5">
                    {!! nl2br(e($article->body)) !!}
                </article>
                <!-- Reaction bar -->
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-y border-slate-200 py-4">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="toggleLike()"
                            :class="liked ? 'border-pink-200 bg-pink-50 text-pink-600' :
                                'border-slate-200 text-slate-600 hover:border-pink-200 hover:text-pink-600'"
                            class="flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors">
                            <i :class="liked ? 'fa-solid' : 'fa-regular'" class="fa-heart"></i>
                            <span x-text="likeCount" class="font-Roboto"></span>
                        </button>
                        <button type="button" @click="toggleSave()"
                            :class="saved ? 'border-amber-200 bg-amber-50 text-amber-600' :
                                'border-slate-200 text-slate-600 hover:border-amber-200 hover:text-amber-600'"
                            class="flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors">
                            <i :class="saved ? 'fa-solid' : 'fa-regular'" class="fa-bookmark"></i>
                            <span x-text="saveCount" class="font-Roboto"></span>
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <span
                            class="font-Roboto text-xs font-semibold uppercase tracking-wide text-slate-400">Share</span>
                        <a href="#" aria-label="Share on X"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:border-blue-300 hover:text-blue-700"><i
                                class="fa-brands fa-x-twitter text-sm"></i></a>
                        <a href="#" aria-label="Share on Facebook"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:border-blue-300 hover:text-blue-700"><i
                                class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#" aria-label="Copy link"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:border-blue-300 hover:text-blue-700"><i
                                class="fa-solid fa-link text-sm"></i></a>
                    </div>
                </div>

                <!-- Author card -->
                <div class="mt-8 flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <span
                        class="flex  shrink-0 items-center justify-center rounded-full ">
                        <img src="{{ $article->user->avatar }}" alt="{{ $article->user->username }}"
                            class="h-10 w-10 shrink-0 rounded-full object-cover ">
                    </span>
                    <div class="min-w-0">
                        <p class="font-Open-Sans text-base font-bold text-slate-900">{{ $article->user->username }}</p>
                        {{-- <p class="mt-0.5 text-sm text-slate-500">{{ $article->autor_bio }}</p> --}}
                    </div>
                    {{-- <a href="/autor"
                        class="ml-auto shrink-0 rounded-full border border-slate-200 px-4 py-2 font-Roboto text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700">Lihat
                        profil</a> --}}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="right-side">
                <div class="sticky top-24 flex flex-col gap-5">

                    <!-- Related articles -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Related Articles</h2>
                        <div class="mt-3 flex flex-col gap-2 rounded-xl bg-slate-50 p-2">
                            @foreach ($related as $item)
                                <a href="{{ route('article.detail', $item->slug) }}" class="block">
                                    <div
                                        class="flex items-center gap-3 rounded-lg border border-slate-200 bg-white p-2 transition-all duration-300 hover:translate-x-1 hover:shadow">
                                        <img src="{{ $item->img }}" alt="{{ $item->title }}"
                                            class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                        <div class="min-w-0">
                                            <h3
                                                class="truncate font-Open-Sans text-sm font-semibold text-slate-800 hover:text-blue-700">
                                                {{ $item->title }}</h3>
                                            <p class="truncate text-xs text-slate-500">{{ $item->user->username }}</p>
                                            <p class="text-xs font-medium text-blue-600">{{ $item->category }}</p>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Comments -->
        <div class="mt-14 max-w-3xl" x-data="{
            newComment: '',
            comments: {{ $article->comments->map(
                    fn($c) => [
                        'id' => $c->id,
                        'name' => $c->user->username,
                        'date' => $c->created_at->diffForHumans(),
                        'text' => $c->body,
                        'can_delete' => auth()->check() && auth()->id() === $c->user_id,
                    ],
                )->values()->toJson() }},
            csrfToken: document.querySelector('meta[name=csrf-token]')?.getAttribute('content'),
            async postComment() {
                if (!this.newComment.trim()) return;
                const body = this.newComment.trim();
                this.newComment = '';
                try {
                    const res = await fetch('{{ route('articles.comments.store', $article) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ body }),
                    });
                    if (!res.ok) throw new Error('request failed');
                    const data = await res.json();
                    this.comments.unshift(data);
                } catch (e) {
                    alert('Gagal mengirim komentar. Coba lagi.');
                }
            },
            async deleteComment(id) {
                if (!confirm('Hapus komentar ini?')) return;
                try {
                    const res = await fetch(`/comments/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error('request failed');
                    this.comments = this.comments.filter(c => c.id !== id);
                } catch (e) {
                    alert('Gagal menghapus komentar.');
                }
            }
        }">
            <h2 class="font-Open-Sans text-xl font-bold text-slate-900" x-text="`Comments (${comments.length})`"></h2>

            @auth
                <!-- New comment form -->
                <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-4">
                    <div class="flex gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                            <i class="fa-solid fa-user text-xs"></i>
                        </span>
                        <div class="flex-1">
                            <textarea x-model="newComment" rows="3" placeholder="Tulis komentar kamu…"
                                class="w-full resize-none rounded-lg border border-slate-200 p-3 font-Roboto text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                            <div class="mt-2 flex justify-end">
                                <button type="button" @click="postComment()" :disabled="!newComment.trim()"
                                    class="rounded-full bg-blue-700 px-5 py-2 font-Roboto text-sm font-semibold text-white transition-colors hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-40">
                                    Kirim
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <p class="mt-4 font-Roboto text-sm text-slate-500">
                    <a href="{{ route('login') }}" class="font-semibold text-blue-700 hover:underline">Login</a> untuk
                    menulis komentar.
                </p>
            @endauth

            <!-- Comment list -->
            <div class="mt-6 flex flex-col gap-5">
                <template x-for="comment in comments" :key="comment.id">
                    <div class="flex gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                            <i class="fa-solid fa-user text-xs"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <p class="font-Open-Sans text-sm font-bold text-slate-900" x-text="comment.name">
                                    </p>
                                    <span class="text-xs text-slate-400" x-text="comment.date"></span>
                                </div>
                                <button x-show="comment.can_delete" @click="deleteComment(comment.id)"
                                    class="text-xs font-semibold text-red-500 hover:underline">Hapus</button>
                            </div>
                            <p class="mt-1 text-sm leading-6 text-slate-600" x-text="comment.text"></p>
                        </div>
                    </div>
                </template>
                <p x-show="comments.length === 0" class="text-sm text-slate-500">Belum ada komentar.</p>
            </div>
        </div>
    </div>
</x-Layout>
