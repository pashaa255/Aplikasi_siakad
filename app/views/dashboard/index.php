<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Dashboard SiAkad</h4>
        <small class="text-muted">Semester Aktif: <strong><?= htmlspecialchars($semester) ?></strong></small>
    </div>
    <a href="<?= BASE_PATH ?>/statistik" class="btn btn-sm btn-primary">Lihat Statistik MK</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-start border-primary border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Mahasiswa</div>
                <div class="fs-2 fw-bold text-primary"><?= (int) $jmlMhs ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-start border-success border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Dosen</div>
                <div class="fs-2 fw-bold text-success"><?= (int) $jmlDosen ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-start border-warning border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Mata Kuliah</div>
                <div class="fs-2 fw-bold text-warning"><?= (int) $jmlMk ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-start border-info border-4 h-100">
            <div class="card-body">
                <div class="text-muted small">KRS Semester Aktif</div>
                <div class="fs-2 fw-bold text-info"><?= (int) $jmlKrsAktif ?></div>
                <div class="text-muted small"><?= (int) $mhsAktif ?> mahasiswa aktif</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Grafik Jumlah Mahasiswa per Program Studi <span class="badge bg-danger ms-1">2a</span>
            </div>
            <div class="card-body">
                <?php if (empty($prodi)): ?>
                    <p class="text-muted mb-0">Belum ada data mahasiswa.</p>
                <?php else: ?>
                    <canvas id="chartProdi" style="max-height: 270px;"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Rincian Mahasiswa per Prodi <span class="badge bg-danger ms-1">2a</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Program Studi</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Proporsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($prodi)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Belum ada data.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($prodi as $p): ?>
                                <?php
                                $jml = (int) $p['jumlah_mahasiswa'];
                                $persen = $jmlMhs > 0 ? round(($jml / $jmlMhs) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['prodi']) ?></td>
                                    <td class="text-end fw-bold"><?= $jml ?></td>
                                    <td class="text-end text-muted"><?= number_format($persen, 1) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Ringkasan Pengambilan KRS per Semester</div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Semester</th>
                            <th class="text-center">Mhs Aktif</th>
                            <th class="text-center">Total Baris KRS</th>
                            <th class="text-center">Sudah Dinilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekapSemester)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada data KRS.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rekapSemester as $rs): ?>
                                <tr>
                                    <td>
                                        <a href="<?= BASE_PATH ?>/statistik?semester=<?= urlencode($rs['semester']) ?>" class="text-decoration-none fw-semibold">
                                            <?= htmlspecialchars($rs['semester']) ?>
                                        </a>
                                    </td>
                                    <td class="text-center"><?= (int) $rs['jumlah_mahasiswa'] ?></td>
                                    <td class="text-center"><?= (int) $rs['total_pengambilan'] ?></td>
                                    <td class="text-center"><?= (int) $rs['sudah_dinilai'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                MK Tanpa Peserta (<?= htmlspecialchars($semester) ?>) <span class="badge bg-danger ms-1">2h</span>
            </div>
            <div class="card-body">
                <?php if (empty($mkKosong)): ?>
                    <div class="text-success small">Semua mata kuliah sudah memiliki peserta pada semester ini.</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($mkKosong as $k): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center text-muted">
                                <span><?= htmlspecialchars($k['kode_mk'] . ' - ' . $k['nama_mk']) ?></span>
                                <span class="badge bg-secondary">0 peserta</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($prodi)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
if (typeof Chart !== 'undefined') {
    new Chart(document.getElementById('chartProdi'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($prodi, 'prodi')) ?>,
            datasets: [{
                label: 'Jumlah Mahasiswa',
                data: <?= json_encode(array_map('intval', array_column($prodi, 'jumlah_mahasiswa'))) ?>,
                backgroundColor: ['#3b49df', '#5c6bc0', '#7986cb', '#9fa8da', '#3949ab'],
                borderRadius: 6,
                maxBarThickness: 72
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, precision: 0 }
                }
            }
        }
    });
}
</script>
<?php endif; ?>
