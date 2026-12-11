<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Mata Kuliah &amp; Dosen Pengampu <span class="badge bg-danger">2b</span></h4>
    <a href="<?= BASE_PATH ?>/matakuliah/tambah" class="btn btn-primary">+ Tambah Mata Kuliah</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="<?= BASE_PATH ?>/matakuliah" class="row g-2 mb-3">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" placeholder="Cari kode MK, nama MK, atau dosen..."
                       value="<?= htmlspecialchars($keyword) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="<?= BASE_PATH ?>/matakuliah" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th>Dosen Pengampu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($matakuliah)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data mata kuliah.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($matakuliah as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($row['kode_mk']) ?></td>
                                <td><?= htmlspecialchars($row['nama_mk']) ?></td>
                                <td class="text-center"><?= (int) $row['sks'] ?></td>
                                <td><?= htmlspecialchars($row['nama_dosen']) ?> <small class="text-muted">(<?= htmlspecialchars($row['nidn']) ?>)</small></td>
                                <td class="text-end">
                                    <a href="<?= BASE_PATH ?>/matakuliah/ubah?kode_mk=<?= urlencode($row['kode_mk']) ?>"
                                       class="btn btn-sm btn-warning">Ubah</a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-hapus-url="<?= BASE_PATH ?>/matakuliah/hapus?kode_mk=<?= urlencode($row['kode_mk']) ?>"
                                            data-hapus-nama="<?= htmlspecialchars($row['kode_mk'] . ' - ' . $row['nama_mk']) ?>">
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
                <small class="text-muted">Total <?= $total ?> mata kuliah</small>
                <ul class="pagination pagination-sm mb-0">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_PATH ?>/matakuliah?q=<?= urlencode($keyword) ?>&page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
