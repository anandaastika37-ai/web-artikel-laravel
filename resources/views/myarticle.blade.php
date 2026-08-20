<x-dashboard>
    <div x-show="$store.nav.tab === 'myarticle'">
                    <!-- ===== Article cards ===== -->

                    <div class="fade-up bg-white rounded-2xl border border-slate-200 overflow-hidden"
                        style="animation-delay:.1s">

                        <!-- Toolbar -->
                        <div class="flex flex-col lg:flex-row lg:items-center gap-3 p-5 border-b border-slate-100">
                            <div>
                                <h2 class="font-Open-Sans font-bold text-slate-900">Artikel Saya</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Menampilkan 8 dari 248 artikel milik Anda</p>
                            </div>
                            <div class="flex flex-1 flex-col sm:flex-row gap-2.5 lg:justify-end">
                                <div class="relative flex-1 max-w-xs">
                                    <i
                                        class="fa-solid fa-magnifying-glass text-sm absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input id="tableSearch" type="text" placeholder="Cari judul artikel..."
                                        class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 font-Open-Sans text-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                </div>
                                <select id="filterCategory"
                                    class="h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    <option value="">Semua Kategori</option>
                                    <option value="teknologi">Teknologi</option>
                                    <option value="bisnis">Bisnis</option>
                                    <option value="lifestyle">Lifestyle</option>
                                    <option value="kesehatan">Kesehatan</option>
                                    <option value="tutorial">Tutorial</option>
                                </select>
                            </div>
                        </div>

                        <!-- Bulk action bar -->
                        <div id="bulkBar"
                            class="hidden items-center gap-3 px-5 py-3 bg-blue-50 border-b border-blue-100 text-sm">
                            <span class="font-Roboto font-semibold text-blue-700"><span id="bulkCount">0</span>
                                artikel dipilih</span>
                            <button
                                class="ml-auto inline-flex items-center gap-1.5 font-Open-Sans text-red-600 font-semibold hover:text-red-700">
                                <i class="fa-solid fa-trash text-sm"></i> Hapus Terpilih
                            </button>
                        </div>

                        <!-- Select all -->
                        <div class="flex items-center gap-2 px-5 pt-4">
                            <input type="checkbox" id="selectAll" class="accent-blue rounded">
                            <label for="selectAll" class="text-xs font-Open-Sans font-medium text-slate-500">Pilih
                                semua</label>
                        </div>
                        <!-- Card grid -->
                        <div id="cardGrid"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 p-5">

                            @foreach ($articles as $article)
                                <div class="card-item group relative overflow-hidden rounded-2xl border border-slate-200 bg-white transition-all duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-lg hover:shadow-slate-200/70"
                                    data-category="{{ $article->category->slug ?? '' }}"
                                    data-title="{{ Str::lower($article->title) }}">

                                    <div
                                        class="card-thumb relative h-36 overflow-hidden bg-gradient-to-br from-blue-100 via-blue-50 to-blue-100">
                                        <div class="absolute inset-0 flex items-center justify-center text-blue-300">
                                            <i class="fa-solid fa-image text-3xl"></i>
                                        </div>
                                        <span
                                            class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 font-roboto text-[11px] font-semibold text-blue-700 shadow-sm backdrop-blur">
                                            {{ $article->category->name ?? 'Umum' }}
                                        </span>
                                        <input type="checkbox"
                                            class="row-check absolute right-3.5 top-3.5 h-4 w-4 rounded accent-blue-600 shadow">
                                    </div>

                                    <div class="p-4">
                                        <h3
                                            class="min-h-[2.6rem] font-open-sans font-bold leading-snug text-slate-900 line-clamp-2">
                                            {{ $article->title }}
                                        </h3>

                                        @if ($article->status == 'public')
                                            <span
                                                class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 font-roboto text-[11px] font-semibold text-emerald-700">
                                                Publik
                                            </span>
                                        @else
                                            <span
                                                class="mt-2.5 inline-flex items-center gap-1.5 rounded-full bg-yellow-50 px-3 py-1 font-roboto text-[11px] font-semibold text-yellow-700">
                                                Draft
                                            </span>
                                        @endif

                                        <div class="mt-2 flex flex-col items-start gap-1.5 text-xs text-slate-500">
                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-regular fa-calendar text-[11px]"></i>
                                                {{ $article->created_at->translatedFormat('d F Y') }}
                                            </span>

                                            @if ($article->status == 'public')
                                                <span class="flex items-center gap-1.5">
                                                    <i class="fa-solid fa-heart text-[11px] text-pink-500"></i>
                                                    {{ $article->likes_count ?? 0 }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-amber-600 ring-1 ring-inset ring-amber-200">
                                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i>
                                                    Belum dipublikasikan
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 border-t border-slate-100 p-4">
                                        <form action="{{ route('admin.articles.toggle-status', $article) }}"
                                            method="POST" class="flex flex-[4]">
                                            @csrf
                                            @method('PATCH')

                                            @if ($article->status == 'public')
                                                <button type="submit"
                                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-amber-500 py-3 font-open-sans text-xs font-semibold text-white transition-colors hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                                                    title="Jadikan Draft">
                                                    <i class="fa-solid fa-box-archive text-sm"></i> Jadikan Draft
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-emerald-600 py-3 font-open-sans text-xs font-semibold text-white transition-colors hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                                                    title="Publikasikan">
                                                    <i class="fa-solid fa-paper-plane text-sm"></i> Publikasikan
                                                </button>
                                            @endif
                                        </form>

                                        <a href=""
                                            class="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-md border border-blue-200 bg-blue-100 py-3 text-xs font-semibold font-open-sans text-blue-800 transition-colors hover:bg-blue-200 hover:text-blue-600"
                                            title="Edit" aria-label="Edit artikel">
                                            <i class="fa-solid fa-pen text-sm"></i>
                                        </a>

                                        <button type="button"
                                            class="btn-delete flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-md border border-red-200 bg-red-100 py-3 text-xs font-semibold font-open-sans text-red-800 transition-colors hover:bg-red-200 hover:text-red-600"
                                            title="Hapus" aria-label="Hapus artikel" data-id="{{ $article->id }}"
                                            data-title="{{ $article->title }}">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p id="emptyState" class="hidden text-center text-sm text-slate-400 py-12">Tidak ada artikel
                            yang cocok dengan pencarian atau filter.</p>

                        <!-- Pagination -->
                        <div
                            class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-slate-100">
                            <p class="text-xs text-slate-500">Menampilkan <span
                                    class="font-semibold text-slate-900">1–8</span> dari <span
                                    class="font-semibold text-slate-900">248</span> artikel</p>
                            <div class="flex items-center gap-1.5">
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 hover:bg-slate-50"><i
                                        class="fa-solid fa-chevron-left text-xs"></i></button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-600 text-white font-Roboto text-xs font-semibold">1</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 font-Roboto text-xs font-semibold text-slate-600 hover:bg-slate-50">2</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 font-Roboto text-xs font-semibold text-slate-600 hover:bg-slate-50">3</button>
                                <span class="px-1 text-slate-400 text-xs">...</span>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 font-Roboto text-xs font-semibold text-slate-600 hover:bg-slate-50">31</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400 hover:bg-slate-50"><i
                                        class="fa-solid fa-chevron-right text-xs"></i></button>
                            </div>
                        </div>
                    </div>

                </div>
</x-dashboard>
