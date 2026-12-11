<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Dosen</h4>
    <a href="<?= BASE_PATH ?>/dosen/tambah" class="btn btn-primary">+ Tambah Dosen</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-5">
                <form method="GET" action="<?= BASE_PATH ?>/dosen" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Cari NIDN, nama, atau email..."
                           value="<?= htmlspecialchars($keyword) ?>" <?= $filterBeban ? 'disabled' : '' ?>>
                    <button type="submit" class="btn btn-secondary" <?= $filterBeban ? 'disabled' : '' ?>>Cari</button>
                </form>
            </div>
            <div class="col-md-7 text-md-end">
                <?php if ($filterBeban): ?>
                    <a href="<?= BASE_PATH ?>/dosen" class="btn btn-outline-secondary">
                        Tampilkan Semua Dosen
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_PATH ?>/dosen?beban=1" class="btn btn-outline-primary">
                        Beban Mengajar &ge; 2 MK <span class="badge bg-danger ms-1">2d</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($filterBeban): ?>
            <div class="alert alert-info py-2">
                Menampilkan dosen dengan beban mengajar <strong>minimal 2 mata kuliah</strong> (Soal 2d).
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Email</th>
                        <th class="text-center">Jumlah MK</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dosen)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data dosen.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dosen as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($row['nidn']) ?></td>
                                <td><?= htmlspecialchars($row['nama_dosen']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td class="text-center">
                                    <span class="badge <?= (int) $row['jumlah_mk'] >= 2 ? 'bg-primary' : 'bg-secondary' ?>">
                                        <?= (int) $row['jumlah_mk'] ?> MK
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= BASE_PATH ?>/dosen/ubah?nidn=<?= urlencode($row['nidn']) ?>"
                                       class="btn btn-sm btn-warning">Ubah</a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-hapus-url="<?= BASE_PATH ?>/dosen/hapus?nidn=<?= urlencode($row['nidn']) ?>"
                                            data-hapus-nama="<?= htmlspecialchars($row['nidn'] . ' - ' . $row['nama_dosen']) ?>">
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
                <small class="text-muted">Total <?= $total ?> dosen</small>
                <ul class="pagination pagination-sm mb-0">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $query = $filterBeban
                            ? "beban=1&page={$i}"
                            : "q=" . urlencode($keyword) . "&page={$i}";
                        ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= BASE_PATH ?>/dosen?<?= $query ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
