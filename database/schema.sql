CREATE DATABASE IF NOT EXISTS certificate_verification;

USE certificate_verification;

CREATE TABLE IF NOT EXISTS universities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    university_id INT NOT NULL,
    student_name VARCHAR(255) NOT NULL,
    student_id VARCHAR(100) NOT NULL,
    degree VARCHAR(255) NOT NULL,
    graduation_date DATE NOT NULL,
    data_hash VARCHAR(64) UNIQUE NOT NULL,
    blockchain_transaction_id VARCHAR(255),
    qr_code_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (university_id) REFERENCES universities(id) ON DELETE CASCADE,
    INDEX idx_student_id (student_id),
    INDEX idx_hash (data_hash),
    INDEX idx_transaction (blockchain_transaction_id)
);

CREATE TABLE IF NOT EXISTS verification_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    certificate_id INT NOT NULL,
    verifier_ip VARCHAR(45),
    verification_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    verification_result VARCHAR(20) NOT NULL,
    FOREIGN KEY (certificate_id) REFERENCES certificates(id) ON DELETE CASCADE
);

INSERT INTO universities (name, email, password_hash) VALUES 
('Demo University', 'admin@demo.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');