<x-Layout x-data="{ width : window.innerWidth }" @resize.window="width = window.innerWidth">

    <template x-if="width >= 765">
        <x-Navcategory></x-Navcategory>
    </template>

    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-blue-700 px-6 pt-16 pb-16 md:pt-24 md:pb-24">
        <div class="absolute -top-20 -right-16 w-72 h-72 rounded-full bg-blue-600/40 blur-3xl"></div>
        <div class="absolute -bottom-16 -left-10 w-56 h-56 rounded-full bg-blue-500/30 blur-3xl"></div>

        <div class="relative max-w-2xl mx-auto text-center">
            <span class="inline-block bg-white/10 text-white font-Roboto font-semibold text-xs tracking-wide uppercase py-1 px-3 rounded-md mb-4">
                Wawasan &mdash; Bacaan Harian
            </span>
            <h1 class="font-Open-Sans font-bold text-3xl md:text-5xl text-white leading-tight mb-4">
                Cerita, Ide, dan Wawasan <br class="hidden md:block"> dari Berbagai Sudut Pandang
            </h1>
            <p class="font-Open-Sans text-blue-100 text-sm md:text-base mb-8">
                Kumpulan artikel pilihan seputar gaya hidup, teknologi, dan inspirasi sehari-hari.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="/foryou" class="w-full sm:w-auto bg-white hover:bg-gray-100 transition-colors duration-300 text-blue-700 font-Roboto font-semibold text-sm rounded-md px-6 py-2.5 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Untuk Kamu
                </a>
                <a href="/artikel/create" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 border border-white/30 transition-colors duration-300 text-white font-Roboto font-semibold text-sm rounded-md px-6 py-2.5 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-pen-nib"></i> Tulis Artikel
                </a>
            </div>
        </div>
    </section>

    {{-- ================= KATEGORI PILIHAN ================= --}}
    <section class="px-4 mt-8 md:mt-12">
        <div class="max-w-3xl mx-auto overflow-x-auto">
            <ul class="flex flex-nowrap md:flex-wrap md:justify-center items-center bg-blue-700 text-white font-Roboto font-semibold text-sm rounded-md w-max md:w-auto mx-auto">
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">News</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Technology</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Sports</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Entertainment</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Gaming</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Education</li>
                <li class="hover:bg-blue-600 py-1 px-5 cursor-pointer ease-in-out transition-all duration-300">Lifestyle</li>
            </ul>
        </div>
    </section>

    {{-- ================= ARTIKEL TERBARU ================= --}}
    <section class="px-4 mt-14 md:mt-20">
        <div class="flex items-center justify-between max-w-6xl mx-auto mb-6">
            <h2 class="font-Open-Sans font-bold text-xl md:text-2xl text-gray-800">Artikel Terbaru</h2>
            <a href="/artikel" class="font-Roboto font-semibold text-sm text-blue-700 hover:text-blue-800 flex items-center gap-1">
                Lihat Semua <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        {{-- $articles idealnya dikirim dari controller, contoh dummy disiapkan bila belum ada --}}
        @php
            $articles = $articles ?? [
                ['category' => 'Teknologi', 'title' => 'Tren Kecerdasan Buatan yang Akan Populer Tahun Ini', 'autor' => 'Rian Saputra', 'body' => 'Kecerdasan buatan terus berkembang pesat dan mengubah cara kita bekerja, belajar, dan berkomunikasi setiap harinya.', 'created_at' => now()->subDays(2)],
                ['category' => 'Gaya Hidup', 'title' => 'Membangun Rutinitas Pagi yang Lebih Produktif', 'autor' => 'Nadia Putri', 'body' => 'Rutinitas pagi yang baik dapat menentukan bagaimana keseluruhan hari kamu akan berjalan, mulai dari energi hingga fokus.', 'created_at' => now()->subDays(4)],
                ['category' => 'Perjalanan', 'title' => '5 Destinasi Tersembunyi di Bali yang Wajib Dikunjungi', 'autor' => 'Made Wirawan', 'body' => 'Selain pantai dan sawah terasering, Bali masih menyimpan banyak tempat tenang yang jarang diketahui wisatawan.', 'created_at' => now()->subDays(6)],
            ];
        @endphp

        <div class="flex flex-wrap items-stretch justify-center gap-5 max-w-6xl mx-auto">
            @foreach ($articles as $article)
                <a href="/detail" class="w-full sm:w-[45%] md:w-[30%]">
                    <div class="card-artikel h-full bg-white border cursor-pointer border-gray-200 rounded-md hover:border-gray-300 hover:shadow ease-in-out transition-all duration-500 hover:-translate-y-0.5">
                        <div class="img-artikel relative">
                            <img src="{{ asset('img/download (2).jpg') }}" alt="thumbnail artikel" class="w-full h-56 sm:h-64 md:h-80 object-cover rounded-t-md">
                            <span class="absolute top-0 bg-blue-700 rounded-md font-Roboto font-bold text-sm text-white py-1 px-3 m-1">{{ $article['category'] }}</span>
                        </div>
                        <div class="info-artikel p-4">
                            <h3 class="font-Open-Sans text-2xl mb-2 h-15 overflow-hidden font-bold text-gray-800">{{ $article['title'] }}</h3>
                            <span class="text-gray-600 font-Open-Sans font-semibold text-sm"><i class="fa-solid fa-feather-pointed"></i> {{ $article['autor'] }}</span>
                            <p class="text-gray-500 mt-1 h-18 overflow-hidden">{{ Str::limit($article['body'], 150) }}</p>
                            <div class="autor flex items-center justify-between mt-3">
                                <span class="text-gray-500 font-normal text-xs">{{ $article['created_at']->translatedFormat('d F Y') }}</span>
                                <div x-data="{ like : false, save : false }" class="btn-artikel text-xl text-gray-700 flex gap-1.5">
                                    <span class="font-Roboto text-sm flex items-center gap-0.5">3
                                        <span class="hover:text-pink-800 text-xl" @click.prevent="like = !like">
                                            <i :class="like ? 'fa-solid text-pink-800' : 'fa-regular'" class="fa-heart"></i>
                                        </span>
                                    </span>
                                    <span class="font-Roboto text-sm flex items-center gap-0.5">10
                                        <span class="hover:text-yellow-600 text-xl" @click.prevent="save = !save">
                                            <i :class="save ? 'fa-solid text-yellow-600' : 'fa-regular'" class="fa-bookmark"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= NEWSLETTER ================= --}}
    <section class="px-4 mt-16 md:mt-24 mb-20">
        <div x-data="{ email : '', sent : false }" class="max-w-2xl mx-auto text-center bg-gray-50 border border-gray-200 rounded-md py-10 px-6">
            <i class="fa-solid fa-envelope-open-text text-blue-700 text-3xl mb-3"></i>
            <h3 class="font-Open-Sans font-bold text-xl text-gray-800 mb-2">Jangan Lewatkan Artikel Terbaru</h3>
            <p class="font-Open-Sans text-gray-500 text-sm mb-6">Daftarkan email kamu, kami kirimkan artikel pilihan setiap minggu.</p>

            <template x-if="!sent">
                <form @submit.prevent="sent = true" class="flex flex-col sm:flex-row items-center justify-center gap-2 max-w-md mx-auto">
                    <input x-model="email" type="email" required placeholder="Alamat email kamu"
                        class="w-full font-Open-Sans text-sm text-gray-700 border border-gray-200 rounded-md outline-none py-2.5 px-4">
                    <button type="submit" class="w-full sm:w-auto bg-blue-700 hover:bg-blue-800 transition-colors duration-300 text-white font-Roboto font-semibold text-sm rounded-md py-2.5 px-6 whitespace-nowrap">
                        Berlangganan
                    </button>
                </form>
            </template>
            <template x-if="sent">
                <p class="font-Roboto font-semibold text-sm text-blue-700"><i class="fa-solid fa-circle-check"></i> Terima kasih! Email kamu sudah terdaftar.</p>
            </template>
        </div>
    </section>

</x-Layout>
