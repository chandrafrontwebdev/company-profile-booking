CREATE DATABASE IF NOT EXISTS db_arka_barbershop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_arka_barbershop;

DROP TABLE IF EXISTS tb_booking;
DROP TABLE IF EXISTS tb_barber;
DROP TABLE IF EXISTS tb_layanan;
DROP TABLE IF EXISTS tb_admin;

CREATE TABLE tb_admin (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE tb_layanan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi VARCHAR(255) NOT NULL DEFAULT '',
    harga INT UNSIGNED NOT NULL DEFAULT 0,
    durasi_menit INT UNSIGNED NOT NULL DEFAULT 30,
    aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE tb_barber (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100) NOT NULL DEFAULT '',
    bio VARCHAR(255) NOT NULL DEFAULT '',
    aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE tb_booking (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(30) NOT NULL,
    layanan_id INT UNSIGNED NOT NULL,
    barber_id INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    jam TIME NOT NULL,
    status ENUM('pending','disetujui','ditolak','selesai') NOT NULL DEFAULT 'pending',
    catatan VARCHAR(255) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slot (barber_id, tanggal, jam),
    INDEX idx_tanggal (tanggal),
    CONSTRAINT fk_booking_layanan FOREIGN KEY (layanan_id) REFERENCES tb_layanan(id),
    CONSTRAINT fk_booking_barber FOREIGN KEY (barber_id) REFERENCES tb_barber(id)
) ENGINE=InnoDB;

INSERT INTO tb_admin (username, password, nama) VALUES
('admin', '$2y$10$tO.Jwb8KA2IXrz4TmFPQcem2NjeQaWLzmZoFcxpKWQWnEN6T0qs2m', 'Admin ARKA');

INSERT INTO tb_layanan (nama, deskripsi, harga, durasi_menit) VALUES
('Regular Cut', 'Potong rambut klasik, keramas, dan styling ringan.', 50000, 30),
('Premium Cut', 'Konsultasi gaya, potong presisi, keramas, pijat kepala, dan styling.', 80000, 45),
('Skin Fade', 'Fade halus dari nol dengan detail garis yang rapi.', 70000, 40),
('Beard Trim & Shave', 'Rapikan janggut dan kumis dengan handuk hangat dan pisau cukur.', 45000, 30),
('Hair Coloring', 'Pewarnaan rambut satu warna termasuk toner dan perawatan akhir.', 180000, 90),
('Kids Cut', 'Potong rambut anak di bawah 12 tahun, sabar dan tanpa drama.', 40000, 30);

INSERT INTO tb_barber (nama, spesialisasi, bio) VALUES
('Raka Pradana', 'Skin Fade & Modern Cut', 'Delapan tahun di barbershop premium Jakarta, langganan tetap para kreator konten.'),
('Dimas Aryo', 'Classic Cut & Beard', 'Spesialis potongan klasik dan perawatan janggut dengan teknik handuk hangat.'),
('Fajar Nugroho', 'Hair Coloring', 'Ahli warna dan bleach aman, dari ash grey sampai cokelat natural.'),
('Bimo Saputra', 'Kids & Family Cut', 'Paling sabar menghadapi pelanggan kecil, hasil tetap rapi dan cepat.');

INSERT INTO tb_booking (kode, nama, telepon, layanan_id, barber_id, tanggal, jam, status, catatan) VALUES
('ARKA-DEMO01', 'Andi Wijaya', '081234567801', 2, 1, CURDATE(), '11:00:00', 'disetujui', ''),
('ARKA-DEMO02', 'Budi Santoso', '081234567802', 1, 2, CURDATE(), '13:00:00', 'pending', 'Minta samping lebih tipis'),
('ARKA-DEMO03', 'Candra Kirana', '081234567803', 3, 1, CURDATE(), '15:30:00', 'pending', ''),
('ARKA-DEMO04', 'Dedi Supriadi', '081234567804', 4, 2, CURDATE() + INTERVAL 1 DAY, '10:30:00', 'disetujui', ''),
('ARKA-DEMO05', 'Eko Prasetyo', '081234567805', 5, 3, CURDATE() + INTERVAL 1 DAY, '14:00:00', 'pending', 'Warna ash grey'),
('ARKA-DEMO06', 'Fikri Ramadhan', '081234567806', 1, 4, CURDATE() - INTERVAL 1 DAY, '16:00:00', 'selesai', '');
