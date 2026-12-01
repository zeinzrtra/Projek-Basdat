        </main>

        <footer class="bg-white border-t border-slate-200 mt-auto py-4 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>
                    Praktikum Basis Data &bull; Kelompok 5 (P1) IPB University
                </div>
                <div class="flex items-center gap-2">
                    <span>Naura Dwi K.</span> &bull;
                    <span>M. Irham F.</span> &bull;
                    <span class="font-medium text-slate-800">Zeindra Raja A.</span>
                </div>
            </div>
        </footer>
    </div><!-- Penutup wrapper kanan (flex-1) -->

    <script>
        function konfirmasiHapus(pesan, url) {
            if (confirm(pesan || 'Yakin ingin menghapus data ini?')) {
                window.location.href = url;
            }
            return false;
        }

        // Handler buka/tutup sidebar di layar mobile
        const sidebar = document.getElementById('sidebar-menu');
        const overlay = document.getElementById('sidebar-overlay');
        const btnToggle = document.getElementById('btn-toggle-sidebar');
        const btnClose = document.getElementById('btn-close-sidebar');

        function toggleSidebar() {
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full');
            if (overlay) overlay.classList.toggle('hidden');
        }

        btnToggle?.addEventListener('click', toggleSidebar);
        btnClose?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);
    </script>
</body>

</html>
