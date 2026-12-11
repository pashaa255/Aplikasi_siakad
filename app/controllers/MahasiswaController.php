<?php

class MahasiswaController extends Controller
{
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = defined('PER_HALAMAN') ? PER_HALAMAN : 10;
        $offset = ($page - 1) * $perPage;

        $total = MahasiswaModel::countAll($keyword);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $mahasiswa = MahasiswaModel::paginate($keyword, $perPage, $offset);

        $this->view('mahasiswa/index', [
            'judul' => 'Data Mahasiswa',
            'aktif' => 'mahasiswa',
            'mahasiswa' => $mahasiswa,
            'keyword' => $keyword,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function create(): void
    {
        $this->view('mahasiswa/form', [
            'judul' => 'Tambah Mahasiswa',
            'aktif' => 'mahasiswa',
            'mode' => 'tambah',
            'data' => ['nim' => '', 'nama' => '', 'prodi' => '', 'angkatan' => date('Y')],
        ]);
    }

    public function store(): void
    {
        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $angkatan = (int) ($_POST['angkatan'] ?? 0);

        if ($nim === '' || $nama === '' || $prodi === '' || $angkatan < 2000) {
            flash('danger', 'Semua kolom wajib diisi dengan benar.');
            header('Location: ' . BASE_PATH . '/mahasiswa/tambah');
            exit;
        }

        try {
            MahasiswaModel::create([
                'nim' => $nim,
                'nama' => $nama,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
            ]);
            flash('success', "Mahasiswa {$nama} berhasil ditambahkan.");
            header('Location: ' . BASE_PATH . '/mahasiswa');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/mahasiswa/tambah');
            exit;
        }
    }

    public function edit(): void
    {
        $nim = trim($_GET['nim'] ?? '');
        $mhs = MahasiswaModel::find($nim);

        if (!$mhs) {
            flash('danger', 'Data mahasiswa tidak ditemukan.');
            header('Location: ' . BASE_PATH . '/mahasiswa');
            exit;
        }

        $this->view('mahasiswa/form', [
            'judul' => 'Ubah Mahasiswa',
            'aktif' => 'mahasiswa',
            'mode' => 'ubah',
            'data' => $mhs,
        ]);
    }

    public function update(): void
    {
        $nim = trim($_POST['nim'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $angkatan = (int) ($_POST['angkatan'] ?? 0);

        if ($nim === '' || $nama === '' || $prodi === '' || $angkatan < 2000) {
            flash('danger', 'Semua kolom wajib diisi dengan benar.');
            header('Location: ' . BASE_PATH . '/mahasiswa/ubah?nim=' . urlencode($nim));
            exit;
        }

        try {
            MahasiswaModel::update($nim, [
                'nama' => $nama,
                'prodi' => $prodi,
                'angkatan' => $angkatan,
            ]);
            flash('success', "Data mahasiswa {$nama} berhasil diperbarui.");
            header('Location: ' . BASE_PATH . '/mahasiswa');
            exit;
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
            header('Location: ' . BASE_PATH . '/mahasiswa/ubah?nim=' . urlencode($nim));
            exit;
        }
    }

    public function destroy(): void
    {
        $nim = trim($_POST['nim'] ?? $_GET['nim'] ?? '');

        try {
            MahasiswaModel::delete($nim);
            flash('success', 'Data mahasiswa berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', pesan_db($e));
        }

        header('Location: ' . BASE_PATH . '/mahasiswa');
        exit;
    }
}
