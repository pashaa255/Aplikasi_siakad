<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0">Statistik Mata Kuliah</h4>
    <span class="text-muted small">
        Semester: <strong><?= htmlspecialchars($semester) ?></strong> &bull;
        Batas lulus: <strong><?= nilai_fmt($batasLulus) ?></strong>
    </span>
</div>

<!-- Filter Semester & Batas Lulus -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE_PATH ?>/statistik" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Semester</label>
                <select name="semester" class="form-select">
                    <?php foreach ($daftarSemester as $sem): ?>
                        <option value="<?= htmlspecialchars($sem) ?>" <?= $sem === $semester ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sem) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Batas Lulus</label>
                <input type="number" step="0.01" min="0" max="100" name="lulus" class="form-control"
                       value="<?= htmlspecialchars((string) $batasLulus) ?>">
            </div>
            <input type="hidden" name="mk" value="<?= htmlspecialchars($kodeMk) ?>">
            <input type="hidden" name="angkatan" value="<?= htmlspecialchars($angkatan) ?>">
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Terapkan</button>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan per MK (2g, 2j, 2h) & Grafik Rata-rata (2c) -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Ringkasan per Mata Kuliah
                <span class="badge bg-danger ms-1">2g</span>
                <span class="badge bg-danger">2j</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mata Kuliah</th>
                                <th class="text-center">Peserta</th>
                                <th class="text-center">Tertinggi</th>
                                <th class="text-center">Terendah</th>
                                <th class="text-center">Tdk Lulus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($ringkasan) && empty($mkKosong)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada data mata kuliah.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($ringkasan as $r): ?>
                                    <tr>
                                        <td>
                                            <a href="<?= BASE_PATH ?>/statistik?semester=<?= urlencode($semester) ?>&lulus=<?= urlencode((string) $batasLulus) ?>&mk=<?= urlencode($r['kode_mk']) ?>#daftar-peserta"
                                               class="text-decoration-none fw-semibold text-dark">
                                                <?= htmlspecialchars($r['nama_mk']) ?>
                                            </a>
                                            <small class="text-muted d-block"><?= htmlspecialchars($r['kode_mk']) ?> &bull; <?= (int) $r['sks'] ?> SKS</small>
                                        </td>
                                        <td class="text-center"><?= (int) $r['jumlah_peserta'] ?></td>
                                        <td class="text-center"><?= nilai_fmt($r['nilai_tertinggi']) ?></td>
                                        <td class="text-center"><?= nilai_fmt($r['nilai_terendah']) ?></td>
                                        <td class="text-center fw-bold <?= (int) $r['jumlah_tidak_lulus'] > 0 ? 'text-danger' : '' ?>">
                                            <?= (int) $r['jumlah_tidak_lulus'] ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php foreach ($mkKosong as $k): ?>
                                    <tr class="baris-kosong">
                                        <td>
                                            <?= htmlspecialchars($k['nama_mk']) ?>
                                            <small class="d-block"><?= htmlspecialchars($k['kode_mk']) ?> &bull; <?= (int) $k['sks'] ?> SKS</small>
                                        </td>
                                        <td colspan="4" class="text-center fst-italic">
                                            tidak ada peserta <span class="badge bg-danger ms-1">2h</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white text-muted small">
                Baris abu-abu menandakan mata kuliah tanpa peserta pada semester terpilih (Soal 2h). Nilai NULL ditampilkan sebagai "-".
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                Rata-rata (semua semester) <span class="badge bg-danger ms-1">2c</span>
            </div>
            <div class="card-body">
                <?php if (empty($rataRata)): ?>
                    <p class="text-muted mb-0">Belum ada nilai yang tercatat.</p>
                <?php else: ?>
                    <canvas id="chartRata" style="max-height: 220px;" class="mb-3"></canvas>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th class="text-end">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rataRata as $rr): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($rr['kode_mk']) ?></td>
                                    <td><?= htmlspecialchars($rr['nama_mk']) ?></td>
                                    <td class="text-end fw-bold"><?= nilai_fmt($rr['rata_rata']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Rekap khusus MK dengan Mahasiswa Tidak Lulus (Soal 2j: Seleksi + HAVING) -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">
        Mata Kuliah dengan Mahasiswa Tidak Lulus (&lt; <?= nilai_fmt($batasLulus) ?>)
        <span class="badge bg-danger ms-1">2j</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tidakLulusHaving)): ?>
            <div class="p-3 text-success small">
                Tidak ada mahasiswa dengan nilai di bawah <?= nilai_fmt($batasLulus) ?> pada semester <?= htmlspecialchars($semester) ?>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th class="text-center">Jumlah Tidak Lulus</th>
                            <th class="text-center">Nilai Terendah</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tidakLulusHaving as $tl): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($tl['kode_mk']) ?></td>
                                <td><?= htmlspecialchars($tl['nama_mk']) ?></td>
                                <td class="text-center fw-bold text-danger"><?= (int) $tl['jumlah_tidak_lulus'] ?> mahasiswa</td>
                                <td class="text-center text-danger"><?= nilai_fmt($tl['nilai_terendah']) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_PATH ?>/statistik?semester=<?= urlencode($semester) ?>&lulus=<?= urlencode((string) $batasLulus) ?>&mk=<?= urlencode($tl['kode_mk']) ?>#daftar-peserta"
                                       class="btn btn-sm btn-outline-secondary">Lihat Peserta</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Daftar Peserta Mata Kuliah (Soal 2f) -->
<div class="card shadow-sm" id="daftar-peserta">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-semibold">Daftar Peserta Mata Kuliah <span class="badge bg-danger ms-1">2f</span></span>
        <span class="small text-muted">
            <?= htmlspecialchars($namaMkTerpilih) ?>
            <?= $angkatan !== '' ? ' &bull; Angkatan ' . htmlspecialchars($angkatan) : ' &bull; Semua Angkatan' ?>
        </span>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= BASE_PATH ?>/statistik#daftar-peserta" class="row g-2 mb-3">
            <input type="hidden" name="semester" value="<?= htmlspecialchars($semester) ?>">
            <input type="hidden" name="lulus" value="<?= htmlspecialchars((string) $batasLulus) ?>">
            <div class="col-md-5">
                <select name="mk" class="form-select">
                    <?php foreach ($daftarMk as $m): ?>
                        <option value="<?= htmlspecialchars($m['kode_mk']) ?>" <?= $m['kode_mk'] === $kodeMk ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['kode_mk'] . ' - ' . $m['nama_mk']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="angkatan" class="form-select">
                    <option value="">Semua Angkatan</option>
                    <?php foreach ($daftarAngkatan as $ang): ?>
                        <option value="<?= htmlspecialchars((string) $ang) ?>" <?= (string) $ang === $angkatan ? 'selected' : '' ?>>
                            Angkatan <?= htmlspecialchars((string) $ang) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Filter</button>
                <?php if ($angkatan !== ''): ?>
                    <a href="<?= BASE_PATH ?>/statistik?semester=<?= urlencode($semester) ?>&lulus=<?= urlencode((string) $batasLulus) ?>&mk=<?= urlencode($kodeMk) ?>#daftar-peserta"
                       class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-end">Nilai</th>
                        <th class="text-center">Huruf</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($peserta)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada peserta pada mata kuliah dan filter yang dipilih.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($peserta as $p): ?>
                            <?php
                            $nullNilai = $p['nilai_angka'] === null;
                            $tidakLulus = !$nullNilai && (float) $p['nilai_angka'] < $batasLulus;
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($p['nim']) ?></td>
                                <td><?= htmlspecialchars($p['nama']) ?></td>
                                <td><?= htmlspecialchars($p['prodi']) ?></td>
                                <td class="text-center"><?= htmlspecialchars((string) $p['angkatan']) ?></td>
                                <td class="text-end fw-semibold <?= $tidakLulus ? 'text-danger' : '' ?>">
                                    <?= nilai_fmt($p['nilai_angka']) ?>
                                </td>
                                <td class="text-center"><?= nilai_huruf($p['nilai_angka']) ?></td>
                                <td class="text-center">
                                    <?php if ($nullNilai): ?>
                                        <span class="badge bg-secondary">Belum dinilai</span>
                                    <?php elseif ($tidakLulus): ?>
                                        <span class="badge bg-danger">Tidak lulus</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Lulus</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($rataRata)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
if (typeof Chart !== 'undefined') {
    new Chart(document.getElementById('chartRata'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($rataRata, 'kode_mk')) ?>,
            datasets: [{
                label: 'Rata-rata Nilai',
                data: <?= json_encode(array_map('floatval', array_column($rataRata, 'rata_rata'))) ?>,
                backgroundColor: '#5c6bc0',
                borderRadius: 4,
                maxBarThickness: 28
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true, max: 100 }
            }
        }
    });
}
</script>
<?php endif; ?>
