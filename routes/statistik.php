<?php

// Rute modul Statistik MK & Peserta per MK (Anggota 3: Soal 2c, 2f, 2g, 2h, 2j)
$router->get('/statistik', [StatistikController::class, 'index']);
