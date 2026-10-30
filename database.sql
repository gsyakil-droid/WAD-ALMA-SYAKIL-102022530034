
CREATE DATABASE IF NOT EXISTS eventcraft;
USE eventcraft;

CREATE TABLE IF NOT EXISTS peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    institution VARCHAR(150),
    department VARCHAR(100),
    phone VARCHAR(25),
    email VARCHAR(100),
    event VARCHAR(150),
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
