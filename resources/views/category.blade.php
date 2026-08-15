<x-Layout>
    <div class="" x-data="{ width : window.innerWidth }"  @resize.window="width = window.innerWidth">
        <template  x-if="width >= 765">
            <x-Navcategory></x-Navcategory>
        </template>
    </div>
        <div class=" flex flex-wrap items-center justify-center gap-2 mt-20 md:mt-30">
        @foreach ($articles as $article)
        <a href="/detail">
            <div class="card-artikel w-[30%] h-auto bg-white border cursor-pointer border-gray-200 rounded-md hover:border-gray-300 hover:shadow ease-in-out transition-all duration-500 hover:-translate-y-0.5">
                <div class="img-artikel relative">
                    <img src="{{ asset('img/download (2).jpg') }}" alt="thumnail artikel" class="w-full h-80 object-cover rounded-t-md">
                    <span class="absolute top-0 bg-blue-700 rounded-md font-Roboto font-bold text-sm text-white py-1 px-3 m-1">{{ $article['category'] }}</span>
                </div>
                <div class="info-artikel p-4">
                    <h3 class="font-Open-Sans text-2xl mb-2  h-15 overflow-hidden font-bold text-gray-800 hover:text-blue-700">{{ $article['title'] }}</h3>
                    <a href="/autor" class="text-gray-600 font-Open-Sans font-semibold text-sm cursor-pointer hover:text-gray-700"><i class="fa-solid fa-feather-pointed"></i> {{ $article['autor'] }} </a>
                    <p class="text-gray-500 mt-1 h-18 overflow-hidden">{{ Str::limit($article['body'] , 150) }}</p>
                    <div class="autor flex items-center justify-between mt-3">
                        <span class="text-gray-500 font-normal text-xs">{{ $article['created_at']->translatedFormat('d F Y') }}</span>
                        <div x-data="{ like : false , save : false , comment : false }" class="btn-artikel text-xl text-gray-700 flex gap-1.5">
                            <span class="font-Roboto text-sm flex items-center gap-0.5">3<span class="hover:text-pink-800 text-xl " @click="like = !like">  <i :class="like ? 'fa-solid text-pink-800' : 'fa-regular'" class=" fa-heart"></i></span></span>
                            <span class="font-Roboto text-sm flex items-center gap-0.5">10<span class="hover:text-yellow-600 text-xl" @click="save = !save"><i :class="save ? 'fa-solid text-yellow-600' : 'fa-regular'" class="fa-regular fa-bookmark"></i></span></span>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</x-Layout>
