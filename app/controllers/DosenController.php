<?php

class DosenController extends Controller
{
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $filterBeban = ($_GET['beban'] ?? '') === '1';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = defined('PER_HALAMAN') ? PER_HALAMAN : 10;

        if ($filterBeban) {
            $allBeban = DosenModel::bebanMengajarMinimalDua();
            $total = count($allBeban);
            $totalPages = max(1, (int) ceil($total / $perPage));
            $dosen = array_slice($allBeban, ($page - 1) * $perPage, $perPage);
        } else {
            $offset = ($page - 1) * $perPage;
            $total = DosenModel::countAll($keyword);
            $totalPages = max(1, (int) ceil($total / $perPage));
            $dosen = DosenModel::paginate($keyword, $perPage, $offset);
        }

        $this->view('dosen/index', [
            'judul' => 'Data Dosen',
            'aktif' => 'dosen',
            'dosen' => $dosen,
            'keyword' => $keyword,
            'filterBeban' => $filterBeban,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function create(): void
    {
        $this->view('dosen/form', [
            'judul' => 'Tambah Dosen',
            'aktif' => 'dosen',
            'mode' => 'tambah',
            'data' => ['nidn' => '', 'nama_dosen' => '', 'email' => ''],
        ]);
    }

    public function store(): void
    {
        $nidn = trim($_POST['nidn'] ?? '');
        $namaDosen = trim($_POST['nama_dosen'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nidn === '' || $namaDosen === '' || $email === '') {
            flash('danger', 'NIDN, nama dosen, dan email wajib diisi.');
            header('Location: ' . BASE_PATH . '/dosen/tambah');
            exit;
        }

        try {
            DosenModel::create([
                'nidn' => $nidn,
                'nama_dosen' => $namaDosen,
                'email' => $email,
            ]);
            flash('success', "Dosen {$namaDosen} berhasil ditambahkan.");
            header('Location: ' . BASE_PATH . '/dosen');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/dosen/tambah');
            exit;
        }
    }

    public function edit(): void
    {
        $nidn = trim($_GET['nidn'] ?? '');
        $dosen = DosenModel::find($nidn);

        if (!$dosen) {
            flash('danger', 'Data dosen tidak ditemukan.');
            header('Location: ' . BASE_PATH . '/dosen');
            exit;
        }

        $this->view('dosen/form', [
            'judul' => 'Ubah Dosen',
            'aktif' => 'dosen',
            'mode' => 'ubah',
            'data' => $dosen,
        ]);
    }

    public function update(): void
    {
        $nidn = trim($_POST['nidn'] ?? '');
        $namaDosen = trim($_POST['nama_dosen'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nidn === '' || $namaDosen === '' || $email === '') {
            flash('danger', 'NIDN, nama dosen, dan email wajib diisi.');
            header('Location: ' . BASE_PATH . '/dosen/ubah?nidn=' . urlencode($nidn));
            exit;
        }

        try {
            DosenModel::update($nidn, [
                'nama_dosen' => $namaDosen,
                'email' => $email,
            ]);
            flash('success', "Data dosen {$namaDosen} berhasil diperbarui.");
            header('Location: ' . BASE_PATH . '/dosen');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/dosen/ubah?nidn=' . urlencode($nidn));
            exit;
        }
    }

    public function destroy(): void
    {
        $nidn = trim($_POST['nidn'] ?? $_GET['nidn'] ?? '');

        try {
            DosenModel::delete($nidn);
            flash('success', 'Data dosen berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
        }

        header('Location: ' . BASE_PATH . '/dosen');
        exit;
    }
}
