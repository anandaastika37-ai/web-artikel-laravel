<x-Dashboard-Layout>

    <div x-data="{
        savedCount: {{ $savedArticles->count() }},
        search: ''
    }">

        <div class="fade-up bg-white rounded-2xl border border-slate-200 overflow-hidden">

            {{-- Toolbar --}}
            <div class="flex flex-col lg:flex-row lg:items-center gap-3 p-5 border-b border-slate-100">

                <div>
                    <h2 class="font-Open-Sans font-bold text-slate-900">
                        Read Later
                    </h2>

                    <p class="text-xs text-slate-500 mt-0.5">
                        <span x-text="savedCount"></span>
                        artikel tersimpan untuk dibaca nanti
                    </p>
                </div>

                <div class="flex flex-1 flex-col sm:flex-row gap-2.5 lg:justify-end">

                    <div class="relative flex-1 max-w-xs">

                        <i
                            class="fa-solid fa-magnifying-glass text-sm absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>

                        <input type="text" x-model="search" placeholder="Cari artikel tersimpan..."
                            class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 font-Open-Sans text-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">

                    </div>

                </div>
            </div>


            {{-- Card grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 p-5">

                @forelse ($savedArticles as $saved)

                    @php
                        $article = $saved->article;
                    @endphp

                    @if ($article)
                        <div x-data="{
                            saved: true,
                            removing: false,
                            title: @js(strtolower($article->title)),
                            async remove() {
                                if (this.removing) return;
                                this.removing = true;

                                try {
                                    const res = await fetch('{{ route('dashboard.readlater.destroy', $article->id) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                            'Accept': 'application/json',
                                        },
                                    });

                                    if (res.ok) {
                                        this.saved = false;
                                        this.savedCount--;
                                    } else {
                                        alert('Gagal menghapus artikel, silakan coba lagi.');
                                    }
                                } catch (e) {
                                    console.error('Read later remove error:', e);
                                    alert('Terjadi kesalahan: ' + e.message);
                                } finally {
                                    this.removing = false;
                                }
                            }
                        }" x-show="saved && title.includes(search.toLowerCase())" x-transition
                            class="card-item group bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg hover:shadow-slate-200/70 hover:-translate-y-1 hover:border-blue-200 transition-all duration-200">

                            {{-- Thumbnail --}}
                            <div
                                class="card-thumb relative h-36 bg-gradient-to-br from-blue-100 via-blue-50 to-blue-100 overflow-hidden">

                                @if ($article->img)
                                    <img src="{{ $article->img }}" alt="{{ $article->title }}"
                                        class="absolute inset-0 h-full w-full object-cover">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center text-blue-300">
                                        <i class="fa-solid fa-image text-3xl"></i>
                                    </div>
                                @endif

                                <span
                                    class="absolute top-3 left-3 font-Roboto text-[11px] font-semibold bg-white/90 backdrop-blur text-blue-700 px-2.5 py-1 rounded-full shadow-sm">
                                    {{ $article->category }}
                                </span>

                                <button type="button" @click="remove()" :disabled="removing"
                                    class="absolute top-3.5 right-3.5 w-7 h-7 flex items-center justify-center rounded-full bg-white/90 backdrop-blur text-blue-600 hover:bg-red-50 hover:text-red-600 shadow transition disabled:opacity-50"
                                    title="Hapus dari Read Later">
                                    <i class="fa-solid fa-bookmark text-sm"></i>
                                </button>

                            </div>

                            {{-- Content --}}
                            <div class="p-4">

                                <h3
                                    class="font-Open-Sans font-bold text-slate-900 leading-snug line-clamp-2 min-h-[2.6rem]">
                                    {{ $article->title }}
                                </h3>

                                <p class="text-xs text-slate-500 mt-1.5">
                                    oleh
                                    <span class="font-medium text-slate-700">
                                        {{ $article->user?->username ?? ($article->user?->fullname ?? 'Unknown') }}
                                    </span>
                                </p>

                                <div class="mt-2.5 flex items-center gap-3 text-xs text-slate-500">
                                    <span class="flex items-center gap-1.5">
                                        <i class="fa-regular fa-bookmark text-[11px] text-blue-500"></i>
                                        Disimpan {{ $saved->created_at?->diffForHumans() ?? '-' }}
                                    </span>
                                </div>

                            </div>

                            {{-- Footer --}}
                            <div class="flex gap-2 border-t border-slate-100 p-4">

                                <a href="{{ route('article.detail', $article->slug) }}"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition-colors font-Open-Sans text-xs font-semibold">
                                    <i class="fa-solid fa-book-open text-sm"></i>
                                    Baca Sekarang
                                </a>

                                <button type="button" @click="remove()" :disabled="removing"
                                    class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-red-100 text-red-800 rounded-md hover:text-red-600 hover:bg-red-200 transition font-Open-Sans text-xs font-semibold border border-red-200 disabled:opacity-50 whitespace-nowrap">
                                    <i class="fa-solid fa-trash text-sm flex-shrink-0"></i>
                                    <span x-text="removing ? 'Menghapus...' : 'Hapus'"></span>
                                </button>

                            </div>

                        </div>
                    @endif

                @empty

                    <div class="col-span-full">
                        <p class="text-center text-sm text-slate-400 py-12">
                            Belum ada artikel yang disimpan.
                            <br>
                            Klik ikon bookmark pada artikel untuk membaca nanti.
                        </p>
                    </div>

                @endforelse

            </div>

            <p x-show="savedCount === 0" x-cloak class="text-center text-sm text-slate-400 pb-5">
                Belum ada artikel yang disimpan.
            </p>

            <p x-show="savedCount > 0" class="text-center text-xs text-slate-400 pb-5">
                Menampilkan semua
                <span x-text="savedCount"></span>
                artikel tersimpan
            </p>

        </div>

    </div>

</x-Dashboard-Layout>
