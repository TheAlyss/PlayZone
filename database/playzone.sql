-- =====================================================================
-- PlayZone - PS5 Gaming Lounge Booking Portal (ICT600 Group Project)
--
-- HOW TO USE
--   1. Create an empty database (localhost: playzone_db).
--   2. Select it in phpMyAdmin, open Import, choose this file.
--   Importing again resets every table to the sample data below.
--
-- SAMPLE ACCOUNTS (for testing only - change the admin password on hosting)
--   Admin              admin      / password123
--   Personal customer  haziq      / password123
--   Personal customer  aimar      / password123
--   Personal customer  aiman      / password123 (no bookings yet)
--   Corporate customer technova   / password123
--   (every sample account uses password123)
-- =====================================================================

SET NAMES utf8mb4;

-- Child tables are dropped first because of the foreign keys.
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS facilities;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------------------
-- users: admin and customers share one table, separated by role.
-- customer_type, date_of_birth and company_name stay NULL when not applicable.
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL,
    phone         VARCHAR(15)  NOT NULL,
    customer_type ENUM('Personal','Corporate') NULL,
    date_of_birth DATE         NULL,
    company_name  VARCHAR(100) NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- facilities: units = how many bookings can run in the same time slot.
-- ---------------------------------------------------------------------
CREATE TABLE facilities (
    facility_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50)  NOT NULL,
    units       INT UNSIGNED NOT NULL,
    description TEXT         NOT NULL,
    image       VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- packages: price is for one 2-hour session.
-- privileges holds one privilege per line.
-- ---------------------------------------------------------------------
CREATE TABLE packages (
    package_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(50)   NOT NULL,
    price          DECIMAL(8,2)  NOT NULL,
    facility_id    INT UNSIGNED  NOT NULL,
    corporate_only TINYINT(1)    NOT NULL DEFAULT 0,
    privileges     TEXT          NOT NULL,
    CONSTRAINT fk_packages_facility FOREIGN KEY (facility_id) REFERENCES facilities (facility_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- bookings: amount is copied from packages.price when booking, so old
-- revenue does not change if the price changes later.
-- ---------------------------------------------------------------------
CREATE TABLE bookings (
    booking_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id        INT UNSIGNED NOT NULL,
    package_id     INT UNSIGNED NOT NULL,
    booking_date   DATE         NOT NULL,
    start_time     TIME         NOT NULL,
    amount         DECIMAL(8,2) NOT NULL,
    booking_status ENUM('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
    payment_status ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
    created_at     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_bookings_slot (package_id, booking_date, start_time),
    CONSTRAINT fk_bookings_user    FOREIGN KEY (user_id)    REFERENCES users (user_id),
    CONSTRAINT fk_bookings_package FOREIGN KEY (package_id) REFERENCES packages (package_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- payments: UNIQUE booking_id stops a booking from being paid twice.
-- The foreign key stops a paid booking from being deleted.
-- ---------------------------------------------------------------------
CREATE TABLE payments (
    payment_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id     INT UNSIGNED NOT NULL UNIQUE,
    bank_name      VARCHAR(50)  NOT NULL,
    account_holder VARCHAR(100) NOT NULL,
    paid_at        DATETIME     NOT NULL,
    CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings (booking_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- SAMPLE DATA
-- =====================================================================

INSERT INTO users (user_id, username, password, role, full_name, email, phone, customer_type, date_of_birth, company_name, created_at) VALUES
(1, 'admin',     '$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke',  'admin',    'PlayZone Admin',   'admin@playzone.test',    '0312345678',  NULL,        NULL,         NULL,                   NOW() - INTERVAL 60 DAY),
(2, 'haziq',     '$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke', 'customer', 'Haziq',        'haziq@example.com',        '0121112233',  'Personal',  '2003-05-12', NULL,                   NOW() - INTERVAL 30 DAY),
(3, 'aimar',      '$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke', 'customer', 'Aimar',   'aimar@example.com',       '0132223344',  'Personal',  '1990-08-21', NULL,                   NOW() - INTERVAL 28 DAY),
(4, 'aiman',     '$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke', 'customer', 'Aiman',   'aiman@example.com',      '0143334455',  'Personal',  '2008-01-30', NULL,                   NOW() - INTERVAL 5 DAY),
(5, 'technova',  '$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke', 'customer', 'Farah Aziz',       'farah@technova.example', '0164445566',  'Corporate', NULL,         'TechNova Sdn Bhd',     NOW() - INTERVAL 25 DAY),
(6, 'majukreatif','$2y$10$YI05//.rc1/5LIsz5l1AJu3zzv5FsxB3yxUiQ8mkjO9ljT9Gm6gke','customer', 'Jason Lim',        'jason@maju.example',     '0175556677',  'Corporate', NULL,         'Maju Kreatif Sdn Bhd', NOW() - INTERVAL 20 DAY);

INSERT INTO facilities (facility_id, name, units, description, image) VALUES
(1, 'Standard Station', 4, 'Open-area PS5 station with a 43-inch TV and two controllers. Good for a quick match with a friend.', 'standard-station.jpg'),
(2, 'VIP Room',         2, 'Private room with a 65-inch TV, sofa and four controllers.', 'vip-room.jpg'),
(3, 'Family Zone',      2, 'Roomy corner with a sofa, two TVs and family-friendly games for parents and children.', 'family-zone.jpg'),
(4, 'Tournament Arena', 1, 'Dedicated hall for company events, with space for up to 16 players and a big screen for the final.', 'tournament-arena.jpg'),
(5, 'Racing Sim',       1, 'Steering wheel, pedals and bucket seat. Included in the Premium VIP package.', 'racing-sim.jpg');

INSERT INTO packages (package_id, name, price, facility_id, corporate_only, privileges) VALUES
(1, 'Standard',             15.00,  1, 0, 'Up to 2 players\nFull game library\n2 controllers'),
(2, 'Premium VIP',          30.00,  2, 0, 'Up to 4 players\nPrivate room with 65-inch TV\n4 controllers\n30-minute Racing Sim session\nFree drinks'),
(3, 'Family Bundle',        25.00,  3, 0, 'Up to 5 players\nFamily-friendly games\nFree snack set'),
(4, 'Corporate Tournament', 150.00, 4, 1, 'Up to 16 players\nTournament bracket run by our staff\nTrophy for the winner\nRefreshments');

-- Dates are relative to the import day, so there are always past and upcoming bookings.
INSERT INTO bookings (booking_id, user_id, package_id, booking_date, start_time, amount, booking_status, payment_status, created_at) VALUES
(1,  2, 1, CURDATE() - INTERVAL 14 DAY, '14:00:00', 15.00,  'Completed', 'Paid',   NOW() - INTERVAL 16 DAY),
(2,  3, 3, CURDATE() - INTERVAL 12 DAY, '10:00:00', 25.00,  'Completed', 'Paid',   NOW() - INTERVAL 15 DAY),
(3,  5, 4, CURDATE() - INTERVAL 10 DAY, '18:00:00', 150.00, 'Completed', 'Paid',   NOW() - INTERVAL 14 DAY),
(4,  2, 2, CURDATE() - INTERVAL 7 DAY,  '20:00:00', 30.00,  'Completed', 'Paid',   NOW() - INTERVAL 9 DAY),
(5,  3, 1, CURDATE() - INTERVAL 3 DAY,  '16:00:00', 15.00,  'Cancelled', 'Unpaid', NOW() - INTERVAL 6 DAY),
(6,  6, 4, CURDATE() + INTERVAL 3 DAY,  '14:00:00', 150.00, 'Confirmed', 'Paid',   NOW() - INTERVAL 4 DAY),
(7,  2, 3, CURDATE() + INTERVAL 4 DAY,  '12:00:00', 25.00,  'Confirmed', 'Paid',   NOW() - INTERVAL 3 DAY),
(8,  3, 2, CURDATE() + INTERVAL 5 DAY,  '20:00:00', 30.00,  'Confirmed', 'Paid',   NOW() - INTERVAL 2 DAY),
(9,  5, 2, CURDATE() + INTERVAL 6 DAY,  '18:00:00', 30.00,  'Pending',   'Unpaid', NOW() - INTERVAL 1 DAY),
(10, 2, 1, CURDATE() + INTERVAL 7 DAY,  '16:00:00', 15.00,  'Pending',   'Unpaid', NOW() - INTERVAL 1 DAY);

-- Only Paid bookings have a payment row.
INSERT INTO payments (booking_id, bank_name, account_holder, paid_at) VALUES
(1, 'Maybank',     'Haziq',            NOW() - INTERVAL 16 DAY),
(2, 'CIMB Bank',   'Aimar',       NOW() - INTERVAL 15 DAY),
(3, 'RHB Bank',    'TechNova Sdn Bhd',     NOW() - INTERVAL 14 DAY),
(4, 'Maybank',     'Haziq',            NOW() - INTERVAL 9 DAY),
(6, 'Public Bank', 'Maju Kreatif Sdn Bhd', NOW() - INTERVAL 4 DAY),
(7, 'Maybank',     'Haziq',            NOW() - INTERVAL 3 DAY),
(8, 'CIMB Bank',   'Aimar',       NOW() - INTERVAL 2 DAY);
