<?php

class DashboardModel
{
    public static function ringkasanUmum(string $semester): array
    {
        $jmlMhs = (int) (Database::one("SELECT COUNT(*) AS total FROM mahasiswa")['total'] ?? 0);
        $jmlDosen = (int) (Database::one("SELECT COUNT(*) AS total FROM dosen")['total'] ?? 0);
        $jmlMk = (int) (Database::one("SELECT COUNT(*) AS total FROM matakuliah")['total'] ?? 0);
        $krsAktif = Database::one(
            "SELECT COUNT(*) AS total_krs, COUNT(DISTINCT nim) AS mhs_aktif
             FROM krs
             WHERE semester = ?",
            [$semester]
        );

        return [
            'jmlMhs' => $jmlMhs,
            'jmlDosen' => $jmlDosen,
            'jmlMk' => $jmlMk,
            'jmlKrsAktif' => (int) ($krsAktif['total_krs'] ?? 0),
            'mhsAktif' => (int) ($krsAktif['mhs_aktif'] ?? 0),
        ];
    }

    // Soal 2a: Jumlah mahasiswa per program studi (COUNT, GROUP BY)
    public static function mahasiswaPerProdi(): array
    {
        // Soal 2a
        $sql = "SELECT prodi, COUNT(*) AS jumlah_mahasiswa
                FROM mahasiswa
                GROUP BY prodi
                ORDER BY jumlah_mahasiswa DESC, prodi ASC";

        return Database::all($sql);
    }

    // Ringkasan pengambilan KRS per semester (tanpa subquery)
    public static function rekapSemester(): array
    {
        $sql = "SELECT semester,
                       COUNT(DISTINCT nim) AS jumlah_mahasiswa,
                       COUNT(*) AS total_pengambilan,
                       COUNT(nilai_angka) AS sudah_dinilai
                FROM krs
                GROUP BY semester
                ORDER BY semester DESC";

        return Database::all($sql);
    }
}
