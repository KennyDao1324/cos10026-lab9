-- COS10026 Lab 09: import into MySQL/MariaDB using phpMyAdmin.
CREATE DATABASE IF NOT EXISTS exhibition_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exhibition_db;

CREATE TABLE IF NOT EXISTS cars (
  car_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  make VARCHAR(25) NOT NULL,
  model VARCHAR(40) NOT NULL,
  price FLOAT NOT NULL,
  yom INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fixed IDs allow repeat imports without adding duplicate sample records.
INSERT INTO cars (car_id, make, model, price, yom) VALUES
  (1, 'Holden', 'Astra', 14000, 2009),
  (2, 'BMW', 'X3', 35000, 2010),
  (3, 'Ford', 'Falcon', 39000, 2013),
  (4, 'Toyota', 'Corolla', 20000, 2012),
  (5, 'Holden', 'Commodore', 28000, 2009)
ON DUPLICATE KEY UPDATE car_id = VALUES(car_id);
