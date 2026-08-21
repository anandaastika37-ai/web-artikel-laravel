<x-Dashboard-Layout>
    <div x-data="{ savedCount: 3 }">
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
</x-Dashboard-Layout>
