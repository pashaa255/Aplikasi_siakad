<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        $jmlMhs = Database::one("SELECT COUNT(*) AS total FROM mahasiswa")['total'] ?? 0;
        $jmlDosen = Database::one("SELECT COUNT(*) AS total FROM dosen")['total'] ?? 0;
        $jmlMk = Database::one("SELECT COUNT(*) AS total FROM matakuliah")['total'] ?? 0;

        // Soal 2a: Jumlah mahasiswa per prodi
        $prodi = Database::all("SELECT prodi, COUNT(*) AS jumlah FROM mahasiswa GROUP BY prodi ORDER BY jumlah DESC");

        $this->view('dashboard/index', [
            'judul' => 'Dashboard',
            'aktif' => 'dashboard',
            'jmlMhs' => $jmlMhs,
            'jmlDosen' => $jmlDosen,
            'jmlMk' => $jmlMk,
            'prodi' => $prodi,
        ]);
    }
}
