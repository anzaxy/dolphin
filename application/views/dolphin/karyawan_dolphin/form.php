<?php $k = $karyawan; $v = function ($f, $d = '') use ($k) { return set_value($f, $k ? $k->$f : $d); }; ?>
<div class="content-card" style="max-width:760px">
    <h3 class="fw-bold"><?= $k ? 'Edit Karyawan' : 'Tambah Karyawan' ?> PT Dolphin</h3><hr>
    <form method="post" action="<?= site_url($k ? 'dolphin/karyawan_dolphin/update/'.$k->id : 'dolphin/karyawan_dolphin/simpan') ?>">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">NIK / No. Karyawan</label>
                <input type="text" name="nik_internal" class="form-control" value="<?= html_escape($v('nik_internal')) ?>" required></div>
            <div class="col-md-6"><label class="form-label">ID Fingerprint</label>
                <input type="text" name="id_fingerprint" class="form-control" value="<?= html_escape($v('id_fingerprint')) ?>" required>
                <div class="form-text">Sama dengan ID/PIN karyawan di mesin fingerprint (tidak boleh sama dengan karyawan lain).</div></div>
            <div class="col-md-8"><label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= html_escape($v('nama')) ?>" required></div>
            <div class="col-md-4"><label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">- Pilih -</option>
                    <option value="L" <?= $v('jenis_kelamin') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $v('jenis_kelamin') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select></div>
            <div class="col-12"><label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" maxlength="500"><?= html_escape($v('alamat')) ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Bagian</label>
                <select name="bagian_id" class="form-select"><option value="">- Pilih -</option>
                <?php foreach ($bagian as $b): ?><option value="<?= $b->id ?>" <?= (string)$v('bagian_id') === (string)$b->id ? 'selected' : '' ?>><?= html_escape($b->nama) ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-6"><label class="form-label">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" value="<?= html_escape($v('tanggal_masuk')) ?>"></div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('dolphin/karyawan_dolphin') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
    <p class="small text-muted mt-3 mb-0">Jadwal shift diatur di menu Jadwal. Status aktif/nonaktif diatur lewat tombol di daftar karyawan.</p>
</div>
