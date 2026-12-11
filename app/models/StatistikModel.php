<?php

class StatistikModel
{
    // Soal 2c: Rata-rata nilai per mata kuliah (semua semester, dibulatkan 2 desimal)
    public static function rataRataNilaiPerMk(): array
    {
        // Soal 2c
        $sql = "SELECT mk.kode_mk,
                       mk.nama_mk,
                       COUNT(k.nilai_angka) AS jumlah_dinilai,
                       ROUND(AVG(k.nilai_angka), 2) AS rata_rata
                FROM krs k
                INNER JOIN matakuliah mk ON k.kode_mk = mk.kode_mk
                WHERE k.nilai_angka IS NOT NULL
                GROUP BY mk.kode_mk, mk.nama_mk
                ORDER BY rata_rata DESC, mk.kode_mk ASC";

        return Database::all($sql);
    }

    // Soal 2g: Nilai tertinggi, terendah, dan jumlah peserta per MK pada semester terpilih
    public static function ringkasanPerMk(string $semester, float $batasLulus): array
    {
        // Soal 2g
        $sql = "SELECT m.kode_mk,
                       m.nama_mk,
                       m.sks,
                       COUNT(k.nim) AS jumlah_peserta,
                       MAX(k.nilai_angka) AS nilai_tertinggi,
                       MIN(k.nilai_angka) AS nilai_terendah,
                       SUM(CASE WHEN k.nilai_angka IS NOT NULL AND k.nilai_angka < ? THEN 1 ELSE 0 END) AS jumlah_tidak_lulus
                FROM matakuliah m
                INNER JOIN krs k ON k.kode_mk = m.kode_mk
                WHERE k.semester = ?
                GROUP BY m.kode_mk, m.nama_mk, m.sks
                ORDER BY m.kode_mk ASC";

        return Database::all($sql, [$batasLulus, $semester]);
    }

    // Soal 2j: Jumlah mahasiswa tidak lulus (< batas lulus) menggunakan seleksi + HAVING
    public static function mkDenganTidakLulus(string $semester, float $batasLulus): array
    {
        // Soal 2j
        $sql = "SELECT m.kode_mk,
                       m.nama_mk,
                       COUNT(k.nim) AS jumlah_tidak_lulus,
                       MIN(k.nilai_angka) AS nilai_terendah
                FROM matakuliah m
                INNER JOIN krs k ON k.kode_mk = m.kode_mk
                WHERE k.semester = ? AND k.nilai_angka IS NOT NULL AND k.nilai_angka < ?
                GROUP BY m.kode_mk, m.nama_mk
                HAVING COUNT(k.nim) >= 1
                ORDER BY jumlah_tidak_lulus DESC, m.kode_mk ASC";

        return Database::all($sql, [$semester, $batasLulus]);
    }

    // Soal 2h: Mata kuliah tanpa peserta pada semester terpilih (LEFT JOIN syarat semester di ON)
    public static function mkTanpaPeserta(string $semester): array
    {
        // Soal 2h
        $sql = "SELECT m.kode_mk, m.nama_mk, m.sks
                FROM matakuliah m
                LEFT JOIN krs k ON k.kode_mk = m.kode_mk AND k.semester = ?
                WHERE k.kode_mk IS NULL
                ORDER BY m.kode_mk ASC";

        return Database::all($sql, [$semester]);
    }

    // Soal 2f: Daftar peserta suatu mata kuliah dengan filter angkatan opsional
    public static function pesertaPerMk(string $kodeMk, string $semester, string $angkatan = ''): array
    {
        // Soal 2f
        $sql = "SELECT mh.nim, mh.nama, mh.prodi, mh.angkatan, k.nilai_angka
                FROM krs k
                INNER JOIN mahasiswa mh ON mh.nim = k.nim
                WHERE k.kode_mk = ? AND k.semester = ?";
        $params = [$kodeMk, $semester];

        if ($angkatan !== '' && ctype_digit($angkatan)) {
            $sql .= " AND mh.angkatan = ?";
            $params[] = (int) $angkatan;
        }

        $sql .= " ORDER BY mh.nim ASC";
        return Database::all($sql, $params);
    }

    public static function daftarSemester(): array
    {
        $rows = Database::all("SELECT DISTINCT semester FROM krs ORDER BY semester DESC");
        $list = array_column($rows, 'semester');
        if (!in_array(SEMESTER_AKTIF, $list, true)) {
            array_unshift($list, SEMESTER_AKTIF);
        }
        return $list;
    }

    public static function daftarMatakuliah(): array
    {
        return Database::all("SELECT kode_mk, nama_mk FROM matakuliah ORDER BY kode_mk ASC");
    }

    public static function daftarAngkatan(): array
    {
        $rows = Database::all("SELECT DISTINCT angkatan FROM mahasiswa ORDER BY angkatan DESC");
        return array_column($rows, 'angkatan');
    }
}
