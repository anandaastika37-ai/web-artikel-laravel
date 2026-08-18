<x-Layout>
    <div class="flex min-h-screen mt-18" x-data>
        <!-- Mobile backdrop -->
        <div id="backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>
        <x-Sidebar></x-Sidebar>
        <!-- ===================== MAIN CONTENT ===================== -->
        <main class="flex-1 min-w-0 ml-50">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 py-6 sm:py-8">

                <!-- Header -->
                <div class="flex items-start gap-4 mb-8 fade-up">
                    <button id="openSidebar"
                        class="lg:hidden mt-1 w-9 h-9 shrink-0 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>
                    <div class="min-w-0 flex-1">
                        <p class="font-Roboto text-xs font-semibold uppercase tracking-wide text-blue-600">Dashboard</p>
                        <h1 class="mt-1 font-Open-Sans text-2xl sm:text-[26px] font-bold text-slate-900">My Dashboard
                        </h1>
                        <p class="text-sm text-slate-500 mt-1">Kelola, perbarui, dan pantau performa artikel milik Anda
                            sendiri.</p>
                    </div>
                </div>

                <div x-show="$store.nav.tab === 'statistik'">
                    <!-- ===== Stat cards ===== -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

                        <!-- Total Artikel -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-Roboto text-xs font-medium text-slate-500">Total Artikel</p>
                                    <p class="font-Roboto text-3xl font-bold text-slate-900 mt-1.5">248</p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <i class="fa-solid fa-file-lines text-lg"></i>
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <span
                                    class="inline-flex items-center gap-1 font-Roboto text-xs font-semibold text-emerald-600">
                                    <i class="fa-solid fa-arrow-trend-up text-xs"></i> +12 bulan ini
                                </span>
                                <svg viewBox="0 0 100 30" class="w-16 h-6 text-blue-400" fill="none">
                                    <polyline points="0,24 15,20 30,22 45,14 60,16 75,6 100,2" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <!-- Published -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5"
                            style="animation-delay:.05s">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-Roboto text-xs font-medium text-slate-500">Dipublikasikan</p>
                                    <p class="font-Roboto text-3xl font-bold text-slate-900 mt-1.5">186</p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                    <i class="fa-solid fa-circle-check text-lg"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full origin-left bar-rise"
                                        style="width:75%"></div>
                                </div>
                                <p class="text-xs text-slate-500 mt-2">75% dari total artikel</p>
                            </div>
                        </div>

                        <!-- Draft -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5"
                            style="animation-delay:.1s">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-Roboto text-xs font-medium text-slate-500">Draft</p>
                                    <p class="font-Roboto text-3xl font-bold text-slate-900 mt-1.5">42</p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                    <i class="fa-solid fa-clock text-lg"></i>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-500 rounded-full origin-left bar-rise"
                                        style="width:17%"></div>
                                </div>
                                <p class="text-xs text-slate-500 mt-2">17% dari total artikel</p>
                            </div>
                        </div>

                        <!-- Views -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5"
                            style="animation-delay:.15s">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-Roboto text-xs font-medium text-slate-500">Total Dilihat</p>
                                    <p class="font-Roboto text-3xl font-bold text-slate-900 mt-1.5">128,4K</p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                                    <i class="fa-solid fa-eye text-lg"></i>
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <span
                                    class="inline-flex items-center gap-1 font-Roboto text-xs font-semibold text-emerald-600">
                                    <i class="fa-solid fa-arrow-trend-up text-xs"></i> +8,2% bulan lalu
                                </span>
                                <svg viewBox="0 0 100 30" class="w-16 h-6 text-sky-400" fill="none">
                                    <polyline points="0,10 15,18 30,12 45,20 60,8 75,14 100,3" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- ===== Charts ===== -->
                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

                        <!-- Bar chart -->
                        <div class="fade-up xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="font-Open-Sans font-bold text-slate-900">Performa Artikel</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Total dilihat per bulan · 6 bulan terakhir
                                    </p>
                                </div>
                                <span
                                    class="font-Roboto text-[11px] font-semibold bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">2026</span>
                            </div>
                            <div class="flex items-end justify-between gap-3 sm:gap-5 h-44">
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-200 to-blue-300 bar-rise origin-bottom"
                                        style="height:47%"></div>
                                    <span class="font-Roboto text-[11px] text-slate-400 font-medium">Mar</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-300 to-blue-400 bar-rise origin-bottom"
                                        style="height:60%; animation-delay:.05s"></div>
                                    <span class="font-Roboto text-[11px] text-slate-400 font-medium">Apr</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-300 to-blue-400 bar-rise origin-bottom"
                                        style="height:53%; animation-delay:.1s"></div>
                                    <span class="font-Roboto text-[11px] text-slate-400 font-medium">Mei</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-400 to-blue-500 bar-rise origin-bottom"
                                        style="height:73%; animation-delay:.15s"></div>
                                    <span class="font-Roboto text-[11px] text-slate-400 font-medium">Jun</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-400 to-blue-500 bar-rise origin-bottom"
                                        style="height:63%; animation-delay:.2s"></div>
                                    <span class="font-Roboto text-[11px] text-slate-400 font-medium">Jul</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end relative">
                                    <span class="font-Roboto text-[11px] font-bold text-blue-700">25K</span>
                                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-blue-600 to-blue-500 bar-rise origin-bottom"
                                        style="height:83%; animation-delay:.25s"></div>
                                    <span class="font-Roboto text-[11px] text-slate-900 font-semibold">Ags</span>
                                </div>
                            </div>
                        </div>

                        <!-- Donut chart -->
                        <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5 sm:p-6"
                            style="animation-delay:.05s">
                            <h2 class="font-Open-Sans font-bold text-slate-900 mb-1">Artikel per Kategori</h2>
                            <p class="text-xs text-slate-500 mb-5">Distribusi 248 artikel milik Anda</p>
                            <div class="flex items-center justify-center mb-5">
                                <div class="relative w-36 h-36 rounded-full donut">
                                    <div
                                        class="absolute inset-[13px] rounded-full bg-white flex flex-col items-center justify-center">
                                        <span class="font-Roboto font-bold text-xl text-slate-900">248</span>
                                        <span class="text-[10px] text-slate-400">artikel</span>
                                    </div>
                                </div>
                            </div>
                            <ul class="space-y-2.5 text-sm">
                                <li class="flex items-center gap-2"><span
                                        class="w-2.5 h-2.5 rounded-full bg-[#1d4ed8]"></span><span
                                        class="flex-1 text-slate-600">Teknologi</span><span
                                        class="font-Roboto font-semibold text-slate-900">32%</span></li>
                                <li class="flex items-center gap-2"><span
                                        class="w-2.5 h-2.5 rounded-full bg-[#2563eb]"></span><span
                                        class="flex-1 text-slate-600">Bisnis</span><span
                                        class="font-Roboto font-semibold text-slate-900">24%</span></li>
                                <li class="flex items-center gap-2"><span
                                        class="w-2.5 h-2.5 rounded-full bg-[#3b82f6]"></span><span
                                        class="flex-1 text-slate-600">Lifestyle</span><span
                                        class="font-Roboto font-semibold text-slate-900">18%</span></li>
                                <li class="flex items-center gap-2"><span
                                        class="w-2.5 h-2.5 rounded-full bg-[#60a5fa]"></span><span
                                        class="flex-1 text-slate-600">Kesehatan</span><span
                                        class="font-Roboto font-semibold text-slate-900">14%</span></li>
                                <li class="flex items-center gap-2"><span
                                        class="w-2.5 h-2.5 rounded-full bg-[#93c5fd]"></span><span
                                        class="flex-1 text-slate-600">Tutorial</span><span
                                        class="font-Roboto font-semibold text-slate-900">12%</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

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

                            <div class="card-item group bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg hover:shadow-slate-200/70 hover:-translate-y-1 hover:border-blue-200 transition-all duration-200"
                                data-category="lifestyle" data-title="10 tips produktivitas kerja dari rumah">
                                <div
                                    class="card-thumb relative h-36 bg-gradient-to-br from-blue-100 via-blue-50 to-blue-100 overflow-hidden">
                                    <div class="absolute inset-0 flex items-center justify-center text-blue-300"><i
                                            class="fa-solid fa-image text-3xl"></i></div>
                                    <span
                                        class="absolute top-3 left-3 font-Roboto text-[11px] font-semibold bg-white/90 backdrop-blur text-blue-700 px-2.5 py-1 rounded-full shadow-sm">Lifestyle</span>
                                    <input type="checkbox"
                                        class="row-check accent-blue rounded w-4 h-4 absolute top-3.5 right-3.5 shadow">
                                </div>
                                <div class="p-4">
                                    <h3
                                        class="font-Open-Sans font-bold text-slate-900 leading-snug line-clamp-2 min-h-[2.6rem]">
                                        10 Tips Produktivitas Kerja dari Rumah</h3>
                                    <span
                                        class="inline-flex items-center gap-1.5 font-Roboto text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full mt-2.5"><i
                                            class="fa-solid fa-circle-check text-[10px]"></i> Sudah
                                        Dipublikasikan</span>
                                    <div class="mt-2 flex items-center gap-3 text-xs text-slate-500">
                                        <span class="flex items-center gap-1.5"><i
                                                class="fa-regular fa-calendar text-[11px]"></i> 14 Ags 2026</span>
                                        <span class="flex items-center gap-1.5"><i
                                                class="fa-solid fa-heart text-[11px] text-pink-500"></i> 128</span>
                                    </div>
                                </div>
                                <div class="flex gap-2 border-slate-100 p-4">
                                    <button
                                        class="flex-4 flex cursor-pointer items-center justify-center gap-2 py-3 bg-emerald-600 text-white rounded-md  hover:bg-emerald-400 transition-colors font-Open-Sans text-xs font-semibold"
                                        title="Publikasikan">
                                        <i class="fa-solid fa-paper-plane text-sm"></i> Publikasikan
                                    </button>
                                    <button
                                        class="flex-1 flex items-center cursor-pointer justify-center gap-2 py-3 bg-blue-100 text-blue-800 rounded-md hover:text-blue-600 hover:bg-blue-200 transition-colors font-Open-Sans text-xs font-semibold border border-blue-200"
                                        title="Edit">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </button>
                                    <button
                                        class="btn-delete flex-1 flex cursor-pointer items-center justify-center gap-2 py-3 bg-red-100 text-red-800 rounded-md hover:text-red-600 hover:bg-red-200 transition-colors font-Open-Sans text-xs font-semibold border border-red-200"
                                        title="Hapus" data-title="10 Tips Produktivitas Kerja dari Rumah">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>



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
                <div x-show="$store.nav.tab === 'readlater'" x-data="{ savedCount: 3 }">
                    <div class="fade-up bg-white rounded-2xl border border-slate-200 overflow-hidden">

                        <!-- Toolbar -->
                        <div class="flex flex-col lg:flex-row lg:items-center gap-3 p-5 border-b border-slate-100">
                            <div>
                                <h2 class="font-Open-Sans font-bold text-slate-900">Read Later</h2>
                                <p class="text-xs text-slate-500 mt-0.5"><span x-text="savedCount"></span> artikel
                                    tersimpan untuk dibaca nanti</p>
                            </div>
                            <div class="flex flex-1 flex-col sm:flex-row gap-2.5 lg:justify-end">
                                <div class="relative flex-1 max-w-xs">
                                    <i
                                        class="fa-solid fa-magnifying-glass text-sm absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" placeholder="Cari artikel tersimpan..."
                                        class="w-full h-10 pl-9 pr-3 rounded-lg border border-slate-200 font-Open-Sans text-sm placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                </div>
                            </div>
                        </div>

                        <!-- Card grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 p-5">

                            <!-- Card 1 -->
                            <div x-data="{ saved: true }" x-show="saved"
                                class="card-item group bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg hover:shadow-slate-200/70 hover:-translate-y-1 hover:border-blue-200 transition-all duration-200"
                                data-category="teknologi">
                                <div
                                    class="card-thumb relative h-36 bg-gradient-to-br from-blue-100 via-blue-50 to-blue-100 overflow-hidden">
                                    <div class="absolute inset-0 flex items-center justify-center text-blue-300"><i
                                            class="fa-solid fa-image text-3xl"></i></div>
                                    <span
                                        class="absolute top-3 left-3 font-Roboto text-[11px] font-semibold bg-white/90 backdrop-blur text-blue-700 px-2.5 py-1 rounded-full shadow-sm">Teknologi</span>
                                    <button @click="saved = false; savedCount--"
                                        class="absolute top-3.5 right-3.5 w-7 h-7 flex items-center justify-center rounded-full bg-white/90 backdrop-blur text-blue-600 hover:bg-red-50 hover:text-red-600 shadow transition"
                                        title="Hapus dari Read Later">
                                        <i class="fa-solid fa-bookmark text-sm"></i>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h3
                                        class="font-Open-Sans font-bold text-slate-900 leading-snug line-clamp-2 min-h-[2.6rem]">
                                        Panduan Lengkap Belajar Alpine.js untuk Pemula</h3>
                                    <p class="text-xs text-slate-500 mt-1.5">oleh <span
                                            class="font-medium text-slate-700">Dimas Prasetyo</span></p>
                                    <div class="mt-2.5 flex items-center gap-3 text-xs text-slate-500">
                                        <span class="flex items-center gap-1.5"><i
                                                class="fa-regular fa-clock text-[11px]"></i> 6 menit baca</span>
                                        <span class="flex items-center gap-1.5"><i
                                                class="fa-regular fa-bookmark text-[11px] text-blue-500"></i> Disimpan
                                            2 hari lalu</span>
                                    </div>
                                </div>
                                <div class="flex gap-2 border-t border-slate-100 p-4">
                                    <button
                                        class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition-colors font-Open-Sans text-xs font-semibold">
                                        <i class="fa-solid fa-book-open text-sm"></i> Baca Sekarang
                                    </button>
                                    <button @click="saved = false; savedCount--"
                                        class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-red-100 text-red-800 rounded-md hover:text-red-600 hover:bg-red-200 transition-colors font-Open-Sans text-xs font-semibold border border-red-200">
                                        <i class="fa-solid fa-trash text-sm"></i> Hapus
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Empty state -->
                        <p x-show="savedCount === 0" class="text-center text-sm text-slate-400 py-12">Belum ada
                            artikel yang disimpan. Klik ikon bookmark pada artikel untuk membaca nanti.</p>

                        <!-- Footer count -->
                        <p x-show="savedCount > 0" class="text-center text-xs text-slate-400 pb-5">Menampilkan semua
                            <span x-text="savedCount"></span> artikel tersimpan
                        </p>
                    </div>
                </div>
                <div x-show="$store.nav.tab === 'profile'" x-data="{
                    name: 'Dimas Prasetyo',
                    email: 'dimas.prasetyo@email.com',
                    bio: 'Penulis konten teknologi & tutorial pemrograman. Suka ngoprek framework baru dan berbagi lewat tulisan.',
                    website: 'https://dimasprasetyo.dev',
                    avatarPreview: null,
                    editMode: false,
                    saving: false,
                    savedToast: false,
                    draft: {},
                    avatarSrc() {
                        return this.editMode ? this.draft.avatarPreview : this.avatarPreview
                    },
                    startEdit() {
                        this.draft = {
                            name: this.name,
                            email: this.email,
                            bio: this.bio,
                            website: this.website,
                            avatarPreview: this.avatarPreview
                        }
                        this.editMode = true
                    },
                    cancelEdit() {
                        this.editMode = false
                    },
                    onAvatarChange(e) {
                        const file = e.target.files[0]
                        if (!file) return
                        const reader = new FileReader()
                        reader.onload = () => { this.draft.avatarPreview = reader.result }
                        reader.readAsDataURL(file)
                    },
                    saveProfile() {
                        this.saving = true
                        setTimeout(() => {
                            this.name = this.draft.name
                            this.email = this.draft.email
                            this.bio = this.draft.bio
                            this.website = this.draft.website
                            this.avatarPreview = this.draft.avatarPreview
                            this.saving = false
                            this.editMode = false
                            this.savedToast = true
                            setTimeout(() => this.savedToast = false, 2500)
                        }, 800)
                    }
                }">

                    <!-- Header / cover -->
                    <div class="fade-up bg-white rounded-2xl border border-slate-200 overflow-hidden mb-6">
                        <div class="h-28 sm:h-36 bg-gradient-to-r from-blue-500 to-blue-700"></div>
                        <div class="px-5 sm:px-8 pb-6">
                            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 -mt-12">
                                <div class="flex items-end gap-4">
                                    <div class="relative shrink-0">
                                        <div
                                            class="w-24 h-24 rounded-2xl ring-4 ring-white bg-slate-100 overflow-hidden flex items-center justify-center text-slate-400">
                                            <template x-if="avatarSrc()">
                                                <img :src="avatarSrc()" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!avatarSrc()">
                                                <i class="fa-solid fa-user text-3xl"></i>
                                            </template>
                                        </div>
                                        <label x-show="editMode" x-transition.scale.duration.150ms
                                            class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center cursor-pointer hover:bg-blue-500 transition shadow ring-2 ring-white"
                                            title="Ganti foto">
                                            <i class="fa-solid fa-camera text-xs"></i>
                                            <input type="file" accept="image/*" class="hidden"
                                                @change="onAvatarChange">
                                        </label>
                                    </div>
                                    <div class="pb-1">
                                        <h2 class="font-Open-Sans text-lg font-bold text-slate-900" x-text="name">
                                        </h2>
                                        <p class="text-sm text-slate-500" x-text="email"></p>
                                    </div>
                                </div>
                                <span
                                    class="font-Roboto text-[11px] font-semibold bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full w-fit inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-badge-check text-[11px]"></i>
                                    Penulis Terverifikasi</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                        <!-- Left column -->
                        <div class="xl:col-span-1 space-y-4">

                            <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5">
                                <h3 class="font-Open-Sans font-bold text-slate-900 mb-4">Ringkasan Akun</h3>
                                <ul class="space-y-3 text-sm">
                                    <li class="flex items-center justify-between">
                                        <span class="text-slate-500">Total artikel</span>
                                        <span class="font-Roboto font-semibold text-slate-900">248</span>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <span class="text-slate-500">Total dilihat</span>
                                        <span class="font-Roboto font-semibold text-slate-900">128,4K</span>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <span class="text-slate-500">Bergabung sejak</span>
                                        <span class="font-Roboto font-semibold text-slate-900">Jan 2024</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5">
                                <h3 class="font-Open-Sans font-bold text-slate-900 mb-1">Keamanan</h3>
                                <p class="text-xs text-slate-500 mb-4">Kelola password dan akses akun Anda.</p>
                                <button
                                    class="w-full flex items-center justify-center gap-2 h-10 rounded-lg border border-slate-200 font-Open-Sans text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-key text-sm"></i> Ganti Password
                                </button>
                            </div>
                        </div>

                        <!-- Right column: profile detail / edit -->
                        <div class="xl:col-span-2">
                            <div class="fade-up bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">

                                <div class="flex items-start justify-between gap-4 mb-5">
                                    <div>
                                        <h3 class="font-Open-Sans font-bold text-slate-900"
                                            x-text="editMode ? 'Edit Profil' : 'Profil'"></h3>
                                        <p class="text-xs text-slate-500 mt-1"
                                            x-text="editMode ? 'Ubah data di bawah, lalu simpan untuk memperbarui.' : 'Informasi ini akan tampil di halaman publik artikel Anda.'">
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span x-show="savedToast" x-transition
                                            class="inline-flex items-center gap-1.5 text-xs font-Open-Sans font-medium text-emerald-600">
                                            <i class="fa-solid fa-circle-check text-xs"></i> Tersimpan
                                        </span>
                                        <button type="button" x-show="!editMode" @click="startEdit"
                                            class="h-9 px-4 rounded-lg border border-slate-200 font-Open-Sans text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition flex items-center gap-2">
                                            <i class="fa-solid fa-pen text-[11px]"></i> Edit Profil
                                        </button>
                                    </div>
                                </div>

                                <!-- VIEW MODE: read-only, tidak ada field yang bisa diubah di sini -->
                                <dl x-show="!editMode" x-transition.opacity.duration.150ms
                                    class="divide-y divide-slate-100">
                                    <div class="py-3 first:pt-0">
                                        <dt class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                            <i class="fa-solid fa-user w-3.5 text-slate-400"></i> Nama Lengkap
                                        </dt>
                                        <dd class="font-Open-Sans text-sm text-slate-900" x-text="name"></dd>
                                    </div>
                                    <div class="py-3">
                                        <dt class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                            <i class="fa-solid fa-envelope w-3.5 text-slate-400"></i> Email
                                        </dt>
                                        <dd class="font-Open-Sans text-sm text-slate-900" x-text="email"></dd>
                                    </div>
                                    <div class="py-3">
                                        <dt class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                            <i class="fa-solid fa-globe w-3.5 text-slate-400"></i> Website
                                        </dt>
                                        <dd class="font-Open-Sans text-sm">
                                            <a :href="website" target="_blank" rel="noopener"
                                                class="text-blue-600 hover:underline break-all" x-text="website"></a>
                                        </dd>
                                    </div>
                                    <div class="py-3 last:pb-0">
                                        <dt class="flex items-center gap-2 text-xs font-Roboto font-medium text-slate-500 mb-1">
                                            <i class="fa-solid fa-align-left w-3.5 text-slate-400"></i> Bio
                                        </dt>
                                        <dd class="font-Open-Sans text-sm text-slate-700 leading-relaxed whitespace-pre-line"
                                            x-text="bio"></dd>
                                    </div>
                                </dl>

                                <!-- EDIT MODE: input baru muncul setelah tombol "Edit Profil" diklik -->
                                <form x-show="editMode" x-transition.opacity.duration.150ms
                                    @submit.prevent="saveProfile" class="space-y-4">
                                    <div>
                                        <label class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Nama
                                            Lengkap</label>
                                        <input type="text" x-model="draft.name"
                                            class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    </div>
                                    <div>
                                        <label
                                            class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Email</label>
                                        <input type="email" x-model="draft.email"
                                            class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    </div>
                                    <div>
                                        <label
                                            class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Website</label>
                                        <input type="url" x-model="draft.website"
                                            class="w-full h-10 px-3 rounded-lg border border-slate-200 font-Open-Sans text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                    </div>
                                    <div>
                                        <label
                                            class="block font-Roboto text-xs font-medium text-slate-600 mb-1.5">Bio</label>
                                        <textarea x-model="draft.bio" rows="4" maxlength="200"
                                            class="w-full px-3 py-2.5 rounded-lg border border-slate-200 font-Open-Sans text-sm resize-none focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"></textarea>
                                        <p class="text-[11px] text-slate-400 mt-1 text-right"><span
                                                x-text="(draft.bio || '').length"></span>/200</p>
                                    </div>

                                    <div class="flex items-center gap-3 pt-2">
                                        <button type="submit" :disabled="saving"
                                            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-500 disabled:opacity-60 disabled:cursor-not-allowed text-white font-Open-Sans text-sm font-semibold transition flex items-center gap-2">
                                            <i class="fa-solid fa-circle-notch fa-spin text-sm" x-show="saving"></i>
                                            <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                                        </button>
                                        <button type="button" :disabled="saving" @click="cancelEdit"
                                            class="h-10 px-5 rounded-lg border border-slate-200 disabled:opacity-60 disabled:cursor-not-allowed text-slate-600 font-Open-Sans text-sm font-semibold hover:bg-slate-50 transition">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <p class="text-center text-xs text-slate-400 mt-6">Halaman ini hanya menampilkan artikel milik Anda &mdash; berbeda dari halaman jelajah artikel publik</p> --}}
            </div>
        </main>
    </div>

    <!-- ===================== DELETE MODAL ===================== -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[60] items-center justify-center p-4">
        <div id="modalBackdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 fade-up">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-trash text-lg"></i>
            </div>
            <h3 class="font-Open-Sans font-bold text-lg text-slate-900">Hapus artikel ini?</h3>
            <p class="text-sm text-slate-500 mt-1.5">Tindakan ini tidak bisa dibatalkan. Artikel <span
                    id="modalArticleTitle" class="font-semibold text-slate-900">ini</span> akan dihapus secara
                permanen.</p>
            <div class="flex gap-3 mt-6">
                <button id="cancelDelete"
                    class="flex-1 h-11 rounded-lg border border-slate-200 font-Open-Sans text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</button>
                <button id="confirmDelete"
                    class="flex-1 h-11 rounded-lg bg-red-600 hover:bg-red-700 text-white font-Open-Sans text-sm font-semibold transition">Ya,
                    Hapus</button>
            </div>
        </div>
    </div>

</x-Layout>
