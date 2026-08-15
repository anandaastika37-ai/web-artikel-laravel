<x-Layout>
    <div class="w-full flex mt-20 items-start justify-between">
        <div class="left-side w-[70%]">
            <div class=" flex flex-wrap items-center justify-center gap-2">
                @foreach ($articles as $article)
                <a href="/detail">
                    <div class="card-artikel w-[45%] h-auto bg-white border cursor-pointer border-gray-200 rounded-md hover:border-gray-300 hover:shadow ease-in-out transition-all duration-500 hover:-translate-y-0.5">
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
        </div>
        <div class="right-side w-[30%] fixed right-2 bg-white h-[90vh] rounded-md p-3">
            <div class="trending-article p-2">
                <h1 class="text-xl font-semibold text-gray-800">Trending Article</h1>
                <div class="container-card-trending w-full flex items-center gap-3 overflow-x-auto overflow-y-hidden p-1 mt-3">
                @foreach ($trending as $article)
                    <a href="/detail" class="shrink-0 w-[45%]">
                        <div class="card-artikel w-full h-auto bg-white border cursor-pointer border-gray-200 rounded-md hover:border-gray-300 hover:shadow ease-in-out transition-all duration-500 hover:-translate-y-0.5">
                            <div class="img-artikel relative">
                                <img src="{{ asset('img/download (2).jpg') }}" alt="thumbnail artikel" class="w-full h-35 object-cover rounded-t-md">
                                <span class="absolute top-0 bg-blue-700 rounded-md font-Roboto font-bold text-sm text-white py-1 px-3 m-1">{{ $article->category }}</span>
                            </div>
                            <div class="info-artikel p-3">
                                <h3 class="font-Open-Sans text-sm mb-2 h-10 overflow-hidden font-bold text-gray-800 hover:text-blue-700">{{ Str::limit($article->title,30) }}</h3>
                                <span class="text-gray-600 font-Open-Sans font-semibold text-xs"><i class="fa-solid fa-feather-pointed"></i>{{ $article->autor }}</span>
                                <p class="text-gray-500 text-sm h-13 overflow-hidden">{{ Str::limit($article->body, 50) }}</p>
                                <span class="text-gray-500 font-normal text-xs">{{ $article->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
                </div>
            </div>
            <div class="recomend-list-article p-2">
                <h1 class="text-xl font-semibold text-gray-800">Recomendation Artikel</h1>
                <div class="container-list-trending w-full h-100 bg-gray-100 mt-3 rounded-md p-2 overflow-scroll flex flex-col gap-1">
                    @foreach ($recomand as $article)
                    <a href="/detail" class="shrink-0">
                        <div class="list-recomend flex items-center justify-around bg-white p-1 border border-gray-200 rounded-md hover:shadow hover:translate-x-1 ease-in-out transition-all duration-500">
                            <span>
                                <img src="{{ asset('img/download (2).jpg') }}" alt="thumnail artikel" class="w-full h-30 object-cover rounded-md">
                            </span>
                            <div class="w-70">
                                <h3 class="font-semibold text-gray-700 font-Open-Sans leading-5 hover:text-blue-700">{{ $article->title }}</h3>
                                <h4 class="text-sm text-gray-500">{{ $article->autor }}</h4>
                                <h4 class="text-sm font-medium text-blue-500">{{ $article->category }}</h4>
                                <h5 class="text-xs text-gray-700">{{ $article->created_at->translatedFormat('d F Y') }}</h5>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-Layout>
