<x-dashboard>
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
</x-dashboard>
