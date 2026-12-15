CREATE DATABASE IF NOT EXISTS find_it_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE find_it_db;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  college_id VARCHAR(50) NOT NULL UNIQUE,
  department VARCHAR(100) NOT NULL,
  year_name VARCHAR(30) NOT NULL,
  year VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('ID Cards'),('Wallets'),('Phones'),('Keys'),('Bags'),('Books'),
('Water Bottles'),('Electronic Accessories'),('Jewellery'),('Clothing'),('Other');

CREATE TABLE locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

INSERT INTO locations (name) VALUES
('Main Library'),('Security Office'),('College Canteen'),('Academic Block'),
('Auditorium'),('Sports Complex'),('Parking Area'),('Hostel');

CREATE TABLE items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  report_id VARCHAR(20) NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  report_type ENUM('lost','found') NOT NULL,
  name VARCHAR(150) NOT NULL,
  item_name VARCHAR(150) NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  colour VARCHAR(60),
  public_description TEXT,
  private_description TEXT,
  lost_or_found_date DATE NOT NULL,
  report_date DATE NOT NULL,
  location_id INT UNSIGNED,
  location_name VARCHAR(150),
  location_text VARCHAR(255),
  current_location VARCHAR(120),
  current_location_confirmed TINYINT(1) NOT NULL DEFAULT 0,
  photo VARCHAR(255),
  additional_info TEXT,
  status VARCHAR(30) NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (location_id) REFERENCES locations(id),
  INDEX idx_item_search (item_name, report_type, status),
  INDEX idx_item_date (report_date)
) ENGINE=InnoDB;

CREATE TABLE claims (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  claim_id VARCHAR(30) NOT NULL UNIQUE,
  item_id INT UNSIGNED NOT NULL,
  claimant_id INT UNSIGNED NOT NULL,
  ownership_description TEXT NOT NULL,
  proof_details TEXT,
  status ENUM('Pending','Accepted','Rejected','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (claimant_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY active_claim (item_id, claimant_id)
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  item_id INT UNSIGNED,
  subject VARCHAR(150),
  body TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  link VARCHAR(255),
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_notifications (user_id, is_read)
) ENGINE=InnoDB;

CREATE TABLE item_matches (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lost_item_id INT UNSIGNED NOT NULL,
  found_item_id INT UNSIGNED NOT NULL,
  match_score TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (lost_item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (found_item_id) REFERENCES items(id) ON DELETE CASCADE,
  UNIQUE KEY pair_match (lost_item_id, found_item_id)
) ENGINE=InnoDB;

CREATE TABLE return_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_id INT UNSIGNED NOT NULL,
  claim_id INT UNSIGNED,
  returned_by INT UNSIGNED NOT NULL,
  received_by INT UNSIGNED NOT NULL,
  return_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  verification_notes TEXT,
  feedback TEXT,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (claim_id) REFERENCES claims(id) ON DELETE SET NULL,
  FOREIGN KEY (returned_by) REFERENCES users(id),
  FOREIGN KEY (received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE admin_activity_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  action VARCHAR(255) NOT NULL,
  target_type VARCHAR(50),
  target_id INT UNSIGNED,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
