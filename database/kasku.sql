CREATE DATABASE IF NOT EXISTS kasku_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kasku_db;

CREATE TABLE IF NOT EXISTS transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    transaction_date DATE NOT NULL,
    category VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    type ENUM('masuk', 'keluar') NOT NULL,
    amount BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO transactions
    (transaction_date, category, description, type, amount)
VALUES
    (CURDATE(), 'Iuran kelas', 'Contoh iuran kas', 'masuk', 25000),
    (CURDATE(), 'Konsumsi', 'Contoh pembelian air mineral', 'keluar', 5000);
