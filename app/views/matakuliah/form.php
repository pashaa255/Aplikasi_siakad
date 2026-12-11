<div class="mb-3">
    <h4 class="mb-0"><?= $mode === 'tambah' ? 'Tambah Mata Kuliah' : 'Ubah Mata Kuliah' ?></h4>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="<?= BASE_PATH ?>/matakuliah/<?= $mode === 'tambah' ? 'simpan' : 'update' ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Kode Mata Kuliah</label>
                <input type="text" name="kode_mk" class="form-control" required maxlength="15"
                       placeholder="Contoh: IF201"
                       value="<?= htmlspecialchars($data['kode_mk']) ?>"
                       <?= $mode === 'ubah' ? 'readonly' : '' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($data['nama_mk']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control" required min="1" max="6"
                       value="<?= htmlspecialchars((string) $data['sks']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Dosen Pengampu</label>
                <select name="nidn" class="form-select" required>
                    <option value="">-- Pilih Dosen Pengampu --</option>
                    <?php foreach ($daftarDosen as $dsn): ?>
                        <option value="<?= htmlspecialchars($dsn['nidn']) ?>"
                                <?= $data['nidn'] === $dsn['nidn'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dsn['nama_dosen'] . ' (' . $dsn['nidn'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= BASE_PATH ?>/matakuliah" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
