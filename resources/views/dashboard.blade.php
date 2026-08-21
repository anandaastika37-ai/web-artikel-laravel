<x-dashboard-layout>
    @php
        // ==== Perhitungan tambahan untuk analisis ====
        $avgViewsPerArtikel = $totalArtikel ? round($totalViews / $totalArtikel) : 0;

        $bulanCollection   = collect($articlePerBulan);
        $bulanProduktif    = $bulanCollection->sortByDesc('count')->first();
        $rataArtikelBulan  = $bulanCollection->count() ? round($bulanCollection->avg('count'), 1) : 0;

        $bulanTerakhir     = $bulanCollection->last();
        $bulanSebelumnya   = $bulanCollection->slice(-2, 1)->first();
        $growthPercent     = null;
        if ($bulanTerakhir && $bulanSebelumnya && $bulanSebelumnya['count'] > 0) {
            $growthPercent = round((($bulanTerakhir['count'] - $bulanSebelumnya['count']) / $bulanSebelumnya['count']) * 100);
        }

        $kategoriTerpopuler = collect($kategoriChart)->sortByDesc('persen')->first();
    @endphp

    <!-- ===== Container putih besar: membungkus header + semua elemen ===== -->
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="space-y-6">

            <div>
                <h1 class="font-Open-Sans text-xl font-bold text-slate-900">Statistik</h1>
                <p class="text-sm text-slate-500">Ringkasan performa artikel kamu.</p>
            </div>

            <!-- ===== Stat cards (tiap kartu nuansa biru berbeda) ===== -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="fade-up rounded-2xl bg-blue-700 p-5 text-white shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-Roboto text-xs font-medium text-blue-200">Total Artikel</p>
                            <p class="mt-1.5 font-Roboto text-3xl font-bold text-white">{{ $totalArtikel }}</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <i class="fa-solid fa-file-lines text-lg"></i>
                        </div>
                    </div>
                </div>

                <div class="fade-up rounded-2xl bg-blue-500 p-5 text-white shadow-sm" style="animation-delay:.05s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-Roboto text-xs font-medium text-blue-100">Dipublikasikan</p>
                            <p class="mt-1.5 font-Roboto text-3xl font-bold text-white">{{ $totalPublished }}</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <i class="fa-solid fa-circle-check text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/25">
                            <div class="bar-rise h-full origin-left rounded-full bg-white"
                                style="width:{{ $totalArtikel ? round($totalPublished / $totalArtikel * 100) : 0 }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-blue-100">
                            {{ $totalArtikel ? round($totalPublished / $totalArtikel * 100) : 0 }}% dari total artikel
                        </p>
                    </div>
                </div>

                <div class="fade-up rounded-2xl border border-sky-200 bg-sky-300 p-5 text-slate-900 shadow-sm" style="animation-delay:.1s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-Roboto text-xs font-medium text-slate-700">Draft</p>
                            <p class="mt-1.5 font-Roboto text-3xl font-bold text-slate-900">{{ $totalDraft }}</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/70 text-sky-700">
                            <i class="fa-solid fa-clock text-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-white/60">
                            <div class="bar-rise h-full origin-left rounded-full bg-sky-700"
                                style="width:{{ $totalArtikel ? round($totalDraft / $totalArtikel * 100) : 0 }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-slate-700">
                            {{ $totalArtikel ? round($totalDraft / $totalArtikel * 100) : 0 }}% dari total artikel
                        </p>
                    </div>
                </div>

                <div class="fade-up rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-400 p-5 text-white shadow-sm" style="animation-delay:.15s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-Roboto text-xs font-medium text-blue-100">Total Dilihat</p>
                            <p class="mt-1.5 font-Roboto text-3xl font-bold text-white">{{ number_format($totalViews) }}</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <i class="fa-solid fa-eye text-lg"></i>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-blue-100">
                        Rata-rata {{ number_format($avgViewsPerArtikel) }} dilihat / artikel
                    </p>
                </div>
            </div>

            <!-- ===== Charts ===== -->
            <div class="grid grid-cols-1 gap-3 xl:grid-cols-3">

                <!-- Bar chart -->
                <div class="fade-up rounded-2xl border border-blue-100 bg-blue-50 p-5 sm:p-6 xl:col-span-2" style="animation-delay:.2s">
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h2 class="font-Open-Sans font-bold text-slate-900">Artikel Dibuat</h2>
                            <p class="mt-0.5 text-xs text-slate-500">6 bulan terakhir</p>
                        </div>
                        <span class="rounded-full bg-white px-2.5 py-1 font-Roboto text-[11px] font-semibold text-blue-700">
                            {{ now()->year }}
                        </span>
                    </div>
                    <div class="flex h-64 items-end justify-between gap-3 sm:gap-5">
                        @foreach($articlePerBulan as $bulan)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="font-Roboto text-[11px] font-semibold text-slate-700">{{ $bulan['count'] }}</span>
                                <div class="bar-rise w-full max-w-10 origin-bottom rounded-t-lg bg-gradient-to-t from-blue-400 to-blue-600"
                                    style="height:{{ max(round($bulan['count'] / $maxBulan * 100), 4) }}%"></div>
                                <span class="font-Roboto text-[11px] font-medium text-slate-400">{{ $bulan['label'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Analisis singkat di bawah bar chart -->
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-blue-100 pt-4 text-xs text-slate-500">
                        <span>
                            Rata-rata <span class="font-semibold text-slate-700">{{ $rataArtikelBulan }}</span> artikel / bulan
                            @if($bulanProduktif)
                                &middot; Terbanyak di <span class="font-semibold text-slate-700">{{ $bulanProduktif['label'] }}</span> ({{ $bulanProduktif['count'] }})
                            @endif
                        </span>
                        @if($growthPercent !== null)
                            <span class="inline-flex items-center gap-1 rounded-full bg-white px-2 py-1 font-semibold {{ $growthPercent >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                <i class="fa-solid {{ $growthPercent >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                                {{ $growthPercent >= 0 ? '+' : '' }}{{ $growthPercent }}% vs bulan lalu
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Donut chart -->
                <div class="fade-up rounded-2xl border border-cyan-100 bg-cyan-50 p-5 sm:p-6" style="animation-delay:.25s">
                    <h2 class="mb-1 font-Open-Sans font-bold text-slate-900">Artikel per Kategori</h2>
                    <p class="mb-5 text-xs text-slate-500">Distribusi {{ $totalArtikel }} artikel milik kamu</p>

                    @if($totalArtikel === 0)
                        <p class="py-10 text-center text-sm text-slate-400">Belum ada data.</p>
                    @else
                        <div class="mb-5 flex items-center justify-center">
                            <div class="relative h-44 w-44 rounded-full"
                                style="background: conic-gradient({{ collect($kategoriChart)->map(fn($k) => "{$k['warna']} {$k['start']}deg {$k['end']}deg")->implode(', ') }});">
                                <div class="absolute inset-[15px] flex flex-col items-center justify-center rounded-full bg-white">
                                    <span class="font-Roboto text-2xl font-bold text-slate-900">{{ $totalArtikel }}</span>
                                    <span class="text-[10px] text-slate-400">artikel</span>
                                </div>
                            </div>
                        </div>
                        <ul class="space-y-2.5 text-sm">
                            @foreach($kategoriChart as $k)
                                <li class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full" style="background:{{ $k['warna'] }}"></span>
                                    <span class="flex-1 text-slate-600">{{ ucfirst($k['nama']) }}</span>
                                    <span class="font-Roboto font-semibold text-slate-900">{{ $k['persen'] }}%</span>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Analisis singkat di bawah donut chart -->
                        @if($kategoriTerpopuler)
                            <div class="mt-5 rounded-xl border border-cyan-100 bg-white p-3 text-xs text-slate-600">
                                Kategori <span class="font-semibold text-slate-900">{{ ucfirst($kategoriTerpopuler['nama']) }}</span>
                                paling mendominasi dengan <span class="font-semibold text-slate-900">{{ $kategoriTerpopuler['persen'] }}%</span> dari total artikel.
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- ===== Analisis Performa (tiap kartu nuansa biru berbeda) ===== -->
            <div>
                <div class="mb-4">
                    <h2 class="font-Open-Sans text-lg font-bold text-slate-900">Analisis Performa</h2>
                    <p class="text-sm text-slate-500">Insight cepat dari data artikel kamu.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="fade-up rounded-2xl bg-cyan-600 p-5 text-white shadow-sm" style="animation-delay:.3s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-Roboto text-xs font-medium text-cyan-100">Bulan Paling Produktif</p>
                                <p class="mt-1.5 font-Roboto text-xl font-bold text-white">{{ $bulanProduktif['label'] ?? '-' }}</p>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                                <i class="fa-solid fa-calendar-check text-lg"></i>
                            </div>
                        </div>
                        <p class="mt-4 text-xs text-cyan-100">{{ $bulanProduktif['count'] ?? 0 }} artikel dibuat</p>
                    </div>

                    <div class="fade-up rounded-2xl bg-blue-600 p-5 text-white shadow-sm" style="animation-delay:.35s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-Roboto text-xs font-medium text-blue-100">Rata-rata Dilihat</p>
                                <p class="mt-1.5 font-Roboto text-xl font-bold text-white">{{ number_format($avgViewsPerArtikel) }}</p>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                                <i class="fa-solid fa-chart-line text-lg"></i>
                            </div>
                        </div>
                        <p class="mt-4 text-xs text-blue-100">per artikel</p>
                    </div>

                    <div class="fade-up rounded-2xl border border-blue-200 bg-blue-300 p-5 text-slate-900 shadow-sm" style="animation-delay:.4s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-Roboto text-xs font-medium text-slate-700">Kategori Terpopuler</p>
                                <p class="mt-1.5 font-Roboto text-xl font-bold text-slate-900">{{ $kategoriTerpopuler ? ucfirst($kategoriTerpopuler['nama']) : '-' }}</p>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/70 text-blue-700">
                                <i class="fa-solid fa-tags text-lg"></i>
                            </div>
                        </div>
                        <p class="mt-4 text-xs text-slate-700">{{ $kategoriTerpopuler['persen'] ?? 0 }}% dari total artikel</p>
                    </div>

                    <div class="fade-up rounded-2xl bg-gradient-to-br from-blue-700 to-sky-400 p-5 text-white shadow-sm" style="animation-delay:.45s">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-Roboto text-xs font-medium text-blue-100">Pertumbuhan Bulanan</p>
                                <p class="mt-1.5 font-Roboto text-xl font-bold {{ $growthPercent === null ? 'text-white' : ($growthPercent >= 0 ? 'text-emerald-300' : 'text-rose-300') }}">
                                    {{ $growthPercent === null ? '-' : ($growthPercent >= 0 ? '+' : '') . $growthPercent . '%' }}
                                </p>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                                <i class="fa-solid {{ $growthPercent !== null && $growthPercent < 0 ? 'fa-arrow-trend-down' : 'fa-arrow-trend-up' }} text-lg"></i>
                            </div>
                        </div>
                        <p class="mt-4 text-xs text-blue-100">dibanding bulan sebelumnya</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-dashboard-layout>
