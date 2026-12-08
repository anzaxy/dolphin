<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Data Karyawan Yayasan</h3>
        <?php if ($can_edit): ?>
            <a href="<?= site_url($base.'/tambah') ?>" class="btn btn-primary">+ Tambah Karyawan</a>
        <?php endif; ?>
    </div>
    
    <?php if (!$can_edit): ?>
        <div class="alert alert-info py-2">Data ini hanya dapat dilihat. Penambahan karyawan, perubahan data, dan status aktif/nonaktif dikelola oleh Yayasan Rajawali.</div>
    <?php endif; ?>
    
    <!-- Form Filter -->
    <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Cari nama / NIK / ID fingerprint" value="<?= html_escape($filter['q']) ?>">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="aktif" <?= $filter['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filter['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
    </form>

    <!-- Tabel Data -->
    <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Alamat</th>
                <th>ID Fingerprint</th>
                <th>Bagian</th>
                <!-- <th>Shift</th>  <-- DIHAPUS -->
                <th>Tgl Masuk</th>
                <th>Status</th>
                <?php if ($can_edit): ?><th style="width:210px">Aksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php if (!$karyawan): ?>
            <tr>
                <!-- Colspan disesuaikan menjadi 9 (dari 10) -->
                <td colspan="<?= $can_edit ? '9' : '8' ?>" class="text-center text-muted">Belum ada data.</td>
            </tr>
        <?php endif; ?>
        
        <?php foreach ($karyawan as $k): ?>
            <tr class="<?= $k->aktif ? '' : 'table-secondary' ?>">
                <td><?= html_escape($k->nik_internal) ?></td>
                <td class="fw-bold"><?= html_escape($k->nama) ?></td>
                <td>
                    <?php if($k->jenis_kelamin == 'L'): ?>
                        <span class="badge bg-primary">Laki-laki</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Perempuan</span>
                    <?php endif; ?>
                </td>
                <td><?= html_escape($k->alamat) ?></td>
                <td><span class="badge bg-secondary"><?= html_escape($k->id_fingerprint) ?></span></td>
                <td><?= html_escape($k->bagian) ?></td>
                <!-- <td><?= html_escape($k->shift) ?></td>  <-- DIHAPUS -->
                <td><?= date('d M Y', strtotime($k->tanggal_masuk)) ?></td>
                <td>
                    <span class="badge bg-<?= $k->aktif ? 'success' : 'secondary' ?>">
                        <?= $k->aktif ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                </td>
                <?php if ($can_edit): ?>
                <td>
                    <a href="<?= site_url($base.'/edit/'.$k->id) ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                    <form method="post" action="<?= site_url($base.'/toggle/'.$k->id) ?>" class="d-inline"
                          onsubmit="return confirm('<?= $k->aktif ? 'Nonaktifkan' : 'Aktifkan' ?> karyawan ini?')">
                        <button class="btn btn-sm btn-<?= $k->aktif ? 'outline-danger' : 'outline-success' ?>">
                            <?= $k->aktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                        </button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>