<nav>
    <div x-data="{open : false , width : window.innerWidth }"  @resize.window="width = window.innerWidth" class="w-full fixed top-0 z-10 h-17 md:h-18 text-white bg-linear-to-l from-blue-700 to-blue-800 flex items-center justify-between md:justify-around px-4 ">
        <a href="">
        <div class="logo flex items-center gap-1 cursor-pointer">
                <img src="{{ asset('img/draftly-logo-white.png') }}" alt="LogoDraftly" width="35px">
                <div class="title flex">
                    <h2 class="font-Open-Sans md:text-xl font-bold">Draftly.</h2>
                    <h2 class="font-Open-Sans md:text-xl  font-extrabold ">ID</h2>
                </div>
            </div>
        </a>
        <div class="search flex gap-2 w-[30%] md:w-[20%] items-center justify-between rounded-sm">
            <input type="text" class="w-[90%] h-7 md:h-8 border border-blue-800 rounded-md bg-white text-blue-950 px-1.5">
            <button class="bg-white text-blue-950 border cursor-pointer border-blue-800 text-xs p-1 md:text-sm rounded-md hover:bg-gray-100"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
        <template x-if="width <= 765">
            <div class="navigasi-btn absolute top-20 right-2">
                <ul x-show="open" x-transition class="flex flex-col items-end bg-linear-to-l from-blue-700 to-blue-800 text-white p-3 gap-15 rounded-l-xl">
                    <x-NavbarLink href="/" :active="request()->is('/')"><i class="fa-solid fa-house"></i></x-NavbarLink>
                    <x-NavbarLink href="/foryou" :active="request()->is('foryou')"><i class="fa-solid fa-newspaper"></i></x-NavbarLink>
                    <x-NavbarLink href="/category" :active="request()->is('category')"><i class="fa-solid fa-table-list"></i></x-NavbarLink>
                    <x-NavbarLink href="/dashboard" :active="request()->is('dashboard')"><i class="fa-solid fa-suitcase"></i></x-NavbarLink>
                </ul>
            </div>
        </template>
        <template x-if="width >= 765">
            <div class="navigasi-btn w-[25%]">
                <ul class="flex items-center justify-between w-full font-Montserrat font-medium">
                    <x-NavbarLink href="/" :active="request()->is('/')">Home</x-NavbarLink>
                    <x-NavbarLink href="/foryou" :active="request()->is('foryou')">For You</x-NavbarLink>
                    <x-NavbarLink href="/category" :active="request()->is('category')">Category</x-NavbarLink>
                    <x-NavbarLink href="/dashboard" :active="request()->is('dashboard')">Dashboard</x-NavbarLink>
                </ul>
            </div>
        </template>
        <div class="">
            <a href="/write" class="flex items-center gap-1 bg-white text-blue-800 py-1.5 px-3.5 text-sm border border-blue-600 cursor-pointer hover:bg-gray-300 rounded-md font-Roboto font-extrabold"><i class="fa-solid fa-marker"></i> Add</a>
        </div>
        <div class="flex items-center gap-4">
            <div class="profile cursor-pointer">
                <img src="{{ asset('img/User free icons designed by Uniconlabs.jpg') }}" alt="" class="w-7 rounded-full border-2 md:w-9 hover:border-sky-300">
            </div>
            <span @click="open = !open"  class=" md:hidden cursor-pointer">
                <i x-transition :class="open ? 'fa-xmark' : 'fa-bars'" class="fa-solid"></i>
            </span>
        </div>
    </div>
</nav>
