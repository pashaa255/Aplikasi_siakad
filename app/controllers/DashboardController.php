<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        $semester = SEMESTER_AKTIF;
        $ringkasan = DashboardModel::ringkasanUmum($semester);

        $this->view('dashboard/index', [
            'judul' => 'Dashboard',
            'aktif' => 'dashboard',
            'semester' => $semester,
            'jmlMhs' => $ringkasan['jmlMhs'],
            'jmlDosen' => $ringkasan['jmlDosen'],
            'jmlMk' => $ringkasan['jmlMk'],
            'jmlKrsAktif' => $ringkasan['jmlKrsAktif'],
            'mhsAktif' => $ringkasan['mhsAktif'],
            'prodi' => DashboardModel::mahasiswaPerProdi(),
            'mkKosong' => StatistikModel::mkTanpaPeserta($semester),
            'rekapSemester' => DashboardModel::rekapSemester(),
        ]);
    }
}
