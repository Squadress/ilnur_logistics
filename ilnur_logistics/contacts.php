<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = SITE_NAME . ' - ' . raw_t('contacts');
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container narrow">
        <div class="glass-card content-card">
            <h1><?= t('contact_title') ?></h1>
            <p><?= t('contact_text') ?></p>
            <div class="contact-list">
                <div><strong><?= t('address') ?>:</strong> Pavlodar, Kazakhstan, Lomova 64</div>
                <div><strong><?= t('phone') ?>:</strong> +7 (707) 680 5926</div>
                <div><strong><?= t('email') ?>:</strong> info@ilnurlogistics.kz</div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
