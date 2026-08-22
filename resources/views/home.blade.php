<x-Layout x-data="{ width : window.innerWidth }" @resize.window="width = window.innerWidth">

    <template x-if="width >= 765">
        <x-Navcategory></x-Navcategory>
    </template>

    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-800 via-blue-700 to-blue-600 px-6 pt-16 pb-24 md:pt-24 md:pb-32">
        <div class="absolute -top-24 -right-20 w-80 h-80 rounded-full bg-blue-500/30 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-14 w-64 h-64 rounded-full bg-blue-400/20 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.05]" style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:22px 22px;"></div>

        <div class="relative max-w-2xl mx-auto text-center">
            <span class="inline-block bg-white/10 backdrop-blur-sm border border-white/10 text-white font-Roboto font-semibold text-xs tracking-wide uppercase py-1.5 px-3 rounded-full mb-5">
                Wawasan &mdash; Bacaan Harian
            </span>
            <h1 class="font-Open-Sans font-bold text-3xl md:text-5xl text-white leading-tight mb-4">
                Cerita, Ide, dan Wawasan <br class="hidden md:block"> dari Berbagai Sudut Pandang
            </h1>
            <p class="font-Open-Sans text-blue-100 text-sm md:text-base mb-9 max-w-lg mx-auto">
                Kumpulan artikel pilihan seputar gaya hidup, teknologi, dan inspirasi sehari-hari.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/foryou" class="w-full sm:w-auto bg-white hover:bg-gray-100 shadow-lg shadow-blue-900/20 transition-all duration-300 hover:-translate-y-0.5 text-blue-700 font-Roboto font-semibold text-sm rounded-md px-6 py-2.5 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Untuk Kamu
                </a>
                <a href="{{ route('write') }}" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/30 backdrop-blur-sm transition-all duration-300 hover:-translate-y-0.5 text-white font-Roboto font-semibold text-sm rounded-md px-6 py-2.5 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-pen-nib"></i> Tulis Artikel
                </a>
            </div>
        </div>

        <svg class="absolute bottom-0 left-0 w-full h-10 md:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="#f9fafb" d="M0,32 C240,60 480,4 720,16 C960,28 1200,56 1440,28 L1440,60 L0,60 Z"></path>
        </svg>
    </section>

    {{-- ================= KATEGORI PILIHAN ================= --}}
    <section class="bg-gray-50 px-4 pt-8 pb-2 md:pt-10">
        <div class="max-w-3xl mx-auto overflow-x-auto [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            <ul class="flex flex-nowrap md:flex-wrap md:justify-center items-center gap-2 w-max md:w-auto mx-auto pb-1">
                @foreach ([
                    ['label' => 'News', 'icon' => 'fa-newspaper'],
                    ['label' => 'Technology', 'icon' => 'fa-microchip'],
                    ['label' => 'Sports', 'icon' => 'fa-futbol'],
                    ['label' => 'Entertainment', 'icon' => 'fa-clapperboard'],
                    ['label' => 'Gaming', 'icon' => 'fa-gamepad'],
                    ['label' => 'Education', 'icon' => 'fa-graduation-cap'],
                    ['label' => 'Lifestyle', 'icon' => 'fa-leaf'],
                ] as $cat)
                    <li class="flex items-center gap-1.5 bg-white text-gray-600 border border-gray-200 hover:bg-blue-700 hover:text-white hover:border-blue-700 font-Roboto font-semibold text-sm rounded-full py-1.5 px-4 cursor-pointer transition-all duration-300 whitespace-nowrap">
                        <i class="fa-solid {{ $cat['icon'] }} text-xs"></i> {{ $cat['label'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ================= ARTIKEL TERBARU ================= --}}
    <section class="bg-gray-50 px-4 pt-10 pb-20 md:pb-28">
        <div class="flex items-center justify-between max-w-6xl mx-auto mb-8">
            <div class="flex items-center gap-3">
                <span class="w-1.5 h-6 bg-blue-700 rounded-full"></span>
                <h2 class="font-Open-Sans font-bold text-xl md:text-2xl text-gray-800">Artikel Terbaru</h2>
            </div>
            <a href="/foryou" class="group font-Roboto font-semibold text-sm text-blue-700 hover:text-blue-800 flex items-center gap-1">
                Lihat Semua <i class="fa-solid fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
            </a>
        </div>

        @if ($articles->isEmpty())
            <div class="max-w-md mx-auto text-center py-16">
                <i class="fa-regular fa-folder-open text-4xl text-gray-300 mb-3"></i>
                <p class="font-Open-Sans text-gray-500 text-sm">Belum ada artikel yang dipublikasikan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                @foreach ($articles as $article)
                    <div x-data="{}"
                        @click="location.href = '{{ route('article.detail', $article->slug) }}'"
                        @keydown.enter="location.href = '{{ route('article.detail', $article->slug) }}'"
                        role="link" tabindex="0"
                        class="group h-full cursor-pointer rounded-2xl outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                        <article class="h-full flex flex-col bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-xl hover:shadow-gray-200/70 hover:-translate-y-1 transition-all duration-500">
                            <div class="relative overflow-hidden">
                                <img src="{{ $article->img }}" alt="{{ $article->title }}" class="w-full h-52 object-cover transition-transform duration-700 group-hover:scale-110">
                                <span class="absolute top-3 left-3 bg-blue-700/95 backdrop-blur-sm rounded-full font-Roboto font-bold text-xs text-white py-1 px-3 shadow-sm">{{ $article->category }}</span>
                            </div>

                            <div class="flex flex-col flex-1 p-5">
                                <h3 class="font-Open-Sans font-bold text-lg text-gray-800 leading-snug line-clamp-2 mb-2 group-hover:text-blue-700 transition-colors duration-300">
                                    {{ $article->title }}
                                </h3>

                                <div class="flex items-center gap-1.5 mb-2">
                                    <a href="/autor" @click.stop class="w-5 h-5 flex items-center justify-center rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold shrink-0">
                                        {{ strtoupper(substr($article->user?->username ?? '?', 0, 1)) }}
                                    </a>
                                    <a href="/autor" @click.stop class="text-gray-500 font-Open-Sans font-semibold text-xs hover:text-blue-700">
                                        {{ $article->user?->username }}
                                    </a>
                                    <span class="text-gray-300">&middot;</span>
                                    <span class="text-gray-400 font-Roboto text-xs">
                                        {{ max(1, (int) ceil(str_word_count(strip_tags($article->body)) / 200)) }} menit baca
                                    </span>
                                </div>

                                <p class="text-gray-500 text-sm leading-relaxed line-clamp-3 mb-4">
                                    {{ Str::limit($article->body, 150) }}
                                </p>

                                <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-gray-400 font-normal text-xs flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar"></i> {{ $article->created_at->translatedFormat('d F Y') }}
                                    </span>

                                    <div class="flex items-center gap-3">
                                        <div x-data="{
                                            liked: {{ auth()->check() && $article->likes()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }},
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
                                                class="flex items-center gap-1 font-Roboto text-xs"
                                                :class="liked ? 'text-pink-800' : 'text-gray-400 hover:text-pink-800'">
                                                <span x-text="likeCount"></span>
                                                <i :class="liked ? 'fa-solid' : 'fa-regular'" class="fa-heart text-base transition-colors duration-200"></i>
                                            </button>
                                        </div>

                                        <div x-data="{
                                            saved: {{ auth()->check() && $article->saves()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }},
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
                                                class="flex items-center gap-1 font-Roboto text-xs"
                                                :class="saved ? 'text-yellow-600' : 'text-gray-400 hover:text-yellow-600'">
                                                <span x-text="saveCount"></span>
                                                <i :class="saved ? 'fa-solid' : 'fa-regular'" class="fa-bookmark text-base transition-colors duration-200"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-Layout>
