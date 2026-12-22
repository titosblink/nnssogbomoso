<!-- Hero Slider -->
<div class="relative overflow-hidden w-full bg-[#001a4d]">
    <div class="flex transition-transform duration-700 ease-in-out" id="slideTrack">
        <!-- Slide 1 -->
        <div class="min-w-full relative">
            <img src="{{ asset('img/carousel-1.JPG') }}" alt="NNSS Campus" class="w-full h-64 sm:h-80 md:h-[520px] object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-[#001a4d]/60 via-[#001a4d]/40 to-[#001a4d]/70 flex items-center justify-center">
                <div class="text-center text-white px-6 max-w-3xl">
                    <span class="inline-block bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-4 backdrop-blur-sm border border-white/30">Excellence in Education</span>
                    <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold mb-4 leading-tight">Nigerian Navy Secondary School</h1>
                    <p class="text-sm sm:text-lg md:text-xl text-blue-100 mb-6">Shaping Future Leaders with Discipline, Knowledge & Character</p>
                    <a href="/checkresult" class="inline-block bg-white text-[#001a4d] px-6 py-3 rounded-full font-bold text-sm hover:bg-blue-50 transition-colors shadow-lg">
                        Check Your Result
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="min-w-full relative">
            <img src="{{ asset('img/carousel-2.JPG') }}" alt="NNSS Students" class="w-full h-64 sm:h-80 md:h-[520px] object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-[#001a4d]/60 via-[#001a4d]/40 to-[#001a4d]/70 flex items-center justify-center">
                <div class="text-center text-white px-6 max-w-3xl">
                    <span class="inline-block bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-4 backdrop-blur-sm border border-white/30">Ogbomoso, Oyo State</span>
                    <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold mb-4 leading-tight">Building Leaders of Tomorrow</h1>
                    <p class="text-sm sm:text-lg md:text-xl text-blue-100 mb-6">Serving Nigeria with Pride — Iresa-Apa, PMB 4011 Ogbomoso</p>
                    <a href="#about" class="inline-block bg-white text-[#001a4d] px-6 py-3 rounded-full font-bold text-sm hover:bg-blue-50 transition-colors shadow-lg">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Previous Button -->
    <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-2.5 rounded-full backdrop-blur-sm transition-all hover:scale-110" aria-label="Previous slide">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    <!-- Next Button -->
    <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-2.5 rounded-full backdrop-blur-sm transition-all hover:scale-110" aria-label="Next slide">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <!-- Slide Dots -->
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2">
        <button onclick="goToSlide(0)" id="dot-0" class="w-2.5 h-2.5 rounded-full bg-white transition-all" aria-label="Slide 1"></button>
        <button onclick="goToSlide(1)" id="dot-1" class="w-2.5 h-2.5 rounded-full bg-white/40 transition-all" aria-label="Slide 2"></button>
    </div>
</div>

<!-- About / Stats Section -->
<section id="about" class="bg-white py-14">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-[#001a4d]">Welcome to NNSS Ogbomoso</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
                Nigerian Navy Secondary School, Ogbomoso is a premier military institution committed to academic excellence,
                character development, and producing disciplined leaders for Nigeria.
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-12">
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-100">
                <p class="text-3xl font-bold text-[#001a4d]">1,200+</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Students Enrolled</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-100">
                <p class="text-3xl font-bold text-[#001a4d]">20+</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Qualified Staff</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-100">
                <p class="text-3xl font-bold text-[#001a4d]">20+</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Years of Excellence</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border border-blue-100">
                <p class="text-3xl font-bold text-[#001a4d]">100%</p>
                <p class="text-sm text-gray-500 mt-1 font-medium">Commitment to Quality</p>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 border border-gray-100 rounded-2xl hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-[#001a4d]/10 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#001a4d]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Academic Excellence</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Rigorous academic programs that prepare students for national and international examinations.</p>
            </div>
            <div class="p-6 border border-gray-100 rounded-2xl hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-[#001a4d]/10 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#001a4d]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Discipline &amp; Character</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Military-inspired discipline that builds strong moral character and leadership skills in every student.</p>
            </div>
            <div class="p-6 border border-gray-100 rounded-2xl hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-[#001a4d]/10 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#001a4d]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Holistic Development</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Sports, arts, and extracurricular activities that nurture well-rounded, confident individuals.</p>
            </div>
        </div>
    </div>
</section>

<script>
let currentSlide = 0;
const totalSlides = 2;

function updateSlider() {
    document.getElementById('slideTrack').style.transform = `translateX(-${currentSlide * 100}%)`;
    for (let i = 0; i < totalSlides; i++) {
        const dot = document.getElementById('dot-' + i);
        if (dot) {
            dot.className = `w-2.5 h-2.5 rounded-full transition-all ${i === currentSlide ? 'bg-white scale-125' : 'bg-white/40'}`;
        }
    }
}

function nextSlide() { currentSlide = (currentSlide + 1) % totalSlides; updateSlider(); }
function prevSlide() { currentSlide = (currentSlide - 1 + totalSlides) % totalSlides; updateSlider(); }
function goToSlide(n) { currentSlide = n; updateSlider(); }

setInterval(nextSlide, 5000);
updateSlider();
</script>
