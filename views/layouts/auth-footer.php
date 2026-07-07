</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
<?php if (!empty($pageScripts)): foreach ((array)$pageScripts as $s): ?>
<script src="<?= BASE_URL ?>/js/<?= e($s) ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
