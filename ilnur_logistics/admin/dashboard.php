<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$error = $_SESSION['admin_error'] ?? '';
$success = $_SESSION['admin_success'] ?? '';
unset($_SESSION['admin_error'], $_SESSION['admin_success']);

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM shipment_history WHERE shipment_id = {$id}");
    $mysqli->query("DELETE FROM shipments WHERE id = {$id}");
    redirect('dashboard.php');
}

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing = null;
if ($editId > 0) {
    $result = $mysqli->query("SELECT * FROM shipments WHERE id = {$editId} LIMIT 1");
    $editing = $result ? $result->fetch_assoc() : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_shipment'])) {
    $trackNumber = trim($_POST['track_number']);
    $senderName = trim($_POST['sender_name']);
    $recipientName = trim($_POST['recipient_name']);
    $status = trim($_POST['status']);
    $currentCityId = (int)$_POST['current_city_id'];
    $shipmentDate = $_POST['shipment_date'];
    $estimatedDelivery = $_POST['estimated_delivery'];
    $description = trim($_POST['description']);
    $shipmentId = (int)($_POST['shipment_id'] ?? 0);

    try {
        if ($shipmentId > 0) {
            $stmt = $mysqli->prepare("UPDATE shipments SET track_number=?, sender_name=?, recipient_name=?, status=?, current_city_id=?, shipment_date=?, estimated_delivery=?, description=? WHERE id=?");
            $stmt->bind_param('ssssisssi', $trackNumber, $senderName, $recipientName, $status, $currentCityId, $shipmentDate, $estimatedDelivery, $description, $shipmentId);
            $stmt->execute();
            $stmt->close();
            $_SESSION['admin_success'] = current_lang() === 'kk' ? 'Жүк сәтті жаңартылды.' : (current_lang() === 'en' ? 'Shipment updated successfully.' : 'Груз успешно обновлён.');
        } else {
            $stmt = $mysqli->prepare("INSERT INTO shipments (track_number, sender_name, recipient_name, status, current_city_id, shipment_date, estimated_delivery, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssisss', $trackNumber, $senderName, $recipientName, $status, $currentCityId, $shipmentDate, $estimatedDelivery, $description);
            $stmt->execute();
            $newShipmentId = $stmt->insert_id;
            $stmt->close();

            $comment = 'Shipment created in admin panel';
            $stmt = $mysqli->prepare("INSERT INTO shipment_history (shipment_id, city_id, status, event_date, comment) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('iisss', $newShipmentId, $currentCityId, $status, $shipmentDate, $comment);
            $stmt->execute();
            $stmt->close();
            $_SESSION['admin_success'] = current_lang() === 'kk' ? 'Жүк сәтті қосылды.' : (current_lang() === 'en' ? 'Shipment added successfully.' : 'Груз успешно добавлен.');
        }
        redirect('dashboard.php');
    } catch (mysqli_sql_exception $e) {
        if ((int)$e->getCode() === 1062) {
            $error = current_lang() === 'kk'
                ? 'Мұндай трек-нөмір бұрыннан бар. Бірегей трек-нөмір енгізіңіз.'
                : (current_lang() === 'en'
                    ? 'This tracking number already exists. Please enter a unique tracking number.'
                    : 'Такой трек-номер уже существует. Введите уникальный трек-номер.');
        } else {
            $error = current_lang() === 'kk'
                ? 'Жүктi сақтау кезінде қате пайда болды.'
                : (current_lang() === 'en'
                    ? 'An error occurred while saving the shipment.'
                    : 'Произошла ошибка при сохранении груза.');
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_history'])) {
    $shipmentId = (int)$_POST['shipment_id'];
    $cityId = (int)$_POST['city_id'];
    $status = trim($_POST['status']);
    $eventDate = $_POST['event_date'];
    $comment = trim($_POST['comment']);

    $stmt = $mysqli->prepare("INSERT INTO shipment_history (shipment_id, city_id, status, event_date, comment) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iisss', $shipmentId, $cityId, $status, $eventDate, $comment);
    $stmt->execute();
    $stmt->close();

    $stmt = $mysqli->prepare("UPDATE shipments SET current_city_id=?, status=? WHERE id=?");
    $stmt->bind_param('isi', $cityId, $status, $shipmentId);
    $stmt->execute();
    $stmt->close();

    redirect('dashboard.php?history=' . $shipmentId);
}

$cities = getCities($mysqli);
$shipments = $mysqli->query("SELECT s.*, c.name_ru AS city_name_ru, c.name_kk AS city_name_kk, c.name_en AS city_name_en FROM shipments s LEFT JOIN cities c ON s.current_city_id = c.id ORDER BY s.id DESC");
$historyShipmentId = isset($_GET['history']) ? (int)$_GET['history'] : 0;
$historyRows = $historyShipmentId ? getShipmentHistory($mysqli, $historyShipmentId) : [];
$pageTitle = SITE_NAME . ' - ' . raw_t('dashboard');
include __DIR__ . '/../includes/header.php';
?>
<section class="section admin-page">
    <div class="container admin-header">
        <div>
            <h1><?= t('dashboard') ?></h1>
            <p class="muted"><?= t('welcome_admin') ?></p>
        </div>
        <a href="logout.php" class="btn btn-secondary"><?= t('logout') ?></a>
    </div>

    <div class="container">
        <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert-success"><?= e($success) ?></div><?php endif; ?>
    </div>

    <div class="container card-grid two admin-grid">
        <div class="glass-card">
            <h2><?= $editing ? t('edit') . ': ' . e($editing['track_number']) : t('add_shipment') ?></h2>
            <form method="POST" class="admin-form">
                <input type="hidden" name="shipment_id" value="<?= e($editing['id'] ?? '') ?>">
                <label><?= t('track_number') ?></label>
                <input type="text" name="track_number" value="<?= e($editing['track_number'] ?? '') ?>" required>
                <label><?= t('sender') ?></label>
                <input type="text" name="sender_name" value="<?= e($editing['sender_name'] ?? '') ?>" required>
                <label><?= t('recipient') ?></label>
                <input type="text" name="recipient_name" value="<?= e($editing['recipient_name'] ?? '') ?>" required>
                <label><?= t('status') ?></label>
                <select name="status" required>
                    <?php foreach (['accepted', 'in_transit', 'out_for_delivery', 'delivered'] as $status): ?>
                        <option value="<?= e($status) ?>" <?= (($editing['status'] ?? '') === $status) ? 'selected' : '' ?>><?= e(getStatusLabel($status, current_lang())) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><?= t('current_city') ?></label>
                <select name="current_city_id" required>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= (int)$city['id'] ?>" <?= ((int)($editing['current_city_id'] ?? 0) === (int)$city['id']) ? 'selected' : '' ?>><?= e(getCityName($city, current_lang())) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><?= t('shipment_date') ?></label>
                <input type="date" name="shipment_date" value="<?= e($editing['shipment_date'] ?? date('Y-m-d')) ?>" required>
                <label><?= t('estimated_delivery') ?></label>
                <input type="date" name="estimated_delivery" value="<?= e($editing['estimated_delivery'] ?? date('Y-m-d')) ?>" required>
                <label><?= t('description') ?></label>
                <textarea name="description" rows="4"><?= e($editing['description'] ?? '') ?></textarea>
                <button type="submit" name="save_shipment" class="btn btn-primary btn-full"><?= t('save') ?></button>
            </form>
        </div>

        <div class="glass-card">
            <h2><?= t('add_history_event') ?></h2>
            <form method="POST" class="admin-form">
                <label><?= t('track_number') ?></label>
                <select name="shipment_id" required>
                    <?php $shipmentsForSelect = $mysqli->query("SELECT id, track_number FROM shipments ORDER BY id DESC"); ?>
                    <?php while ($shipment = $shipmentsForSelect->fetch_assoc()): ?>
                        <option value="<?= (int)$shipment['id'] ?>" <?= $historyShipmentId === (int)$shipment['id'] ? 'selected' : '' ?>><?= e($shipment['track_number']) ?></option>
                    <?php endwhile; ?>
                </select>
                <label><?= t('city') ?></label>
                <select name="city_id" required>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?= (int)$city['id'] ?>"><?= e(getCityName($city, current_lang())) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><?= t('status') ?></label>
                <select name="status" required>
                    <?php foreach (['accepted', 'in_transit', 'out_for_delivery', 'delivered'] as $status): ?>
                        <option value="<?= e($status) ?>"><?= e(getStatusLabel($status, current_lang())) ?></option>
                    <?php endforeach; ?>
                </select>
                <label><?= t('date') ?></label>
                <input type="date" name="event_date" value="<?= date('Y-m-d') ?>" required>
                <label><?= t('comment') ?></label>
                <textarea name="comment" rows="4" required></textarea>
                <button type="submit" name="save_history" class="btn btn-primary btn-full"><?= t('save') ?></button>
            </form>
        </div>
    </div>

    <div class="container section-gap">
        <div class="glass-card table-wrap">
            <h2><?= t('shipments') ?></h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?= t('track_number') ?></th>
                        <th><?= t('sender') ?></th>
                        <th><?= t('recipient') ?></th>
                        <th><?= t('status') ?></th>
                        <th><?= t('current_city') ?></th>
                        <th><?= t('actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $shipments->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= e($row['track_number']) ?></td>
                        <td><?= e($row['sender_name']) ?></td>
                        <td><?= e($row['recipient_name']) ?></td>
                        <td><span class="status-pill status-<?= e($row['status']) ?>"><?= e(getStatusLabel($row['status'], current_lang())) ?></span></td>
                        <td><?= e($row['city_name_' . current_lang()] ?? $row['city_name_ru']) ?></td>
                        <td class="action-links">
                            <a href="dashboard.php?edit=<?= (int)$row['id'] ?>"><?= t('edit') ?></a>
                            <a href="dashboard.php?history=<?= (int)$row['id'] ?>"><?= t('manage_history') ?></a>
                            <a href="dashboard.php?delete=<?= (int)$row['id'] ?>" onclick="return confirm('Delete shipment?')"><?= t('delete') ?></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($historyShipmentId): ?>
    <div class="container section-gap">
        <div class="glass-card table-wrap">
            <h2><?= t('manage_history') ?> #<?= (int)$historyShipmentId ?></h2>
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
                <?php foreach ($historyRows as $event): ?>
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
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
