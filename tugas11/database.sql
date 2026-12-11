CREATE DATABASE IF NOT EXISTS datatugas11
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE datatugas11;

CREATE TABLE IF NOT EXISTS multimedia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(50),
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
