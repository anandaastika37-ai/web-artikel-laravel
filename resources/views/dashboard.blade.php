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
