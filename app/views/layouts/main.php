<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul ?? 'SiAkad') ?> - SiAkad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: calc(100vh - 56px); background-color: #eef1f8; border-right: 1px solid #dee2e6; }
        .sidebar .nav-link { color: #333; border-radius: 6px; margin-bottom: 4px; }
        .sidebar .nav-link.active { background-color: #3b49df; color: #fff; font-weight: 600; }
        .sidebar .nav-link:hover:not(.active) { background-color: #dfe4f2; }
        /* Soal 2h: MK tanpa peserta ditampilkan sebagai baris abu-abu */
        tr.baris-kosong td { background-color: #e9ecef !important; color: #6c757d !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary px-3 shadow-sm" style="background-color: #3b49df !important;">
        <a class="navbar-brand fw-bold" href="<?= BASE_PATH ?>/">SiAkad</a>
        <div class="text-white small">
            Admin Prodi &bull; Acuan: <?= date('d M Y', strtotime(TANGGAL_ACUAN)) ?>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 sidebar p-3">
                <div class="text-uppercase text-muted small fw-bold mb-2">Menu Utama</div>
                <nav class="nav flex-column">
                    <a class="nav-link <?= ($aktif ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_PATH ?>/">Dashboard</a>
                    <div class="text-uppercase text-muted small fw-bold mt-3 mb-2">Master Data</div>
                    <a class="nav-link <?= ($aktif ?? '') === 'mahasiswa' ? 'active' : '' ?>" href="<?= BASE_PATH ?>/mahasiswa">Mahasiswa</a>
                    <a class="nav-link <?= ($aktif ?? '') === 'dosen' ? 'active' : '' ?>" href="<?= BASE_PATH ?>/dosen">Dosen</a>
                    <a class="nav-link <?= ($aktif ?? '') === 'matakuliah' ? 'active' : '' ?>" href="<?= BASE_PATH ?>/matakuliah">Mata Kuliah</a>
                    <div class="text-uppercase text-muted small fw-bold mt-3 mb-2">Akademik</div>
                    <!-- Anggota 2: tambahkan menu KRS & Nilai di bawah baris ini -->
                    <a class="nav-link <?= ($aktif ?? '') === 'statistik' ? 'active' : '' ?>" href="<?= BASE_PATH ?>/statistik">Statistik MK</a>
                </nav>
            </aside>

            <main class="col-md-10 p-4">
                <?php if ($flash = get_flash()): ?>
                    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formHapus" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Yakin ingin menghapus data <strong id="namaHapus"></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-hapus-url]');
            if (!btn) return;
            document.getElementById('formHapus').action = btn.dataset.hapusUrl;
            document.getElementById('namaHapus').textContent = btn.dataset.hapusNama || 'ini';
            new bootstrap.Modal(document.getElementById('modalHapus')).show();
        });
    </script>
</body>
</html>
