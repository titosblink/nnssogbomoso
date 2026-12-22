<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon">
    <title>Sign In — NNSS Ogbomoso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 font-sans antialiased min-h-screen">

<div class="min-h-screen flex">

    <!-- Left Panel: Branding (desktop only) -->
    <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 bg-[#001a4d] flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Decorative circles -->
        <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/5 rounded-full translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
        <div class="absolute top-1/2 right-0 w-36 h-36 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

        <div class="relative z-10 text-center max-w-sm">
            <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS Logo"
                class="w-28 h-28 rounded-full mx-auto mb-6 object-cover border-4 border-white/25 shadow-2xl">
            <h1 class="text-3xl font-bold text-white mb-1">NNSS Ogbomoso</h1>
            <p class="text-blue-200 text-sm">Nigerian Navy Secondary School</p>
            <p class="text-blue-300 text-xs mt-1">Iresa-Apa, PMB 4011 Ogbomoso, Oyo State</p>

            <div class="mt-10 space-y-3 text-left">
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 border border-white/10">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-blue-100 text-xs">Academic Result Management</p>
                </div>
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 border border-white/10">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-blue-100 text-xs">Student &amp; Staff Management</p>
                </div>
                <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 border border-white/10">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="text-blue-100 text-xs">Broadsheet &amp; Report Generation</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="flex-1 flex flex-col items-center justify-center px-6 py-12">

        <!-- Mobile logo -->
        <div class="lg:hidden text-center mb-8">
            <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS" class="w-16 h-16 rounded-full mx-auto mb-3 object-cover border-2 border-[#001a4d]/20">
            <h2 class="text-xl font-bold text-[#001a4d]">NNSS Ogbomoso</h2>
            <p class="text-gray-500 text-xs mt-1">Nigerian Navy Secondary School</p>
        </div>

        <div class="w-full max-w-md">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                <p class="text-gray-500 text-sm mt-1">Sign in to your account to continue</p>
            </div>

            @if($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        placeholder="Enter your email address"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#001a4d] focus:border-transparent placeholder-gray-400 transition-all @error('email') border-red-300 bg-red-50 @enderror">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#001a4d] focus:border-transparent placeholder-gray-400 transition-all @error('password') border-red-300 bg-red-50 @enderror">
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1 rounded" aria-label="Toggle password visibility">
                            <svg id="eyeShow" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeHide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#001a4d] text-white py-3 rounded-xl font-semibold text-sm hover:bg-blue-900 active:bg-blue-950 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#001a4d] mt-2">
                    Sign In to Dashboard
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <a href="/" class="text-sm text-[#001a4d] hover:text-blue-900 font-medium transition-colors">
                    ← Back to School Website
                </a>
            </div>

            <p class="text-center text-xs text-gray-400 mt-6">
                © {{ date('Y') }} NNSS Ogbomoso &mdash; All rights reserved.
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const eyeShow = document.getElementById('eyeShow');
    const eyeHide = document.getElementById('eyeHide');
    if (input.type === 'password') {
        input.type = 'text';
        eyeShow.classList.add('hidden');
        eyeHide.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeShow.classList.remove('hidden');
        eyeHide.classList.add('hidden');
    }
}
</script>

</body>
</html>
