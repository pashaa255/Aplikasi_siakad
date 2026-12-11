<div class="mb-3">
    <h4 class="mb-0"><?= $mode === 'tambah' ? 'Tambah Dosen' : 'Ubah Dosen' ?></h4>
</div>

<div class="card shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form method="POST" action="<?= BASE_PATH ?>/dosen/<?= $mode === 'tambah' ? 'simpan' : 'update' ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">NIDN</label>
                <input type="text" name="nidn" class="form-control" required maxlength="20"
                       value="<?= htmlspecialchars($data['nidn']) ?>"
                       <?= $mode === 'ubah' ? 'readonly' : '' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Dosen</label>
                <input type="text" name="nama_dosen" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($data['nama_dosen']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required maxlength="100"
                       value="<?= htmlspecialchars($data['email']) ?>">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= BASE_PATH ?>/dosen" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
