<x-layout>
    <div class="flex min-h-screen" x-data>
        <!-- Mobile backdrop -->
        <div id="backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

        <!-- Mobile topbar (tombol buka sidebar) -->
        <div class="fixed inset-x-0 top-17 md:top-18 z-30 flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-2.5 lg:hidden">
            <button id="openSidebar" type="button"
                class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 font-Open-Sans text-sm font-semibold text-slate-700 active:scale-95 transition">
                <i class="fa-solid fa-bars text-xs"></i> Menu
            </button>
        </div>

        <x-sidebar></x-sidebar>

        <main class="flex-1 min-w-0 lg:ml-50 pt-28 lg:pt-16">
            <div class="max-w-[1400px] mx-auto px-5 sm:px-8 py-6 sm:py-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Delete modal (satu-satunya salinan — dipakai oleh semua halaman dashboard lewat slot di atas) -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[60] items-center justify-center p-4">
        <div id="modalBackdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 fade-up">
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                <i class="fa-solid fa-trash text-lg"></i>
            </div>
            <h3 class="font-open-sans font-bold text-lg text-slate-900">Hapus artikel ini?</h3>
            <p class="text-sm text-slate-500 mt-1.5">Tindakan ini tidak bisa dibatalkan. Artikel
                <span id="modalArticleTitle" class="font-semibold text-slate-900">ini</span> akan dihapus secara
                permanen.
            </p>
            <div class="flex gap-3 mt-6">
                <button id="cancelDelete"
                    class="flex-1 h-11 rounded-lg border border-slate-200 font-open-sans text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Batal</button>
                <button id="confirmDelete"
                    class="flex-1 h-11 rounded-lg bg-red-600 hover:bg-red-700 text-white font-open-sans text-sm font-semibold transition disabled:opacity-60 disabled:cursor-not-allowed">Ya,
                    Hapus</button>
            </div>
        </div>
    </div>
</x-layout>
