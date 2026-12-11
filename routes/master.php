<?php

// Mahasiswa
$router->get('/mahasiswa', [MahasiswaController::class, 'index']);
$router->get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);
$router->post('/mahasiswa/simpan', [MahasiswaController::class, 'store']);
$router->get('/mahasiswa/ubah', [MahasiswaController::class, 'edit']);
$router->post('/mahasiswa/update', [MahasiswaController::class, 'update']);
$router->post('/mahasiswa/hapus', [MahasiswaController::class, 'destroy']);

// Dosen (termasuk Soal 2d)
$router->get('/dosen', [DosenController::class, 'index']);
$router->get('/dosen/tambah', [DosenController::class, 'create']);
$router->post('/dosen/simpan', [DosenController::class, 'store']);
$router->get('/dosen/ubah', [DosenController::class, 'edit']);
$router->post('/dosen/update', [DosenController::class, 'update']);
$router->post('/dosen/hapus', [DosenController::class, 'destroy']);

// Mata Kuliah (termasuk Soal 2b)
$router->get('/matakuliah', [MatakuliahController::class, 'index']);
$router->get('/matakuliah/tambah', [MatakuliahController::class, 'create']);
$router->post('/matakuliah/simpan', [MatakuliahController::class, 'store']);
$router->get('/matakuliah/ubah', [MatakuliahController::class, 'edit']);
$router->post('/matakuliah/update', [MatakuliahController::class, 'update']);
$router->post('/matakuliah/hapus', [MatakuliahController::class, 'destroy']);
