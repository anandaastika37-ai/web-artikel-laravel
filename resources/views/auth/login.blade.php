<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Draftly · Log in</title>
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
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="min-h-screen bg-slate-100">
    <div class="min-h-screen w-full flex items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-md">

            <!-- Wordmark -->
            <div class="text-center mb-6">
                <p class="font-ui text-xs font-semibold uppercase tracking-wide text-blue-600">Draftly</p>
                <h1 class="font-display text-2xl md:text-3xl font-bold text-slate-900 mt-1">Welcome back</h1>
                <p class="font-ui text-sm text-slate-500 mt-1.5">Log in to continue writing.</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8"
                x-data="{ showPassword: false, submitting: false }">

                {{-- General error notification --}}
                @if ($errors->any())
                    <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                        <svg class="h-4 w-4 shrink-0 text-red-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l6.518 11.598c.75 1.334-.213 2.986-1.743 2.986H3.482c-1.53 0-2.493-1.652-1.743-2.986L8.257 3.1zM11 13a1 1 0 10-2 0 1 1 0 002 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        <div class="font-ui text-sm text-red-700">
                            @if ($errors->count() === 1)
                                {{ $errors->first() }}
                            @else
                                <p class="font-medium mb-1">Login gagal, periksa kembali:</p>
                                <ul class="list-disc list-inside space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" @submit="submitting = true" class="flex flex-col gap-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email"
                            class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <path d="M3 5.5h14a1 1 0 011 1v7a1 1 0 01-1 1H3a1 1 0 01-1-1v-7a1 1 0 011-1z"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <path d="M2.5 6l7.5 5 7.5-5" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <input type="email" id="email" name="email" required autocomplete="email"
                                value="{{ old('email') }}" placeholder="you@example.com"
                                class="w-full rounded-lg border pl-10 pr-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition
                                @error('email') border-red-300 focus:ring-red-500 focus:border-red-500 @else border-slate-200 focus:ring-blue-500 focus:border-blue-500 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-1.5 font-ui text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password"
                                class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500">Password</label>
                            <a href="#" class="font-ui text-xs text-blue-600 hover:text-blue-700">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <rect x="4" y="9" width="12" height="8" rx="1.5" stroke="currentColor"
                                        stroke-width="1.5" />
                                    <path d="M6.5 9V6.5a3.5 3.5 0 017 0V9" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full rounded-lg border pl-10 pr-10 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition
                                @error('password') border-red-300 focus:ring-red-500 focus:border-red-500 @else border-slate-200 focus:ring-blue-500 focus:border-blue-500 @enderror">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600">
                                <svg x-show="!showPassword" class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <path d="M1.5 10S4.5 4.5 10 4.5 18.5 10 18.5 10 15.5 15.5 10 15.5 1.5 10 1.5 10z"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <circle cx="10" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <path
                                        d="M2.5 2.5l15 15M8.4 8.5a2.5 2.5 0 003.1 3.1M6.2 6.3C3.7 7.6 2 10 2 10s3 5.5 8 5.5c1.4 0 2.7-.4 3.8-1.1M11.8 4.8c-.6-.2-1.2-.3-1.8-.3-5 0-8 5.5-8 5.5"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 font-ui text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember me -->
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="font-ui text-sm text-slate-600">Remember me</span>
                    </label>

                    <!-- Submit -->
                    <button type="submit" :disabled="submitting"
                        class="mt-1 w-full flex items-center justify-center gap-2 rounded-lg bg-blue-600 py-2.5 font-ui text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-70 disabled:cursor-not-allowed transition-colors">
                        <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"
                                stroke-opacity="0.25" />
                            <path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3"
                                stroke-linecap="round" />
                        </svg>
                        <span x-text="submitting ? 'Logging in…' : 'Log in'"></span>
                    </button>
                </form>
            </div>

            <p class="text-center font-ui text-sm text-slate-500 mt-6">Don't have an account?<a href="/register" class="text-blue-600 font-medium hover:text-blue-700">Sign up</a>
            </p>
        </div>
    </div>
</body>

</html>
