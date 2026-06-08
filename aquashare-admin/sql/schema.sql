-- AquaShare Buea — Admin module database schema
-- MySQL 5.7+ / MariaDB 10.3+
-- Scope: Dirty-South, Buea

CREATE DATABASE IF NOT EXISTS aquashare_buea
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aquashare_buea;

-- ---------------------------------------------------------------
-- Admin accounts (separate from end-users; managed by superadmin)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name     VARCHAR(120) NOT NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- End-users (community members who request water)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NOT NULL UNIQUE,
  phone      VARCHAR(30),
  location   VARCHAR(120) DEFAULT 'Dirty-South, Buea',
  status     ENUM('active','suspended') NOT NULL DEFAULT 'active',
  joined_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Suppliers (water vendors / distributors)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS suppliers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  business   VARCHAR(150) NOT NULL,
  owner      VARCHAR(120) NOT NULL,
  email      VARCHAR(190) NOT NULL UNIQUE,
  phone      VARCHAR(30),
  area       VARCHAR(120) DEFAULT 'Dirty-South, Buea',
  status     ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  joined_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Water requests
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS requests (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NOT NULL,
  liters      INT UNSIGNED NOT NULL,
  status      ENUM('pending','accepted','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)     REFERENCES users(id)     ON DELETE CASCADE,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Reviews (users rate suppliers)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reviews (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,
  comment     TEXT,
  hidden      TINYINT(1) NOT NULL DEFAULT 0,
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)     REFERENCES users(id)     ON DELETE CASCADE,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Complaints (users report problems)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS complaints (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  subject     VARCHAR(190) NOT NULL,
  description TEXT NOT NULL,
  status      ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Seed data
-- ---------------------------------------------------------------
-- Default admin login:  admin@aquashare.cm  /  admin123
INSERT INTO admins (email, password_hash, full_name) VALUES
('admin@aquashare.cm', '$2b$10$VMPbNWC.kJzZSL5J7RLpSuXuN8gc1ca5OpjFzwH6CJ2ipPMWexu5i', 'Super Admin');

INSERT INTO users (name, email, phone, location, status) VALUES
('Akwa Mbella',   'akwa@example.com',    '+237 670 112 233', 'Dirty-South, Buea', 'active'),
('Tabi Eyong',    'tabi.e@example.com',  '+237 671 445 992', 'Dirty-South, Buea', 'active'),
('Ngu Forba',     'ngu.f@example.com',   '+237 698 003 411', 'Dirty-South, Buea', 'suspended'),
('Ayuk Nkongho',  'ayuk.n@example.com',  '+237 677 220 110', 'Dirty-South, Buea', 'active'),
('Esoh Manka''a', 'esoh@example.com',    '+237 695 880 044', 'Dirty-South, Buea', 'active'),
('Limunga Bate',  'limunga@example.com', '+237 681 991 220', 'Dirty-South, Buea', 'active'),
('Mbu Tanyi',     'mbu.t@example.com',   '+237 672 553 718', 'Dirty-South, Buea', 'active'),
('Sirri Ngum',    'sirri@example.com',   '+237 690 117 822', 'Dirty-South, Buea', 'active');

INSERT INTO suppliers (business, owner, email, phone, area, status) VALUES
('Mount Cameroon Springs',  'Achu Eric',   'mcs@example.com',     '+237 670 990 100', 'Dirty-South, Buea', 'approved'),
('Crystal Drop Co.',        'Mary Enow',   'crystal@example.com', '+237 671 220 339', 'Dirty-South, Buea', 'approved'),
('FreshFlow Buea',          'Pius Tabe',   'fresh@example.com',   '+237 698 441 220', 'Dirty-South, Buea', 'pending'),
('Hilltop Water Hub',       'Akem Linda',  'hilltop@example.com', '+237 677 553 010', 'Dirty-South, Buea', 'approved'),
('AquaPlus Services',       'Bessem John', 'aquaplus@example.com','+237 695 117 880', 'Dirty-South, Buea', 'rejected'),
('BlueSpring Distribution', 'Tata Frida',  'bluespring@example.com','+237 681 224 559','Dirty-South, Buea', 'pending');

INSERT INTO requests (user_id, supplier_id, liters, status) VALUES
(1, 2, 200,  'pending'),
(2, 1, 40,   'accepted'),
(5, 4, 100,  'completed'),
(7, 3, 1000, 'pending'),
(6, 2, 60,   'completed'),
(8, 1, 20,   'cancelled'),
(4, 4, 80,   'accepted');

INSERT INTO reviews (user_id, supplier_id, rating, comment, hidden) VALUES
(1, 1, 5, 'Always on time, water tastes great.', 0),
(2, 2, 4, 'Good service, slight delay last week.', 0),
(3, 4, 1, 'Terrible. Garbage company.', 0),
(5, 3, 3, 'Average — drivers could be friendlier.', 0);

INSERT INTO complaints (user_id, subject, description, status) VALUES
(4, 'Late delivery',  'Order placed 3 days ago, still not delivered.', 'open'),
(6, 'Wrong quantity', 'Received 40L instead of 60L paid for.',         'in_progress'),
(8, 'Water quality',  'Cloudy water in last delivery.',                'resolved');
