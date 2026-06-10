        </main>

        <footer class="main-footer">
            <div class="footer-top">
                <div class="footer-brand">
                    <p>&copy; 2026 SMKS Musda Perbaungan. Dikembangkan untuk efisiensi akademik.</p>
                </div>
                <div class="footer-links">
                    <a href="#kebijakan">Kebijakan Privasi</a>
                    <a href="#syarat">Syarat & Ketentuan</a>
                    <a href="#kontak">Kontak Sekolah</a>
                </div>
            </div>
            
        </footer>

    </div>

    <script>
        const navItems = document.querySelectorAll('.sidebar-menu .nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function() {
                navItems.forEach(innerItem => innerItem.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>