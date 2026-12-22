<!-- Footer -->
<footer class="bg-[#001a4d] text-white mt-16">
    <div class="max-w-7xl mx-auto px-6 py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- About / Location -->
            <div>
                <div class="flex items-center gap-3 mb-5">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="NNSS" class="w-10 h-10 rounded-full object-cover border-2 border-white/30">
                    <div>
                        <p class="font-bold text-sm leading-tight">NNSS Ogbomoso</p>
                        <p class="text-blue-300 text-xs leading-tight">Est. in Service of the Nation</p>
                    </div>
                </div>
                <p class="text-blue-200 text-sm leading-relaxed">
                    Nigerian Navy Secondary School<br>
                    Iresa-Apa, PMB 4011<br>
                    Ogbomoso, Oyo State, Nigeria.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-bold text-sm uppercase tracking-wider mb-5 text-blue-100">Quick Links</h4>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-blue-300 text-sm hover:text-white transition-colors">Commandant's Office</a></li>
                    <li><a href="#" class="text-blue-300 text-sm hover:text-white transition-colors">Admission Info</a></li>
                    <li><a href="#" class="text-blue-300 text-sm hover:text-white transition-colors">PTA</a></li>
                    <li><a href="#" class="text-blue-300 text-sm hover:text-white transition-colors">News &amp; Events</a></li>
                    <li><a href="#" class="text-blue-300 text-sm hover:text-white transition-colors">Gallery</a></li>
                    <li><a href="/checkresult" class="text-blue-300 text-sm hover:text-white transition-colors">Check Result</a></li>
                </ul>
            </div>

            <!-- School Hours -->
            <div>
                <h4 class="font-bold text-sm uppercase tracking-wider mb-5 text-blue-100">School Hours</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-blue-300">Monday – Friday</span>
                        <span class="font-semibold text-white">07:00 – 18:00</span>
                    </div>
                    <div class="border-t border-white/10 pt-2"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-300">Saturday</span>
                        <span class="text-blue-400 italic">Closed</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-300">Sunday</span>
                        <span class="text-blue-400 italic">Closed</span>
                    </div>
                </div>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="font-bold text-sm uppercase tracking-wider mb-5 text-blue-100">Stay Updated</h4>
                <p class="text-blue-300 text-sm mb-4">Subscribe to receive school news and important announcements.</p>
                <div class="space-y-2">
                    <input type="email" placeholder="Your email address"
                        class="w-full px-3 py-2.5 rounded-lg bg-white/10 border border-white/20 text-sm text-white placeholder-blue-400 focus:outline-none focus:ring-2 focus:ring-white/30 transition-all">
                    <button class="w-full py-2.5 bg-white text-[#001a4d] rounded-lg text-sm font-bold hover:bg-blue-50 transition-colors">
                        Subscribe
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom copyright bar -->
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-blue-400">
            <p>&copy; {{ date('Y') }} NNSS Ogbomoso. All Rights Reserved.</p>
            <p>Designed &amp; Developed by <a href="https://www.facebook.com/aluuogbonna" target="_blank" rel="nofollow" class="text-white hover:text-blue-200 font-semibold transition-colors">Ugly-Soft</a></p>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button onclick="window.scrollTo({top:0,behavior:'smooth'})"
    id="backToTop"
    class="fixed bottom-6 right-6 w-10 h-10 bg-[#001a4d] text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-800 transition-all z-50 opacity-0 pointer-events-none"
    aria-label="Back to top">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
    </svg>
</button>

<script>
window.addEventListener('scroll', function() {
    const btn = document.getElementById('backToTop');
    if (window.scrollY > 300) {
        btn.classList.remove('opacity-0', 'pointer-events-none');
        btn.classList.add('opacity-100');
    } else {
        btn.classList.add('opacity-0', 'pointer-events-none');
        btn.classList.remove('opacity-100');
    }
});
</script>

</body>
</html>
