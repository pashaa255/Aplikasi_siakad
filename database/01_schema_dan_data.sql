CREATE DATABASE IF NOT EXISTS db_siakad CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_siakad;

DROP TABLE IF EXISTS krs;
DROP TABLE IF EXISTS matakuliah;
DROP TABLE IF EXISTS mahasiswa;
DROP TABLE IF EXISTS dosen;

CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(50) NOT NULL,
    angkatan INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE dosen (
    nidn VARCHAR(20) PRIMARY KEY,
    nama_dosen VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE matakuliah (
    kode_mk VARCHAR(15) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    nidn VARCHAR(20) NOT NULL,
    CONSTRAINT fk_mk_dosen FOREIGN KEY (nidn) REFERENCES dosen(nidn)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE krs (
    nim VARCHAR(20) NOT NULL,
    kode_mk VARCHAR(15) NOT NULL,
    semester VARCHAR(30) NOT NULL,
    nilai_angka DECIMAL(5,2) NULL,
    PRIMARY KEY (nim, kode_mk, semester),
    CONSTRAINT fk_krs_mhs FOREIGN KEY (nim) REFERENCES mahasiswa(nim)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_krs_mk FOREIGN KEY (kode_mk) REFERENCES matakuliah(kode_mk)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Data Awal Dosen
INSERT INTO dosen (nidn, nama_dosen, email) VALUES
('0011018501', 'Dr. Ahmad Fauzi, M.Kom.', 'ahmad.fauzi@kampus.ac.id'),
('0022038802', 'Siti Rahmawati, M.T.', 'siti.rahma@kampus.ac.id'),
('0015079003', 'Budi Santoso, M.Cs.', 'budi.santoso@kampus.ac.id');

-- Data Awal Mata Kuliah
INSERT INTO matakuliah (kode_mk, nama_mk, sks, nidn) VALUES
('IF201', 'Basis Data', 3, '0011018501'),
('IF202', 'Struktur Data', 4, '0011018501'),
('IF203', 'Pemrograman Web', 3, '0022038802'),
('IF204', 'Jaringan Komputer', 3, '0022038802'),
('SI201', 'Analisis dan Perancangan Sistem', 3, '0015079003'),
('IF205', 'Kecerdasan Buatan', 3, '0015079003');

-- Data Awal Mahasiswa
INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES
('2401010001', 'Andi Pratama', 'Informatika', 2024),
('2401010002', 'Bella Safitri', 'Informatika', 2024),
('2401010003', 'Candra Wibowo', 'Informatika', 2024),
('2402020004', 'Dian Permata', 'Sistem Informasi', 2024),
('2402020005', 'Eko Saputra', 'Sistem Informasi', 2023),
('2301010006', 'Fitri Handayani', 'Informatika', 2023);

-- Data Awal KRS
INSERT INTO krs (nim, kode_mk, semester, nilai_angka) VALUES
('2401010002', 'IF201', '2026/2027 Ganjil', 92.00),
('2401010002', 'IF202', '2026/2027 Ganjil', 81.00),
('2401010002', 'IF203', '2026/2027 Ganjil', 87.00),
('2401010003', 'IF201', '2026/2027 Ganjil', 74.00),
('2401010003', 'IF202', '2026/2027 Ganjil', 50.00),
('2402020004', 'IF201', '2026/2027 Ganjil', 52.00),
('2402020004', 'SI201', '2026/2027 Ganjil', 83.00),
('2401010001', 'IF201', '2026/2027 Ganjil', 45.00),
('2401010001', 'IF203', '2026/2027 Ganjil', 68.00),
('2402020005', 'IF201', '2026/2027 Ganjil', 80.00),
('2402020005', 'IF204', '2026/2027 Ganjil', 88.00),
('2301010006', 'IF202', '2026/2027 Ganjil', 76.00),
('2301010006', 'IF203', '2026/2027 Ganjil', 79.00),
('2301010006', 'SI201', '2026/2027 Ganjil', 70.00);
