<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = SITE_NAME . ' - ' . raw_t('home');
$latest = $mysqli->query("SELECT s.*, c.name_ru AS city_name_ru, c.name_kk AS city_name_kk, c.name_en AS city_name_en FROM shipments s LEFT JOIN cities c ON s.current_city_id = c.id ORDER BY s.id DESC LIMIT 3");
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="pill">ILNUR Logistics</span>
            <h1><?= t('hero_title') ?></h1>
            <p><?= t('hero_subtitle') ?></p>
            <div class="hero-actions">
                <a href="tracking.php" class="btn btn-primary"><?= t('track_now') ?></a>
                <a href="about.php" class="btn btn-secondary"><?= t('learn_more') ?></a>
            </div>
            <div class="demo-box">
                <strong><?= t('demo_tracks') ?>:</strong>
                <span>ILN-2026-001</span>
                <span>ILN-2026-002</span>
                <span>ILN-2026-003</span>
            </div>
        </div>
        <div class="hero-card glass-card">
            <h3><?= t('find_cargo') ?></h3>
            <form action="tracking.php" method="GET">
                <input type="hidden" name="lang" value="<?= e(current_lang()) ?>">
                <label><?= t('enter_track_number') ?></label>
                <input type="text" name="track" placeholder="<?= t('track_placeholder') ?>" required>
                <button type="submit" class="btn btn-primary btn-full"><?= t('find_cargo') ?></button>
            </form>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2><?= t('advantages') ?></h2>
        <div class="card-grid three">
            <div class="glass-card info-card">
                <h3><?= t('adv1_title') ?></h3>
                <p><?= t('adv1_text') ?></p>
            </div>
            <div class="glass-card info-card">
                <h3><?= t('adv2_title') ?></h3>
                <p><?= t('adv2_text') ?></p>
            </div>
            <div class="glass-card info-card">
                <h3><?= t('adv3_title') ?></h3>
                <p><?= t('adv3_text') ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2><?= t('latest_shipments') ?></h2>
        <div class="table-wrap glass-card">
            <table>
                <thead>
                    <tr>
                        <th><?= t('track_number') ?></th>
                        <th><?= t('sender') ?></th>
                        <th><?= t('recipient') ?></th>
                        <th><?= t('status') ?></th>
                        <th><?= t('current_city') ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $latest->fetch_assoc()): ?>
                    <tr>
                        <td><a href="tracking.php?lang=<?= e(current_lang()) ?>&track=<?= e($row['track_number']) ?>"><?= e($row['track_number']) ?></a></td>
                        <td><?= e($row['sender_name']) ?></td>
                        <td><?= e($row['recipient_name']) ?></td>
                        <td><span class="status-pill status-<?= e($row['status']) ?>"><?= e(getStatusLabel($row['status'], current_lang())) ?></span></td>
                        <td><?= e($row['city_name_' . current_lang()] ?? $row['city_name_ru']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
