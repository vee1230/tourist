<?php
// admin/includes/footer.php
?>
        </div> <!-- End Main Content -->
    </div> <!-- End Admin Wrapper -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Admin Scripts can go here -->
    <script>
        // Dismiss multiple backdrop collapses if resizing
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                document.getElementById('adminSidebar').classList.remove('show');
            }
        });
    </script>
</body>
</html>
