<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NNSS Ogbomoso — Nigerian Naval Secondary School</title>
    <meta name="description" content="Official website of Nigerian Naval Secondary School, Ogbomoso, Oyo State.">
    <link rel="icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white font-sans antialiased">

<!-- Top Info Bar (desktop only) -->
<div class="hidden lg:block bg-[#001a4d] text-white text-xs">
    <div class="max-w-7xl mx-auto px-6 py-2 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('assets/img/logo.png') }}" class="w-5 h-5 rounded-full object-cover" alt="Logo">
            <span class="font-semibold tracking-wide">Nigerian Navy Secondary School, Ogbomoso</span>
        </div>
        <span class="text-blue-300 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
            Iresa-Apa, PMB 4011 Ogbomoso, Oyo State
        </span>
    </div>
</div>

<!-- Sticky Navbar -->
<nav class="bg-white sticky top-0 z-50 shadow-sm border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS Logo" class="w-10 h-10 rounded-full object-cover border-2 border-[#001a4d]/20 shadow-sm">
                <div class="hidden sm:block">
                    <p class="font-bold text-[#001a4d] text-sm leading-tight">NNSS Ogbomoso</p>
                    <p class="text-xs text-gray-400 leading-tight">Nigerian Navy Secondary School</p>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="/" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">Home</a>
                <a href="#" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">Commandant</a>
                <a href="#" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">Admission</a>
                <a href="#" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">PTA</a>
                <a href="#" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">News</a>
                <a href="#" class="px-3 py-2 text-sm text-gray-700 hover:text-[#001a4d] hover:bg-blue-50 rounded-lg font-medium transition-colors">Gallery</a>
                <a href="/checkresult" class="ml-3 bg-[#001a4d] text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-blue-900 transition-colors shadow-sm">
                    Check Result
                </a>
                <!--<a href="#" class="ml-3 bg-[#001a4d] text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-blue-900 transition-colors shadow-sm">-->
                <!--    Check Result-->
                <!--</a>-->
            </div>

            <!-- Mobile Hamburger -->
            <button id="navToggle" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors" aria-label="Toggle navigation">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 pb-4">
            <div class="flex flex-col gap-1 pt-3">
                <a href="/" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">Home</a>
                <a href="#" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">Commandant</a>
                <a href="#" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">Admission</a>
                <a href="#" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">PTA</a>
                <a href="#" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">News</a>
                <a href="#" class="px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium">Gallery</a>
                <a href="/checkresult" class="mx-4 mt-2 bg-[#001a4d] text-white px-4 py-2.5 rounded-xl text-sm font-semibold text-center block hover:bg-blue-900 transition-colors">
                    Check Result
                </a>
                <!--<a href="#" class="mx-4 mt-2 bg-[#001a4d] text-white px-4 py-2.5 rounded-xl text-sm font-semibold text-center block hover:bg-blue-900 transition-colors">-->
                <!--    Check Result-->
                <!--</a>-->
            </div>
        </div>
    </div>
</nav>

<script>
document.getElementById('navToggle').addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
