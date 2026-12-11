<h4 class="mb-3">Dashboard SiAkad</h4>
<p class="text-muted">Semester Aktif: <strong><?= SEMESTER_AKTIF ?></strong></p>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa</div>
                <div class="fs-2 fw-bold text-primary"><?= (int) $jmlMhs ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body">
                <div class="text-muted small">Total Dosen</div>
                <div class="fs-2 fw-bold text-success"><?= (int) $jmlDosen ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <div class="text-muted small">Total Mata Kuliah</div>
                <div class="fs-2 fw-bold text-warning"><?= (int) $jmlMk ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Jumlah Mahasiswa per Program Studi <span class="badge bg-danger ms-1">2a</span></div>
    <div class="card-body">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Program Studi</th>
                    <th class="text-end">Jumlah Mahasiswa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prodi as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['prodi']) ?></td>
                        <td class="text-end fw-bold"><?= (int) $p['jumlah'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
