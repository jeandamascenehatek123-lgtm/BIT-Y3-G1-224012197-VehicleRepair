-- Online Vehicle Repair Shop - schema (3NF)
CREATE DATABASE IF NOT EXISTS vehicle_repair CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vehicle_repair;

DROP TABLE IF EXISTS repair_jobs;
DROP TABLE IF EXISTS vehicles;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','mechanic','customer') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE customers (
  customer_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name   VARCHAR(100) NOT NULL,
  phone       VARCHAR(20)  NOT NULL,
  email       VARCHAR(120) NOT NULL,
  PRIMARY KEY (customer_id),
  UNIQUE KEY uq_customers_email (email)
) ENGINE=InnoDB;

CREATE TABLE vehicles (
  vehicle_id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id INT UNSIGNED NOT NULL,
  plate_no    VARCHAR(15)  NOT NULL,
  model       VARCHAR(60)  NOT NULL,
  year        SMALLINT UNSIGNED NOT NULL,
  PRIMARY KEY (vehicle_id),
  UNIQUE KEY uq_vehicles_plate (plate_no),
  KEY idx_vehicles_customer (customer_id),
  CONSTRAINT fk_vehicles_customer FOREIGN KEY (customer_id)
    REFERENCES customers (customer_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE repair_jobs (
  job_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  vehicle_id  INT UNSIGNED NOT NULL,
  mechanic_id INT UNSIGNED NULL,
  description TEXT         NOT NULL,
  cost        DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  status      ENUM('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (job_id),
  KEY idx_jobs_vehicle (vehicle_id),
  KEY idx_jobs_mechanic (mechanic_id),
  CONSTRAINT fk_jobs_vehicle  FOREIGN KEY (vehicle_id)  REFERENCES vehicles (vehicle_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_jobs_mechanic FOREIGN KEY (mechanic_id) REFERENCES users (user_id)       ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;
