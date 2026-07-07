</main>
<footer class="footer-restaurant py-4 mt-auto">
    <div class="container text-center text-white-50">
        <p class="mb-1">Smart Restaurant</p>
        <small>&copy; <?= date('Y') ?> Smart Restaurant. All rights reserved.</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<?php if (!empty($pageScripts)): foreach ((array)$pageScripts as $s): ?>
<script src="<?= BASE_URL ?>/js/<?= e($s) ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
