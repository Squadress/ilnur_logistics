<?php
require_once __DIR__ . '/db.php';

function getCities(mysqli $mysqli): array
{
    $result = $mysqli->query("SELECT * FROM cities ORDER BY name_ru ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getCityName(array $city, string $lang): string
{
    $field = 'name_' . $lang;
    return $city[$field] ?? $city['name_ru'] ?? '';
}

function getStatusLabel(string $status, string $lang): string
{
    $map = [
        'accepted' => [
            'ru' => 'Принят на складе',
            'kk' => 'Қоймада қабылданды',
            'en' => 'Accepted at warehouse',
        ],
        'in_transit' => [
            'ru' => 'В пути',
            'kk' => 'Жолда',
            'en' => 'In transit',
        ],
        'out_for_delivery' => [
            'ru' => 'Доставляется',
            'kk' => 'Жеткізілу үстінде',
            'en' => 'Out for delivery',
        ],
        'delivered' => [
            'ru' => 'Доставлен',
            'kk' => 'Жеткізілді',
            'en' => 'Delivered',
        ],
    ];

    return $map[$status][$lang] ?? $status;
}

function getShipmentByTrack(mysqli $mysqli, string $trackNumber): ?array
{
    $stmt = $mysqli->prepare("SELECT s.*, c.name_ru AS city_name_ru, c.name_kk AS city_name_kk, c.name_en AS city_name_en, c.map_x, c.map_y
        FROM shipments s
        LEFT JOIN cities c ON s.current_city_id = c.id
        WHERE s.track_number = ? LIMIT 1");
    $stmt->bind_param('s', $trackNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $shipment = $result->fetch_assoc();
    $stmt->close();
    return $shipment ?: null;
}

function getShipmentHistory(mysqli $mysqli, int $shipmentId): array
{
    $stmt = $mysqli->prepare("SELECT h.*, c.name_ru, c.name_kk, c.name_en
        FROM shipment_history h
        LEFT JOIN cities c ON h.city_id = c.id
        WHERE h.shipment_id = ?
        ORDER BY h.event_date ASC, h.id ASC");
    $stmt->bind_param('i', $shipmentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}
