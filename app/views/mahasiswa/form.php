<div class="mb-3">
    <h4 class="mb-0"><?= $mode === 'tambah' ? 'Tambah Mahasiswa' : 'Ubah Mahasiswa' ?></h4>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="<?= BASE_PATH ?>/mahasiswa/<?= $mode === 'tambah' ? 'simpan' : 'update' ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" required maxlength="20"
                       value="<?= htmlspecialchars($data['nim']) ?>"
                       <?= $mode === 'ubah' ? 'readonly' : '' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($data['nama']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" class="form-control" required maxlength="50"
                       placeholder="Contoh: Informatika"
                       value="<?= htmlspecialchars($data['prodi']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Angkatan</label>
                <input type="number" name="angkatan" class="form-control" required min="2000" max="2099"
                       value="<?= htmlspecialchars((string) $data['angkatan']) ?>">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= BASE_PATH ?>/mahasiswa" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
