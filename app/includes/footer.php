</main>
<footer class="site-footer<?= !empty($isWelcomePage) ? ' welcome-footer' : '' ?>">
    <div class="container text-center small">
        <div>SMK PGRI 2 Ponorogo - Penerimaan Peserta Didik Baru</div>
        <div>&copy; 2026 PPDB SMK PGRI 2 Ponorogo. All Rights Reserved.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(url('assets/js/validasi.js')) ?>"></script>
<script src="<?= e(url('assets/js/script.js')) ?>"></script>
<?php if (strpos((string)($_SERVER['PHP_SELF'] ?? ''), '/admin/') !== false): ?><script src="<?= e(url('assets/js/admin.js')) ?>"></script><?php endif; ?>
</body>
</html>
