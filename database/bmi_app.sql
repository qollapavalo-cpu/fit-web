CREATE DATABASE bmi_app_s CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE bmi_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    umur INT,
    jenis_kelamin ENUM('Laki-laki','Perempuan') DEFAULT 'Laki-laki',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bmi_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    berat FLOAT NOT NULL,
    tinggi FLOAT NOT NULL, -- cm
    bmi FLOAT NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
