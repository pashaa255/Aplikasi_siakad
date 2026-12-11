<?php

$localFile = __DIR__ . '/config.local.php';
$local = file_exists($localFile) ? require $localFile : [];

define('DB_HOST', $local['DB_HOST'] ?? '127.0.0.1');
define('DB_NAME', $local['DB_NAME'] ?? 'db_siakad');
define('DB_USER', $local['DB_USER'] ?? 'root');
define('DB_PASS', $local['DB_PASS'] ?? '');
define('BASE_PATH', $local['BASE_PATH'] ?? '');

define('MODE_DEMO', true);
define('TANGGAL_ACUAN', MODE_DEMO ? '2026-11-13' : date('Y-m-d'));
define('BATAS_SKS', 24);
define('BATAS_LULUS', 55);
define('PER_HALAMAN', 10);
define('SEMESTER_AKTIF', '2026/2027 Ganjil');
