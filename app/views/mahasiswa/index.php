<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Mahasiswa</h4>
    <a href="<?= BASE_PATH ?>/mahasiswa/tambah" class="btn btn-primary">+ Tambah Mahasiswa</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="<?= BASE_PATH ?>/mahasiswa" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Cari NIM, nama, atau prodi..."
                       value="<?= htmlspecialchars($keyword) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="<?= BASE_PATH ?>/mahasiswa" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mahasiswa)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data mahasiswa.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mahasiswa as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nim']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['prodi']) ?></td>
                                <td><?= htmlspecialchars((string) $row['angkatan']) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_PATH ?>/mahasiswa/ubah?nim=<?= urlencode($row['nim']) ?>"
                                       class="btn btn-sm btn-warning">Ubah</a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-hapus-url="<?= BASE_PATH ?>/mahasiswa/hapus?nim=<?= urlencode($row['nim']) ?>"
                                            data-hapus-nama="<?= htmlspecialchars($row['nim'] . ' - ' . $row['nama']) ?>">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">Total <?= $total ?> mahasiswa</small>
                <ul class="pagination pagination-sm mb-0">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_PATH ?>/mahasiswa?q=<?= urlencode($keyword) ?>&page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
