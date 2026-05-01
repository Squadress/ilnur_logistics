<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = SITE_NAME . ' - ' . raw_t('about');
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container narrow">
        <div class="glass-card content-card">
            <h1><?= t('about_title') ?></h1>
            <p><?= t('about_text') ?></p>
            <h2><?= t('mission_title') ?></h2>
            <p><?= t('mission_text') ?></p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
