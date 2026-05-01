<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = SITE_NAME . ' - ' . raw_t('tracking');
$track = trim($_GET['track'] ?? '');
$shipment = null;
$history = [];
$cities = getCities($mysqli);
if ($track !== '') {
    $shipment = getShipmentByTrack($mysqli, $track);
    if ($shipment) {
        $history = getShipmentHistory($mysqli, (int)$shipment['id']);
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <h1><?= t('tracking') ?></h1>
        <div class="glass-card search-card">
            <form action="tracking.php" method="GET" class="track-form-inline">
                <input type="hidden" name="lang" value="<?= e(current_lang()) ?>">
                <input type="text" name="track" value="<?= e($track) ?>" placeholder="<?= t('track_placeholder') ?>" required>
                <button type="submit" class="btn btn-primary"><?= t('find_cargo') ?></button>
            </form>
            <p class="muted"><?= t('search_tip') ?></p>
        </div>

        <?php if ($track !== '' && !$shipment): ?>
            <div class="glass-card alert-error">
                <strong><?= t('shipment_not_found') ?></strong>
            </div>
        <?php endif; ?>

        <?php if ($shipment): ?>
            <div class="card-grid two section-gap">
                <div class="glass-card">
                    <h2><?= t('tracking_result') ?></h2>
                    <div class="details-grid">
                        <div><span><?= t('track_number') ?></span><strong><?= e($shipment['track_number']) ?></strong></div>
                        <div><span><?= t('sender') ?></span><strong><?= e($shipment['sender_name']) ?></strong></div>
                        <div><span><?= t('recipient') ?></span><strong><?= e($shipment['recipient_name']) ?></strong></div>
                        <div><span><?= t('status') ?></span><strong class="status-pill status-<?= e($shipment['status']) ?>"><?= e(getStatusLabel($shipment['status'], current_lang())) ?></strong></div>
                        <div><span><?= t('current_city') ?></span><strong><?= e($shipment['city_name_' . current_lang()] ?? $shipment['city_name_ru']) ?></strong></div>
                        <div><span><?= t('shipment_date') ?></span><strong><?= e($shipment['shipment_date']) ?></strong></div>
                        <div><span><?= t('estimated_delivery') ?></span><strong><?= e($shipment['estimated_delivery']) ?></strong></div>
                        <div><span><?= t('description') ?></span><strong><?= e($shipment['description']) ?></strong></div>
                    </div>
                </div>

                <div class="glass-card map-card">
                    <h2><?= t('demo_map') ?></h2>
                    <div class="demo-map">
                        <?php foreach ($cities as $city):
                            $isActive = (int)$shipment['current_city_id'] === (int)$city['id']; ?>
                            <div class="map-point <?= $isActive ? 'active' : '' ?>" style="left: <?= (int)$city['map_x'] ?>%; top: <?= (int)$city['map_y'] ?>%;">
                                <span><?= e(getCityName($city, current_lang())) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="muted"><?= t('map_note') ?></p>
                </div>
            </div>

            <div class="glass-card section-gap">
                <h2><?= t('history') ?></h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th><?= t('date') ?></th>
                                <th><?= t('city') ?></th>
                                <th><?= t('status') ?></th>
                                <th><?= t('comment') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($history as $event): ?>
                            <tr>
                                <td><?= e($event['event_date']) ?></td>
                                <td><?= e($event['name_' . current_lang()] ?? $event['name_ru']) ?></td>
                                <td><span class="status-pill status-<?= e($event['status']) ?>"><?= e(getStatusLabel($event['status'], current_lang())) ?></span></td>
                                <td><?= e($event['comment']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
