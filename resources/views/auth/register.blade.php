<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Draftly · Sign up</title>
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
    @if ($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-4">
            <ul class="text-sm text-red-600 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="min-h-screen w-full flex items-center justify-center p-4 sm:p-8 py-10">
        <div class="w-full max-w-lg">

            <!-- Wordmark -->
            <div class="text-center mb-6">
                <p class="font-ui text-xs font-semibold uppercase tracking-wide text-blue-600">Draftly</p>
                <h1 class="font-display text-2xl md:text-3xl font-bold text-slate-900 mt-1">Create your account</h1>
                <p class="font-ui text-sm text-slate-500 mt-1.5">Join Draftly and start publishing.</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 md:p-8"
                x-data="{
                    showPassword: false,
                    password: '',
                    confirmPassword: '',
                    submitting: false,
                    get passwordsMatch() { return this.confirmPassword.length > 0 && this.password === this.confirmPassword }
                }">
                <form action="{{ route('register') }}" method="POST" @submit="submitting = true" class="flex flex-col gap-5">
                    @csrf

                    <!-- Name + Username -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="fullname"
                                class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Full
                                name</label>
                            <input type="text" id="fullname" name="fullname" required autocomplete="off"
                                placeholder="Jane Doe"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label for="username"
                                class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Username</label>
                            <input type="text" id="username" name="username" required autocomplete="off"
                                placeholder="janedoe"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <!-- Email + Age -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                                    placeholder="you@example.com"
                                    class="w-full rounded-lg border border-slate-200 pl-10 pr-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>
                        </div>
                        <div>
                            <label for="age"
                                class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Age</label>
                            <input type="number" id="age" name="age" required min="13" max="100" placeholder="18"
                                class="w-full rounded-lg border border-slate-200 px-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <rect x="4" y="9" width="12" height="8" rx="1.5" stroke="currentColor"
                                        stroke-width="1.5" />
                                    <path d="M6.5 9V6.5a3.5 3.5 0 017 0V9" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                x-model="password" required autocomplete="new-password" placeholder="••••••••"
                                class="w-full rounded-lg border border-slate-200 pl-10 pr-10 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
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
                        <p class="mt-1.5 font-ui text-xs text-slate-400">Minimum 8 characters.</p>
                    </div>

                    <!-- Confirm password -->
                    <div>
                        <label for="password_confirmation"
                            class="font-ui text-xs font-medium uppercase tracking-wide text-slate-500 mb-1.5 block">Confirm
                            password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none">
                                    <rect x="4" y="9" width="12" height="8" rx="1.5" stroke="currentColor"
                                        stroke-width="1.5" />
                                    <path d="M6.5 9V6.5a3.5 3.5 0 017 0V9" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </span>
                            <input :type="showPassword ? 'text' : 'password'" id="password_confirmation"
                                name="password_confirmation" x-model="confirmPassword" required
                                autocomplete="new-password" placeholder="••••••••"
                                class="w-full rounded-lg border border-slate-200 pl-10 pr-3.5 py-2.5 font-ui text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        <p class="mt-1.5 font-ui text-xs" x-show="confirmPassword.length > 0" x-cloak
                            :class="passwordsMatch ? 'text-emerald-600' : 'text-red-600'"
                            x-text="passwordsMatch ? '✓ Passwords match' : 'Passwords do not match'"></p>
                    </div>

                    <!-- Terms -->
                    <label class="flex items-start gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="terms" required
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span class="font-ui text-sm text-slate-600">
                            I agree to the <a href="#" class="text-blue-600 font-medium hover:text-blue-700">Terms of
                                Service</a> and <a href="#"
                                class="text-blue-600 font-medium hover:text-blue-700">Privacy Policy</a>
                        </span>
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
                        <span x-text="submitting ? 'Creating account…' : 'Create account'"></span>
                    </button>
                </form>
            </div>

            <p class="text-center font-ui text-sm text-slate-500 mt-6">
                Already have an account?
                <a href="/login" class="text-blue-600 font-medium hover:text-blue-700">Log in</a>
            </p>
        </div>
    </div>
</body>

</html>
