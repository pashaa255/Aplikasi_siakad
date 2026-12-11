<?php

class MahasiswaModel
{
    public static function paginate(string $keyword = '', int $limit = 10, int $offset = 0): array
    {
        $like = '%' . $keyword . '%';
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = "SELECT nim, nama, prodi, angkatan
                FROM mahasiswa
                WHERE nim LIKE ? OR nama LIKE ? OR prodi LIKE ?
                ORDER BY nim ASC
                LIMIT {$limit} OFFSET {$offset}";

        return Database::all($sql, [$like, $like, $like]);
    }

    public static function countAll(string $keyword = ''): int
    {
        $like = '%' . $keyword . '%';
        $sql = "SELECT COUNT(*) AS total
                FROM mahasiswa
                WHERE nim LIKE ? OR nama LIKE ? OR prodi LIKE ?";

        $row = Database::one($sql, [$like, $like, $like]);
        return (int) ($row['total'] ?? 0);
    }

    public static function find(string $nim): ?array
    {
        $sql = "SELECT nim, nama, prodi, angkatan FROM mahasiswa WHERE nim = ?";
        return Database::one($sql, [$nim]);
    }

    public static function create(array $data): void
    {
        $sql = "INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES (?, ?, ?, ?)";
        Database::run($sql, [
            $data['nim'],
            $data['nama'],
            $data['prodi'],
            (int) $data['angkatan'],
        ]);
    }

    public static function update(string $nim, array $data): void
    {
        $sql = "UPDATE mahasiswa SET nama = ?, prodi = ?, angkatan = ? WHERE nim = ?";
        Database::run($sql, [
            $data['nama'],
            $data['prodi'],
            (int) $data['angkatan'],
            $nim,
        ]);
    }

    public static function delete(string $nim): void
    {
        $sql = "DELETE FROM mahasiswa WHERE nim = ?";
        Database::run($sql, [$nim]);
    }
}
