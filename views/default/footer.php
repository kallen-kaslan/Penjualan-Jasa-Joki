</div>
    <!-- End Wrapper -->
    
    <!-- Footer -->
    <footer class="bg-white text-center py-3 mt-5">
        <div class="container">
            <span class="text-muted">
                &copy; <?= date('Y') ?> Sistem Penjoki. All rights reserved.
            </span>
        </div>
    </footer>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        const sidebar = document.getElementById('sidebar');

        sidebar.addEventListener('mouseenter', () => {
            document.body.style.marginLeft = '260px';
        });

        sidebar.addEventListener('mouseleave', () => {
            document.body.style.marginLeft = '80px';
        });
        // Auto-hide alerts after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
        
        // Konfirmasi delete
        function confirmDelete(message) {
            return confirm(message || 'Yakin ingin menghapus data ini?');
        }
        
        // Format rupiah input
        function formatRupiahInput(input) {
            let value = input.value.replace(/\D/g, '');
            input.value = new Intl.NumberFormat('id-ID').format(value);
        }
        
        // CSRF token untuk AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
</body>
</html>