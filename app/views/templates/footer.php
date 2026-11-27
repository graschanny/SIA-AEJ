</div> <!-- Menutup tag .container-fluid px-3 yang dibuka di header.php -->

    <!-- Bootstrap 5 JS Bundle dengan Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Jam Digital Real-time di Header -->
    <script>
        function updateSIAClock() {
            const clockEl = document.getElementById('realtime-clock');
            if (!clockEl) return;
            const now = new Date();
            const optionsDate = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', optionsDate);
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            clockEl.textContent = `${dateStr} | ${timeStr} WIB`;
        }
        setInterval(updateSIAClock, 1000);
        updateSIAClock();

        // Inisialisasi semua tooltip Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>