    </div><!-- end flex-1 content area -->

    <!-- Footer -->
    <footer class="shrink-0 border-t border-gray-100 bg-white px-6 py-4 no-print">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-400">
            <p>Designed &amp; Developed by <a href="https://www.facebook.com/aluuogbonna" target="_blank" rel="nofollow" class="text-blue-500 hover:text-blue-700">Ugly-Soft</a></p>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-gray-600 transition-colors">Terms &amp; Conditions</a>
                <a href="#" class="hover:text-gray-600 transition-colors">Privacy Policy</a>
            </div>
        </div>
    </footer>

</main>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    // Sidebar toggle
    document.addEventListener("DOMContentLoaded", function () {
        const toggleBtn = document.getElementById("sidebar-toggle");
        const closeBtn = document.getElementById("sidebar-close");
        const sidebar = document.getElementById("sidebarNav");
        const overlay = document.getElementById("sidebarOverlay");

        function openSidebar() {
            sidebar.classList.add("active");
            if (overlay) overlay.classList.remove("hidden");
        }

        function closeSidebar() {
            sidebar.classList.remove("active");
            if (overlay) overlay.classList.add("hidden");
        }

        window.closeSidebar = closeSidebar;

        if (toggleBtn) toggleBtn.addEventListener("click", openSidebar);
        if (closeBtn) closeBtn.addEventListener("click", closeSidebar);
        if (overlay) overlay.addEventListener("click", closeSidebar);
    });

    // Profile dropdown
    function toggleProfileDropdown() {
        const menu = document.getElementById("profileMenu");
        if (menu) menu.classList.toggle("hidden");
    }

    document.addEventListener("click", function (event) {
        const dropdown = document.getElementById("profileDropdown");
        const menu = document.getElementById("profileMenu");
        if (dropdown && menu && !dropdown.contains(event.target)) {
            menu.classList.add("hidden");
        }
    });
</script>

@stack('scripts')

</body>
</html>
