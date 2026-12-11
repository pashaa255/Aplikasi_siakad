USE db_siakad;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'dosen') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB;

INSERT INTO users (username, password_hash, nama_lengkap, role)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Prodi', 'admin')
ON DUPLICATE KEY UPDATE nama_lengkap = VALUES(nama_lengkap);
