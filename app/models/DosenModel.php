<?php

class DosenModel
{
    public static function allSimple(): array
    {
        $sql = "SELECT nidn, nama_dosen, email FROM dosen ORDER BY nama_dosen ASC";
        return Database::all($sql);
    }

    public static function paginate(string $keyword = '', int $limit = 10, int $offset = 0): array
    {
        $like = '%' . $keyword . '%';
        $limit = max(1, $limit);
        $offset = max(0, $offset);

        $sql = "SELECT d.nidn, d.nama_dosen, d.email, COUNT(mk.kode_mk) AS jumlah_mk
                FROM dosen d
                LEFT JOIN matakuliah mk ON d.nidn = mk.nidn
                WHERE d.nidn LIKE ? OR d.nama_dosen LIKE ? OR d.email LIKE ?
                GROUP BY d.nidn, d.nama_dosen, d.email
                ORDER BY d.nama_dosen ASC
                LIMIT {$limit} OFFSET {$offset}";

        return Database::all($sql, [$like, $like, $like]);
    }

    public static function countAll(string $keyword = ''): int
    {
        $like = '%' . $keyword . '%';
        $sql = "SELECT COUNT(*) AS total
                FROM dosen
                WHERE nidn LIKE ? OR nama_dosen LIKE ? OR email LIKE ?";

        $row = Database::one($sql, [$like, $like, $like]);
        return (int) ($row['total'] ?? 0);
    }

    // Soal 2d: Master dosen - beban mengajar (minimal 2 MK)
    public static function bebanMengajarMinimalDua(): array
    {
        // Soal 2d
        $sql = "SELECT d.nidn, d.nama_dosen, d.email, COUNT(mk.kode_mk) AS jumlah_mk
                FROM dosen d
                INNER JOIN matakuliah mk ON d.nidn = mk.nidn
                GROUP BY d.nidn, d.nama_dosen, d.email
                HAVING COUNT(mk.kode_mk) >= 2
                ORDER BY jumlah_mk DESC, d.nama_dosen ASC";

        return Database::all($sql);
    }

    public static function find(string $nidn): ?array
    {
        $sql = "SELECT nidn, nama_dosen, email FROM dosen WHERE nidn = ?";
        return Database::one($sql, [$nidn]);
    }

    public static function create(array $data): void
    {
        $sql = "INSERT INTO dosen (nidn, nama_dosen, email) VALUES (?, ?, ?)";
        Database::run($sql, [
            $data['nidn'],
            $data['nama_dosen'],
            $data['email'],
        ]);
    }

    public static function update(string $nidn, array $data): void
    {
        $sql = "UPDATE dosen SET nama_dosen = ?, email = ? WHERE nidn = ?";
        Database::run($sql, [
            $data['nama_dosen'],
            $data['email'],
            $nidn,
        ]);
    }

    public static function delete(string $nidn): void
    {
        $sql = "DELETE FROM dosen WHERE nidn = ?";
        Database::run($sql, [$nidn]);
    }
}
