<?php

class MatakuliahModel
{
    // Soal 2b: Daftar mata kuliah beserta dosen pengampu (INNER JOIN)
    public static function paginateWithDosen(string $keyword = '', int $limit = 10, int $offset = 0): array
    {
        $like = '%' . $keyword . '%';
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        // Soal 2b
        $sql = "SELECT mk.kode_mk, mk.nama_mk, mk.sks, mk.nidn, d.nama_dosen
                FROM matakuliah mk
                INNER JOIN dosen d ON mk.nidn = d.nidn
                WHERE mk.kode_mk LIKE ? OR mk.nama_mk LIKE ? OR d.nama_dosen LIKE ?
                ORDER BY mk.kode_mk ASC
                LIMIT {$limit} OFFSET {$offset}";

        return Database::all($sql, [$like, $like, $like]);
    }

    public static function countAll(string $keyword = ''): int
    {
        $like = '%' . $keyword . '%';
        $sql = "SELECT COUNT(*) AS total
                FROM matakuliah mk
                INNER JOIN dosen d ON mk.nidn = d.nidn
                WHERE mk.kode_mk LIKE ? OR mk.nama_mk LIKE ? OR d.nama_dosen LIKE ?";

        $row = Database::one($sql, [$like, $like, $like]);
        return (int) ($row['total'] ?? 0);
    }

    public static function find(string $kodeMk): ?array
    {
        $sql = "SELECT kode_mk, nama_mk, sks, nidn FROM matakuliah WHERE kode_mk = ?";
        return Database::one($sql, [$kodeMk]);
    }

    public static function create(array $data): void
    {
        $sql = "INSERT INTO matakuliah (kode_mk, nama_mk, sks, nidn) VALUES (?, ?, ?, ?)";
        Database::run($sql, [
            $data['kode_mk'],
            $data['nama_mk'],
            (int) $data['sks'],
            $data['nidn'],
        ]);
    }

    public static function update(string $kodeMk, array $data): void
    {
        $sql = "UPDATE matakuliah SET nama_mk = ?, sks = ?, nidn = ? WHERE kode_mk = ?";
        Database::run($sql, [
            $data['nama_mk'],
            (int) $data['sks'],
            $data['nidn'],
            $kodeMk,
        ]);
    }

    public static function delete(string $kodeMk): void
    {
        $sql = "DELETE FROM matakuliah WHERE kode_mk = ?";
        Database::run($sql, [$kodeMk]);
    }
}
