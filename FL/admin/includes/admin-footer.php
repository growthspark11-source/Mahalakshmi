</div> <!-- End Page Content -->

<!-- Admin Footer -->
<footer class="mt-auto border-t border-gray-200 bg-white py-6 px-8 text-center md:text-left">
    <p class="text-sm text-gray-500">
        &copy; <?php echo date("Y"); ?> <span class="text-teal-600 font-medium">Mahalaxmi Enterprises</span>. Designed
        by <a href="https://www.technove24.com" target="_blank"
            class="text-teal-600 hover:text-teal-700 font-medium transition-colors">Technove24</a>.
    </p>
</footer>

</main> <!-- End Main Content -->

<script>
    // Mobile Sidebar Toggle Logic
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed'); // Ensure it stays fixed on mobile
        overlay.classList.toggle('hidden');
    }

    mobileBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>
</body>

</html>