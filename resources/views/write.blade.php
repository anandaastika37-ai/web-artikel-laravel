<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Draftly</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
     @vite(['resources/css/app.css' , 'resources/js/app.js'])
</head>
<body>
<div class="w-full h-screen flex items-center justify-center bg-gray-100">
    <div class="w-[60%] h-[90%] flex flex-col items-center justify-center bg-white border-2 border-gray-200 rounded-xl">
        <div class="w-[80%]">

            <h2 class="font-Montserrat text-4xl text-gray-400 font-semibold">Create Article</h2>
        </div>
        <form class="w-[80%] flex flex-col gap-2" action="" method="POST">
            <div x-data="{ preview : null }" class="w-full flex justify-between items-end mb-7">
                <div class="autor flex items-center gap-2 text-xl">
                    <h2 class="font-medium text-gray-500">Autor :</h2>
                    <span class="font-medium text-gray-600 flex items-center gap-1">
                        <img src="{{ asset('img/User free icons designed by Uniconlabs.jpg') }}" alt="" class="w-5">
                        username
                    </span>
                </div>
                <label for="thum" class="w-[40%] h-45 flex items-center justify-center border-2 border-dashed border-gray-400 rounded-xl cursor-pointer hover:border-blue-400">
                    <template x-if="preview">
                        <div></div>
                    </template>
                    <template x-if="!preview">
                         <div class="text-center">
                            <p class="font-medium text-gray-600">Pilih gambar</p>
                            <p class="text-sm text-gray-400">PNG, JPG, JPEG</p>
                        </div>
                    </template>
                </label>
                <input type="file" id="thum" name="thumnail" accept="image/*" class="hidden">
            </div>
            <input class="border-2 h-20 rounded-xl p-4 text-3xl border-gray-200 outline-blue-400" type="text" placeholder="Title" name="title">
            <textarea class="border-2 h-80 rounded-xl text-xl p-4 border-gray-200 outline-blue-400 resize-none" name="body" placeholder="Write Your Idea"></textarea>
            <div class="flex items-center justify-between">
            <select name="category" id="category" class="w-60 rounded-lg border-2 border-gray-200 text-gray-600 font-semibold px-3 py-2 outline-blue-400">
                <option value="">Pilih Category</option>
                <option value="news">News</option>
                <option value="technology">Technology</option>
                <option value="sports">Sports</option>
                <option value="entertainment">Entertainment</option>
                <option value="gaming">Gaming</option>
                <option value="education">Education</option>
                <option value="lifestyle">Lifestyle</option>
            </select>
            <div class="flex items-center gap-5">
                <button class="ring-2 ring-gray-400 rounded-md px-6 py-2 text-gray-700 font-semibold hover:ring-gray-600"><a href="/">Cancel</a></button>
                <button class="bg-blue-600 rounded-md px-6 py-2 text-white font-semibold hover:bg-blue-700"><a href="">Publis</a></button>
            </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>
