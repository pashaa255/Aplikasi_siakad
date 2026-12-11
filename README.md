# SiAkad - Sistem Informasi Akademik (Kasus 2, Basis Data Lanjut)

Stack: PHP 8.0+ / 8.1+ Native (PDO) + MySQL/MariaDB + Bootstrap 5 + Chart.js.
Arsitektur 3 lapis: `Route -> Controller -> Model (Raw SQL) -> View`.

## Cara Instalasi dari Nol
1. Nyalakan **Apache** dan **MySQL** di XAMPP/Laragon.
2. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database bernama `db_siakad`, lalu **Import**:
   - `database/01_schema_dan_data.sql`
   - `database/02_tambahan.sql`
3. (Opsional) Salin `config/config.local.example.php` menjadi `config/config.local.php` jika username/password MySQL berbeda.
4. Buka terminal di folder root proyek (`siakad_baru`) dan jalankan:
   ```bash
   php -S localhost:8000 -t public public/index.php
   ```
5. Buka browser ke `http://localhost:8000`.

## Pembagian Kerja Tim (3 Anggota)
- **Anggota 1 (`fitur/master-data`):** CRUD Mahasiswa, CRUD Dosen (`-- Soal 2d` beban >= 2 MK), CRUD Mata Kuliah (`-- Soal 2b`).
- **Anggota 2 (`fitur/krs-nilai`):** KRS per semester (`-- Soal 2e`, batas 24 SKS, tolak duplikat), Input Nilai, Profil & Transkrip (`-- Soal 2i`).
- **Anggota 3 (`fitur/statistik-dashboard`):** Dashboard grafik prodi (`-- Soal 2a`), Statistik MK (`-- Soal 2c, 2g, 2h, 2j`), Peserta per MK (`-- Soal 2f`).
