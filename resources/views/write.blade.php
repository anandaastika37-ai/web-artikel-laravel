<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Draftly · {{ isset($article) ? 'Edit Article' : 'New Article' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display {
            font-family: 'Manrope', sans-serif;
        }

        .font-ui {
            font-family: 'Inter', sans-serif;
        }

        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background: #2563EB;
            color: #FFFFFF;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100">
    <div class="relative min-h-screen w-full overflow-hidden">

        <div class="pointer-events-none absolute -top-24 -left-20 h-80 w-80 rounded-full bg-blue-200/40 blur-3xl"
            aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-16 h-80 w-80 rounded-full bg-amber-200/30 blur-3xl"
            aria-hidden="true"></div>

        <div class="relative z-10 min-h-screen w-full flex items-center justify-center p-4 sm:p-8 lg:p-10"
            x-data="draftForm()">
            <div class="w-full max-w-5xl">

                <!-- Masthead -->
                <div class="flex items-center justify-between mb-6 px-1">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm shadow-blue-600/30">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-ui text-xs font-semibold uppercase tracking-wide text-blue-600">
                                Draftly · {{ isset($article) ? 'Edit Entry' : 'New Entry' }}
                            </p>
                            <h1 class="font-display text-3xl md:text-4xl font-bold text-slate-900 mt-1">
                                {{ isset($article) ? 'Edit your article' : 'Compose a new article' }}
                            </h1>
                        </div>
                    </div>

                    <span
                        class="hidden sm:inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-ui text-xs font-semibold transition-colors"
                        :class="status === 'public' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'">
                        <span class="h-1.5 w-1.5 rounded-full"
                            :class="status === 'public' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                        <span x-text="status === 'public' ? 'Publik' : 'Draft'"></span>
                    </span>
                </div>

                <form
                    action="{{ isset($article) ? route('dashboard.myarticle.update', $article) : route('write.store') }}"
                    method="POST" enctype="multipart/form-data"
                    class="bg-white rounded-2xl border border-slate-200 shadow-xl shadow-slate-900/5 overflow-hidden">
                    <input type="hidden" name="origin" value="{{ old('origin', url()->previous()) }}">
                    <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-blue-500 to-amber-400"></div>
                    @csrf
                    @if (isset($article))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px]">

                        <div class="p-6 md:p-10 border-b lg:border-b-0 border-slate-200">

                            <div class="mb-6">
                                <label for="username"
                                    class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Posting
                                    as</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5">
                                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->username }}"
                                            class="h-6 w-6 shrink-0 rounded-full object-cover ">
                                    </span>
                                    <input type="text" id="username" name="username"
                                        value="{{ auth()->user()->username }}" readonly
                                        class="w-full cursor-default rounded-lg border border-slate-200 bg-slate-50 pl-11 pr-3.5 py-2.5 font-ui text-sm font-medium text-slate-700 focus:outline-none">
                                </div>
                                @error('username')
                                    <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="title"
                                        class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500">Title</label>
                                    <span class="font-ui text-xs"
                                        :class="title.length > 70 ? 'text-red-600' : 'text-slate-400'"
                                        x-text="title.length + ' / 70'"></span>
                                </div>
                                <input type="text" id="title" name="title" x-model="title"
                                    placeholder="Give your story a title"
                                    class="w-full rounded-lg border border-slate-200 px-4 py-3 font-display text-xl md:text-2xl font-semibold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                @error('title')
                                    <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="body"
                                    class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Body</label>
                                <textarea id="body" name="body" x-model="body" rows="12" placeholder="Write your idea…"
                                    class="w-full resize-none rounded-lg border border-slate-200 p-4 font-ui text-sm leading-7 text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                                @error('body')
                                    <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="p-6 md:p-8 flex flex-col gap-6 bg-slate-50 border-l-0 lg:border-l border-slate-200">

                            <div>
                                <label
                                    class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">
                                    Cover image {{ isset($article) ? '(kosongkan jika tidak ingin mengganti)' : '' }}
                                </label>
                                <label for="img" @dragover.prevent="dragging = true"
                                    @dragleave.prevent="dragging = false" @drop.prevent="handleDrop($event)"
                                    class="relative flex flex-col items-center justify-center h-44 border-2 border-dashed rounded-xl cursor-pointer overflow-hidden transition-colors"
                                    :class="dragging ? 'border-blue-500 bg-blue-50' :
                                        'border-slate-300 bg-white hover:border-blue-400'">
                                    <template x-if="preview">
                                        <img :src="preview" alt="Cover preview"
                                            class="absolute inset-0 h-full w-full object-cover">
                                    </template>
                                    <template x-if="preview">
                                        <button type="button" @click.prevent.stop="clearImage()"
                                            class="absolute top-2 right-2 h-7 w-7 flex items-center justify-center rounded-full bg-slate-900/60 hover:bg-slate-900 text-white text-sm transition-colors">×</button>
                                    </template>
                                    <template x-if="!preview">
                                        <div class="text-center px-4">
                                            <div
                                                class="mx-auto mb-2 flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M12 16V4M6 10l6-6 6 6M4 20h16"></path>
                                                </svg>
                                            </div>
                                            <p class="font-ui text-sm font-medium text-slate-600">Drop an image, or
                                                click to browse</p>
                                            <p class="font-ui text-xs text-slate-400 mt-1">PNG · JPG · JPEG</p>
                                        </div>
                                    </template>
                                </label>
                                <input type="file" id="img" name="img" accept="image/*" class="hidden"
                                    x-ref="imgInput" @change="handleChange($event)">
                                <p x-show="fileName" class="font-ui text-xs text-slate-500 mt-1.5 truncate"
                                    x-text="fileName + (fileSize ? ' · ' + fileSize : '')"></p>
                                @error('img')
                                    <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="category"
                                        class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Category</label>
                                    <div class="relative">
                                        @php $currentCategory = old('category', $article->category ?? ''); @endphp
                                        <select name="category" id="category"
                                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white pl-3.5 pr-9 py-2.5 font-ui text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                            <option value="">Select</option>
                                            <option value="News" {{ $currentCategory == 'News' ? 'selected' : '' }}>
                                                News</option>
                                            <option value="Technology"
                                                {{ $currentCategory == 'Technology' ? 'selected' : '' }}>Technology
                                            </option>
                                            <option value="Sports"
                                                {{ $currentCategory == 'Sports' ? 'selected' : '' }}>Sports</option>
                                            <option value="Entertainment"
                                                {{ $currentCategory == 'Entertainment' ? 'selected' : '' }}>
                                                Entertainment</option>
                                            <option value="Gaming"
                                                {{ $currentCategory == 'Gaming' ? 'selected' : '' }}>Gaming</option>
                                            <option value="Education"
                                                {{ $currentCategory == 'Education' ? 'selected' : '' }}>Education
                                            </option>
                                            <option value="Lifestyle"
                                                {{ $currentCategory == 'Lifestyle' ? 'selected' : '' }}>Lifestyle
                                            </option>
                                        </select>
                                        <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"
                                            viewBox="0 0 20 20" fill="none">
                                            <path d="M5 7l5 5 5-5" stroke="currentColor" stroke-width="1.6"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    @error('category')
                                        <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="status"
                                        class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Status</label>
                                    <div class="relative">
                                        <select name="status" id="status" x-model="status"
                                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white pl-3.5 pr-9 py-2.5 font-ui text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                            <option value="draft"
                                                {{ old('status', $article->status ?? 'draft') == 'draft' ? 'selected' : '' }}>
                                                Draft</option>
                                            <option value="public"
                                                {{ old('status', $article->status ?? 'draft') == 'public' ? 'selected' : '' }}>
                                                Publik</option>
                                        </select>
                                        <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400"
                                            viewBox="0 0 20 20" fill="none">
                                            <path d="M5 7l5 5 5-5" stroke="currentColor" stroke-width="1.6"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    @error('status')
                                        <p class="mt-1.5 text-sm font-ui text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="pt-5 border-t border-slate-200">
                                <p class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-2">
                                    Article stats</p>
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 font-ui text-xs font-medium text-blue-700">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M4 6h16M4 12h16M4 18h10"></path>
                                        </svg>
                                        <span x-text="wordCount + ' words'"></span>
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 font-ui text-xs font-medium text-blue-700">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <path d="M12 7v5l3 3"></path>
                                        </svg>
                                        <span x-text="readingTime"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-auto pt-2 flex items-center gap-3">
                                <a href="{{ old('origin', url()->previous()) }}"
                                    class="flex-1 text-center rounded-lg border border-slate-200 py-2.5 font-ui text-sm font-medium text-slate-600 hover:bg-slate-100 transition-colors">Cancel</a>
                                <button type="submit"
                                    class="flex-1 rounded-lg bg-blue-600 py-2.5 font-ui text-sm font-semibold text-white shadow-sm shadow-blue-600/30 hover:bg-blue-700 hover:shadow-md transition-all"
                                    x-text="status === 'public' ? 'Publish' : (isEditing ? 'Save Changes' : 'Save Draft')">Save
                                    Draft</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function draftForm() {
            return {
                title: @js(old('title', $article->title ?? '')),
                body: @js(old('body', $article->body ?? '')),
                status: @js(old('status', $article->status ?? 'draft')),
                isEditing: @js(isset($article)),
                preview: @js($article->img ?? null),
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
