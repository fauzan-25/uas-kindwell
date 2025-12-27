-- Schema SQL untuk database KindWell
-- Updated untuk RESTful API dengan JWT Authentication

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS kindwell;
USE kindwell;

-- Tabel users
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('ibu', 'bidan') DEFAULT 'ibu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Tabel patients
DROP TABLE IF EXISTS patients;
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    nik VARCHAR(20) UNIQUE NOT NULL,
    age INT NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nik (nik),
    INDEX idx_name (name)
);

-- Tabel visits
DROP TABLE IF EXISTS visits;
CREATE TABLE visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    visit_date DATE NOT NULL,
    weight DECIMAL(5,2),
    blood_pressure VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    INDEX idx_patient_id (patient_id),
    INDEX idx_visit_date (visit_date)
);

-- Tabel articles
DROP TABLE IF EXISTS articles;
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) NULL,
    author_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_author_id (author_id),
    INDEX idx_title (title)
);

-- Sample Data
-- Insert admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin Bidan', 'admin@kindwell.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'bidan'),
('Ibu Siti', 'siti@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ibu');

-- Insert sample patients
INSERT INTO patients (name, nik, age, address, phone) VALUES
('Ibu Ani', '3201234567890001', 28, 'Jakarta Selatan', '081234567890'),
('Ibu Budi', '3201234567890002', 32, 'Jakarta Timur', '081234567891'),
('Ibu Citra', '3201234567890003', 25, 'Jakarta Barat', '081234567892');

-- Insert sample visits
INSERT INTO visits (patient_id, visit_date, weight, blood_pressure, notes) VALUES
(1, '2024-01-15', 65.5, '120/80', 'Pemeriksaan rutin, kondisi baik'),
(1, '2024-02-15', 66.0, '118/78', 'Berat badan naik sedikit, normal'),
(2, '2024-01-20', 70.2, '125/82', 'Tekanan darah sedikit tinggi, perlu monitoring'),
(3, '2024-01-25', 58.0, '115/75', 'Kondisi sehat');

-- Insert sample articles
INSERT INTO articles (title, content, author_id) VALUES
('Tips Kesehatan Ibu Hamil', 'Menjaga kesehatan selama kehamilan sangat penting. Berikut beberapa tips yang dapat membantu: 1) Konsumsi makanan bergizi seimbang, 2) Rutin kontrol ke bidan atau dokter, 3) Istirahat yang cukup, 4) Hindari stress berlebihan, 5) Olahraga ringan sesuai anjuran dokter.', 1),
('Nutrisi Penting untuk Ibu Menyusui', 'Ibu menyusui membutuhkan nutrisi ekstra untuk produksi ASI berkualitas. Pastikan mengonsumsi: protein (daging, ikan, telur), kalsium (susu, keju), zat besi (bayam, daging merah), dan banyak minum air putih minimal 8 gelas per hari.', 1),
('Perkembangan Bayi 0-6 Bulan', 'Pada usia 0-6 bulan, bayi mengalami perkembangan pesat. ASI eksklusif sangat penting di periode ini. Pantau perkembangan motorik, sensorik, dan kognitif bayi. Konsultasikan dengan bidan jika ada yang tidak normal.', 1);