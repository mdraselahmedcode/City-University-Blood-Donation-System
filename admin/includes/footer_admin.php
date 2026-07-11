<?php
    require_once __DIR__ . '/../../config/config.php';
    $currentYear = date('Y');
?>
<head>
    <link rel="stylesheet" href="<?= BASE_URL . '/admin/assets/css/footer_admin.css' ?>">
</head>

<footer class="footer">
    <div class="footer-bottom">
        &copy; <?= $currentYear ?> City University Blood Donation System. All rights reserved.
    </div>
</footer>

</body>
</html>