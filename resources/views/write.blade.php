<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Draftly · New Article</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Manrope', sans-serif; }
        .font-ui { font-family: 'Inter', sans-serif; }
        body { font-family: 'Inter', sans-serif; }
        ::selection { background: #2563EB; color: #FFFFFF; }
    </style>
</head>

<body class="min-h-screen bg-slate-100">
    <div class="min-h-screen w-full flex items-center justify-center p-4 sm:p-8 lg:p-10" x-data="draftForm()">
        <div class="w-full max-w-5xl">

            <!-- Masthead -->
            <div class="flex items-baseline justify-between mb-6 px-1">
                <div>
                    <p class="font-ui text-xs font-semibold uppercase tracking-wide text-blue-600">Draftly · New Entry</p>
                    <h1 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-1">Compose a new article</h1>
                </div>
            </div>

            <form action="{{ route('write.store') }}" method="POST" enctype="multipart/form-data"
                class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px]">

                    <!-- MAIN COMPOSE COLUMN -->
                    <div class="p-6 md:p-10 border-b lg:border-b-0 border-slate-200">

                        <!-- Author -->
                        <div class="mb-6">
                            <label for="autor" class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Author</label>
                            <input type="text" id="autor" name="autor" value="{{ old('autor') }}"
                                placeholder="Your name"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            @error('autor')
                                <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Title -->
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="title" class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500">Title</label>
                                <span class="font-ui text-xs" :class="title.length > 70 ? 'text-red-600' : 'text-slate-400'"
                                    x-text="title.length + ' / 70'"></span>
                            </div>
                            <input type="text" id="title" name="title" x-model="title"
                                placeholder="Give your story a title"
                                class="w-full rounded-lg border border-slate-200 px-4 py-3 font-display text-xl md:text-2xl font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            @error('title')
                                <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Body -->
                        <div>
                            <label for="body" class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Body</label>
                            <textarea id="body" name="body" x-model="body" rows="12"
                                placeholder="Write your idea…"
                                class="w-full resize-none rounded-lg border border-slate-200 p-4 font-ui text-sm leading-7 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                            @error('body')
                                <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- SIDEBAR -->
                    <div class="p-6 md:p-8 flex flex-col gap-6 bg-slate-50 border-l-0 lg:border-l border-slate-200">

                        <!-- Cover image -->
                        <div>
                            <label class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Cover image</label>
                            <label for="img" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                                @drop.prevent="handleDrop($event)"
                                class="relative flex flex-col items-center justify-center h-44 border-2 border-dashed rounded-xl cursor-pointer overflow-hidden transition-colors"
                                :class="dragging ? 'border-blue-500 bg-blue-50' : 'border-slate-300 bg-white hover:border-blue-400'">
                                <template x-if="preview">
                                    <img :src="preview" alt="Cover preview" class="absolute inset-0 h-full w-full object-cover">
                                </template>
                                <template x-if="preview">
                                    <button type="button" @click.prevent.stop="clearImage()"
                                        class="absolute top-2 right-2 h-7 w-7 flex items-center justify-center rounded-full bg-slate-900/60 hover:bg-slate-900 text-white text-sm transition-colors">×</button>
                                </template>
                                <template x-if="!preview">
                                    <div class="text-center px-4">
                                        <p class="font-ui text-sm font-medium text-slate-600">Drop an image, or click to browse</p>
                                        <p class="font-ui text-xs text-slate-400 mt-1">PNG · JPG · JPEG</p>
                                    </div>
                                </template>
                            </label>
                            <input type="file" id="img" name="img" accept="image/*" class="hidden" x-ref="imgInput"
                                @change="handleChange($event)">
                            <p x-show="fileName" class="font-ui text-xs text-slate-500 mt-1.5 truncate"
                                x-text="fileName + (fileSize ? ' · ' + fileSize : '')"></p>
                            @error('img')
                                <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Category</label>
                            <div class="relative">
                                <select name="category" id="category"
                                    class="w-full appearance-none rounded-lg border border-slate-200 bg-white pl-3.5 pr-9 py-2.5 font-ui text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <option value="">Select a category</option>
                                    <option value="news" {{ old('category') == 'news' ? 'selected' : '' }}>News</option>
                                    <option value="technology" {{ old('category') == 'technology' ? 'selected' : '' }}>Technology</option>
                                    <option value="sports" {{ old('category') == 'sports' ? 'selected' : '' }}>Sports</option>
                                    <option value="entertainment" {{ old('category') == 'entertainment' ? 'selected' : '' }}>Entertainment</option>
                                    <option value="gaming" {{ old('category') == 'gaming' ? 'selected' : '' }}>Gaming</option>
                                    <option value="education" {{ old('category') == 'education' ? 'selected' : '' }}>Education</option>
                                    <option value="lifestyle" {{ old('category') == 'lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                                </select>
                                <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"
                                    viewBox="0 0 20 20" fill="none">
                                    <path d="M5 7l5 5 5-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            @error('category')
                                <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Article stats -->
                        <div class="pt-5 border-t border-slate-200">
                            <p class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-2">Article stats</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 font-ui text-xs font-medium text-blue-700"
                                    x-text="wordCount + ' words'"></span>
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 font-ui text-xs font-medium text-blue-700"
                                    x-text="readingTime"></span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-auto pt-2 flex items-center gap-3">
                            <a href="{{ url()->previous() }}" class="flex-1 text-center rounded-lg border border-slate-200 py-2.5 font-ui text-sm font-medium text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                            <button type="submit"
                                class="flex-1 rounded-lg bg-blue-600 py-2.5 font-ui text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">Publish</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function draftForm() {
            return {
                title: @js(old('title', '')),
                body: @js(old('body', '')),
                preview: null,
                dragging: false,
                fileName: '',
                fileSize: '',
                get wordCount() {
                    const trimmed = this.body.trim();
                    return trimmed.length ? trimmed.split(/\s+/).length : 0;
                },
                get readingTime() {
                    if (this.wordCount === 0) return '0 min read';
                    return Math.max(1, Math.ceil(this.wordCount / 200)) + ' min read';
                },
                formatSize(bytes) {
                    if (bytes < 1024) return bytes + ' B';
                    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(0) + ' KB';
                    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
                },
                setFile(file) {
                    this.preview = URL.createObjectURL(file);
                    this.fileName = file.name;
                    this.fileSize = this.formatSize(file.size);
                },
                handleChange(e) {
                    if (e.target.files.length > 0) this.setFile(e.target.files[0]);
                },
                handleDrop(e) {
                    this.dragging = false;
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        this.$refs.imgInput.files = files;
                        this.setFile(files[0]);
                    }
                },
                clearImage() {
                    this.preview = null;
                    this.fileName = '';
                    this.fileSize = '';
                    this.$refs.imgInput.value = '';
                }
            }
        }
    </script>
</body>

</html>
