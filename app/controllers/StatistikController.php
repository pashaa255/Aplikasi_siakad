<?php

class StatistikController extends Controller
{
    public function index(): void
    {
        $daftarSemester = StatistikModel::daftarSemester();
        $semester = trim($_GET['semester'] ?? SEMESTER_AKTIF);
        if ($semester === '') {
            $semester = $daftarSemester[0] ?? SEMESTER_AKTIF;
        }
        if (!in_array($semester, $daftarSemester, true)) {
            array_unshift($daftarSemester, $semester);
        }

        $defaultLulus = defined('BATAS_LULUS') ? (float) BATAS_LULUS : 55.0;
        $rawLulus = str_replace(',', '.', trim((string) ($_GET['lulus'] ?? '')));
        if ($rawLulus !== '' && is_numeric($rawLulus)) {
            $batasLulus = max(0.0, min(100.0, (float) $rawLulus));
        } else {
            $batasLulus = $defaultLulus;
        }

        $daftarMk = StatistikModel::daftarMatakuliah();
        $defaultMk = $daftarMk[0]['kode_mk'] ?? 'IF201';
        $kodeMk = trim($_GET['mk'] ?? $defaultMk);
        $angkatan = trim($_GET['angkatan'] ?? '');

        $namaMkTerpilih = $kodeMk;
        foreach ($daftarMk as $mk) {
            if ($mk['kode_mk'] === $kodeMk) {
                $namaMkTerpilih = $mk['kode_mk'] . ' - ' . $mk['nama_mk'];
                break;
            }
        }

        $this->view('statistik/index', [
            'judul' => 'Statistik Mata Kuliah',
            'aktif' => 'statistik',
            'semester' => $semester,
            'batasLulus' => $batasLulus,
            'daftarSemester' => $daftarSemester,
            'ringkasan' => StatistikModel::ringkasanPerMk($semester, $batasLulus),
            'tidakLulusHaving' => StatistikModel::mkDenganTidakLulus($semester, $batasLulus),
            'mkKosong' => StatistikModel::mkTanpaPeserta($semester),
            'rataRata' => StatistikModel::rataRataNilaiPerMk(),
            'peserta' => StatistikModel::pesertaPerMk($kodeMk, $semester, $angkatan),
            'daftarMk' => $daftarMk,
            'kodeMk' => $kodeMk,
            'namaMkTerpilih' => $namaMkTerpilih,
            'angkatan' => $angkatan,
            'daftarAngkatan' => StatistikModel::daftarAngkatan(),
        ]);
    }
}
