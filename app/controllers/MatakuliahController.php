<?php

class MatakuliahController extends Controller
{
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = defined('PER_HALAMAN') ? PER_HALAMAN : 10;
        $offset = ($page - 1) * $perPage;

        $total = MatakuliahModel::countAll($keyword);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $matakuliah = MatakuliahModel::paginateWithDosen($keyword, $perPage, $offset);

        $this->view('matakuliah/index', [
            'judul' => 'Data Mata Kuliah',
            'aktif' => 'matakuliah',
            'matakuliah' => $matakuliah,
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function create(): void
    {
        $this->view('matakuliah/form', [
            'judul' => 'Tambah Mata Kuliah',
            'aktif' => 'matakuliah',
            'mode' => 'tambah',
            'data' => ['kode_mk' => '', 'nama_mk' => '', 'sks' => 3, 'nidn' => ''],
            'daftarDosen' => DosenModel::allSimple(),
        ]);
    }

    public function store(): void
    {
        $kodeMk = trim($_POST['kode_mk'] ?? '');
        $namaMk = trim($_POST['nama_mk'] ?? '');
        $sks = (int) ($_POST['sks'] ?? 0);
        $nidn = trim($_POST['nidn'] ?? '');

        if ($kodeMk === '' || $namaMk === '' || $sks < 1 || $sks > 6 || $nidn === '') {
            flash('danger', 'Semua kolom wajib diisi dengan benar (SKS 1–6).');
            header('Location: ' . BASE_PATH . '/matakuliah/tambah');
            exit;
        }

        try {
            MatakuliahModel::create([
                'kode_mk' => $kodeMk,
                'nama_mk' => $namaMk,
                'sks' => $sks,
                'nidn' => $nidn,
            ]);
            flash('success', "Mata kuliah {$namaMk} berhasil ditambahkan.");
            header('Location: ' . BASE_PATH . '/matakuliah');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/matakuliah/tambah');
            exit;
        }
    }

    public function edit(): void
    {
        $kodeMk = trim($_GET['kode_mk'] ?? '');
        $mk = MatakuliahModel::find($kodeMk);

        if (!$mk) {
            flash('danger', 'Data mata kuliah tidak ditemukan.');
            header('Location: ' . BASE_PATH . '/matakuliah');
            exit;
        }

        $this->view('matakuliah/form', [
            'judul' => 'Ubah Mata Kuliah',
            'aktif' => 'matakuliah',
            'mode' => 'ubah',
            'data' => $mk,
            'daftarDosen' => DosenModel::allSimple(),
        ]);
    }

    public function update(): void
    {
        $kodeMk = trim($_POST['kode_mk'] ?? '');
        $namaMk = trim($_POST['nama_mk'] ?? '');
        $sks = (int) ($_POST['sks'] ?? 0);
        $nidn = trim($_POST['nidn'] ?? '');

        if ($kodeMk === '' || $namaMk === '' || $sks < 1 || $sks > 6 || $nidn === '') {
            flash('danger', 'Semua kolom wajib diisi dengan benar (SKS 1–6).');
            header('Location: ' . BASE_PATH . '/matakuliah/ubah?kode_mk=' . urlencode($kodeMk));
            exit;
        }

        try {
            MatakuliahModel::update($kodeMk, [
                'nama_mk' => $namaMk,
                'sks' => $sks,
                'nidn' => $nidn,
            ]);
            flash('success', "Mata kuliah {$namaMk} berhasil diperbarui.");
            header('Location: ' . BASE_PATH . '/matakuliah');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/matakuliah/ubah?kode_mk=' . urlencode($kodeMk));
            exit;
        }
    }

    public function destroy(): void
    {
        $kodeMk = trim($_POST['kode_mk'] ?? $_GET['kode_mk'] ?? '');

        try {
            MatakuliahModel::delete($kodeMk);
            flash('success', 'Data mata kuliah berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
        }

        header('Location: ' . BASE_PATH . '/matakuliah');
        exit;
    }
}
