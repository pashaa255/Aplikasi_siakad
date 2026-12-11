<?php

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        die('Token keamanan (CSRF) tidak valid. Silakan muat ulang halaman.');
    }
}

function pesan_db(PDOException $e): string
{
    $code = $e->errorInfo[1] ?? 0;
    if ($code === 1062) {
        return 'Gagal menyimpan: Kode/NIM/NIDN sudah terdaftar (duplikat).';
    }
    if ($code === 1451) {
        return 'Data tidak dapat dihapus karena masih digunakan pada data Mata Kuliah atau KRS.';
    }
    return 'Terjadi kesalahan basis data: ' . $e->getMessage();
}

function nilai_fmt($nilai): string
{
    return $nilai === null ? '-' : number_format((float) $nilai, 2);
}

function nilai_huruf($nilai): string
{
    if ($nilai === null) return '-';
    $n = (float) $nilai;
    if ($n >= 80) return 'A';
    if ($n >= 70) return 'B';
    if ($n >= 55) return 'C';
    if ($n >= 40) return 'D';
    return 'E';
}
