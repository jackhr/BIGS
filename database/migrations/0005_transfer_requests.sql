-- site/0005_transfer_requests.sql — every taxi and VIP escort request sent from the site (app/data/forms.php), as
-- it was sent. The old site only emailed them; they are emailed still and listed in the admin under Requests.
-- Rental bookings are not here: they are made and kept in HQ Rentals. Only adds a table: the old site never reads it.

CREATE TABLE transfer_requests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL,
    kind VARCHAR(8) NOT NULL,                           -- taxi, vip
    status VARCHAR(12) NOT NULL DEFAULT 'new',          -- new, confirmed, cancelled
    status_changed_at DATETIME NULL DEFAULT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL DEFAULT '',
    pickup_from VARCHAR(200) NOT NULL,
    destination VARCHAR(200) NOT NULL,
    ride_date DATE NOT NULL,
    ride_time TIME NOT NULL,
    passengers TINYINT UNSIGNED NOT NULL,
    details TEXT NOT NULL,
    ip VARCHAR(45) NOT NULL DEFAULT '',
    KEY transfer_requests_created (created_at),
    KEY transfer_requests_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
