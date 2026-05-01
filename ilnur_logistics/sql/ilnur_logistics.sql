CREATE DATABASE IF NOT EXISTS ilnur_logistics CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ilnur_logistics;

DROP TABLE IF EXISTS shipment_history;
DROP TABLE IF EXISTS shipments;
DROP TABLE IF EXISTS cities;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ru VARCHAR(100) NOT NULL,
    name_kk VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    map_x INT NOT NULL,
    map_y INT NOT NULL
);

CREATE TABLE shipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    track_number VARCHAR(50) NOT NULL UNIQUE,
    sender_name VARCHAR(120) NOT NULL,
    recipient_name VARCHAR(120) NOT NULL,
    status ENUM('accepted', 'in_transit', 'out_for_delivery', 'delivered') NOT NULL DEFAULT 'accepted',
    current_city_id INT NOT NULL,
    shipment_date DATE NOT NULL,
    estimated_delivery DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_shipments_city FOREIGN KEY (current_city_id) REFERENCES cities(id) ON UPDATE CASCADE
);

CREATE TABLE shipment_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    city_id INT NOT NULL,
    status ENUM('accepted', 'in_transit', 'out_for_delivery', 'delivered') NOT NULL,
    event_date DATE NOT NULL,
    comment VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_history_shipment FOREIGN KEY (shipment_id) REFERENCES shipments(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_history_city FOREIGN KEY (city_id) REFERENCES cities(id) ON UPDATE CASCADE
);

INSERT INTO admins (username, password) VALUES
('admin', '$2y$12$/h.v072i8.78C57VrpQ8E.PTNJpIWNUap7b2fL.A0rA0LMzVg25SG');

INSERT INTO cities (name_ru, name_kk, name_en, map_x, map_y) VALUES
('Алматы', 'Алматы', 'Almaty', 75, 70),
('Астана', 'Астана', 'Astana', 58, 32),
('Шымкент', 'Шымкент', 'Shymkent', 64, 78),
('Караганда', 'Қарағанды', 'Karaganda', 54, 45),
('Атырау', 'Атырау', 'Atyrau', 24, 52),
('Актау', 'Ақтау', 'Aktau', 12, 58),
('Павлодар', 'Павлодар', 'Pavlodar', 68, 25),
('Костанай', 'Қостанай', 'Kostanay', 43, 24);

INSERT INTO shipments (track_number, sender_name, recipient_name, status, current_city_id, shipment_date, estimated_delivery, description) VALUES
('ILN-2026-001', 'ТОО Азия Трейд', 'ИП Ержанов', 'in_transit', 4, '2026-04-12', '2026-04-21', 'Электроника и сопроводительные документы.'),
('ILN-2026-002', 'Mega Parts', 'Samat Logistics', 'out_for_delivery', 2, '2026-04-11', '2026-04-19', 'Автозапчасти для региональной доставки.'),
('ILN-2026-003', 'Global Textile', 'Asem Store', 'delivered', 1, '2026-04-08', '2026-04-16', 'Текстильная продукция в коробках.');

INSERT INTO shipment_history (shipment_id, city_id, status, event_date, comment) VALUES
(1, 1, 'accepted', '2026-04-12', 'Груз принят на складе в Алматы.'),
(1, 3, 'in_transit', '2026-04-13', 'Отправлен в сторону Шымкента.'),
(1, 4, 'in_transit', '2026-04-17', 'Прибыл в сортировочный узел Караганды.'),

(2, 5, 'accepted', '2026-04-11', 'Груз принят на складе в Атырау.'),
(2, 4, 'in_transit', '2026-04-14', 'Прошел транзит через Караганду.'),
(2, 2, 'out_for_delivery', '2026-04-19', 'Курьер доставляет груз по Астане.'),

(3, 6, 'accepted', '2026-04-08', 'Груз принят на складе в Актау.'),
(3, 5, 'in_transit', '2026-04-10', 'Доставлен в сортировочный центр Атырау.'),
(3, 1, 'delivered', '2026-04-16', 'Груз успешно доставлен получателю в Алматы.');
