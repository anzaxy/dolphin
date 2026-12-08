<?php
$labels = array('A' => 'Grup A', 'B' => 'Grup B', 'C' => 'Grup C', 'D' => 'Grup D', '' => 'Belum ada Grup');
$warna  = array('A' => '#FF7A00', 'B' => '#0D6EFD', 'C' => '#198754', 'D' => '#6C757D', '' => '#ADB5BD');
$chip_url = function ($g) use ($tipe, $q) {
    return site_url('dolphin/formasi').'?tipe='.$tipe.($q !== '' ? '&q='.urlencode($q) : '').($g !== '' ? '&grup='.$g : '');
};
$ada = FALSE;
$jumlah_baris = 0;
foreach ($kelompok as $daftar) { $jumlah_baris += count($daftar); if (!empty($daftar)) { $ada = TRUE; } }
?>
<style>
    .formasi-tabs .nav-link { color: #6c757d; border: none; border-bottom: 3px solid transparent; font-weight: 700; }
    .formasi-tabs .nav-link:hover { color: #FF7A00; border-bottom-color: #FFE0B2; }
    .formasi-tabs .nav-link.active { color: #FF7A00 !important; background: transparent !important; border-bottom: 3px solid #FF7A00 !important; }
    .formasi-table td, .formasi-table th { vertical-align: middle; }
    .formasi-table thead th { position: sticky; top: 0; background: #212529; color: #fff; z-index: 1; }
    .formasi-table .form-select-sm, .formasi-table .form-control-sm { min-width: 110px; }
    .formasi-scroll { max-height: 58vh; overflow-y: auto; }
    .formasi-chip { font-weight: 700; border-radius: 999px; }
    .formasi-chip.active-chip { color: #fff !important; border-color: transparent !important; }
    .accordion-button:not(.collapsed) { background-color: #FFF7EF; color: #1F2A37; box-shadow: none; }
    .accordion-button:focus { box-shadow: none; }
</style>

<div class="content-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-0">Formasi Shift Karyawan</h3>
            <div class="text-muted">Susun area, group (A/B/C/D), dan shift utama (1/2/3) sebelum menjadwalkan per tanggal.</div>
        </div>
        <a href="<?= site_url('dolphin/jadwal') ?>" class="btn btn-outline-dark">
            <i class="bi bi-arrow-right-circle me-1"></i> Lanjut ke Atur Shift
        </a>
    </div>

    <div class="alert alert-info py-2 small">
        <i class="bi bi-info-circle-fill me-1"></i>
        Karyawan dikelompokkan per grup. Belum sempat mengisi manual? Klik <strong>Bagi Otomatis A/B/C/D</strong> untuk membagi per area/bagian, lalu klik <strong>Simpan Semua</strong> sekali saja.
        Formasi menjadi shift default di menu Atur Shift dan dasar tombol <strong>Terapkan Formasi</strong>.
    </div>

    <ul class="nav formasi-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link <?= $tipe === 'yayasan' ? 'active' : '' ?>" href="<?= site_url('dolphin/formasi?tipe=yayasan') ?>">
                <i class="bi bi-people-fill me-1"></i> Karyawan Yayasan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $tipe === 'dolphin' ? 'active' : '' ?>" href="<?= site_url('dolphin/formasi?tipe=dolphin') ?>">
                <i class="bi bi-person-badge-fill me-1"></i> Karyawan PT Dolphin
            </a>
        </li>
    </ul>

    <form method="get" action="<?= site_url('dolphin/formasi') ?>" class="row g-2 align-items-center mb-3">
        <input type="hidden" name="tipe" value="<?= html_escape($tipe) ?>">
        <?php if ($filter_grup !== ''): ?><input type="hidden" name="grup" value="<?= html_escape($filter_grup) ?>"><?php endif; ?>
        <div class="col-md-5">
            <input type="text" name="q" class="form-control" placeholder="Cari nama / NIK" value="<?= html_escape($q) ?>">
        </div>
        <div class="col-auto"><button class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button></div>
        <?php if ($q !== '' || $filter_grup !== ''): ?>
            <div class="col-auto">
                <a href="<?= site_url('dolphin/formasi?tipe='.$tipe) ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        <?php endif; ?>
        <div class="col text-md-end text-muted small">Total <strong><?= $total ?></strong> karyawan aktif</div>
    </form>

    <!-- Filter grup -->
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <span class="text-muted small me-1">Filter grup:</span>
        <a href="<?= $chip_url('') ?>" class="btn btn-sm formasi-chip <?= $filter_grup === '' ? 'active-chip' : 'btn-outline-secondary' ?>"
           style="<?= $filter_grup === '' ? 'background:#FF7A00' : '' ?>">Semua (<?= $total ?>)</a>
        <?php foreach (array('A', 'B', 'C', 'D') as $g): ?>
            <a href="<?= $chip_url($g) ?>" class="btn btn-sm formasi-chip <?= $filter_grup === $g ? 'active-chip' : 'btn-outline-secondary' ?>"
               style="<?= $filter_grup === $g ? 'background:'.$warna[$g] : '' ?>">
                <?= $labels[$g] ?> (<?= $jumlah_grup[$g] ?>)
            </a>
        <?php endforeach; ?>
        <a href="<?= $chip_url('none') ?>" class="btn btn-sm formasi-chip <?= $filter_grup === 'none' ? 'active-chip' : 'btn-outline-secondary' ?>"
           style="<?= $filter_grup === 'none' ? 'background:'.$warna[''] : '' ?>">
            Belum ada grup (<?= $jumlah_grup[''] ?>)
        </a>
    </div>

    <?php if (!$ada): ?>
        <div class="alert alert-warning text-center mb-0">
            <?= $q !== '' ? 'Tidak ada karyawan yang cocok dengan pencarian ini.' : 'Belum ada karyawan aktif.' ?>
        </div>
    <?php else: ?>
    <form method="post" action="<?= site_url('dolphin/formasi/simpan_semua') ?>" id="formFormasi">
        <input type="hidden" name="tipe" value="<?= html_escape($tipe) ?>">
        <input type="hidden" name="q" value="<?= html_escape($q) ?>">
        <input type="hidden" name="filter_grup" value="<?= html_escape($filter_grup) ?>">
        <input type="hidden" name="payload" id="formPayload" value="">
        <input type="hidden" name="expected_rows" value="<?= (int)$jumlah_baris ?>">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="small text-muted">
                <i class="bi bi-info-circle me-1"></i> Ubah area, group, atau shift pada daftar di bawah, lalu klik <strong>Simpan Semua</strong>.
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-dark" id="btnBagiGrup">
                    <i class="bi bi-shuffle me-1"></i> Bagi Otomatis A/B/C/D
                </button>
                <button type="submit" class="btn text-white" style="background:#FF7A00">
                    <i class="bi bi-save me-1"></i> Simpan Semua
                </button>
            </div>
        </div>

        <div id="infoBagiGrup" class="alert alert-warning py-2 small d-none">
            Grup sudah dibagi otomatis per area/bagian. Periksa hasilnya (masih bisa diubah manual), lalu klik <strong>Simpan Semua</strong>.
        </div>

        <div class="accordion" id="accordionFormasi">
        <?php foreach ($labels as $kunci => $label):
            if (!array_key_exists($kunci, $kelompok)) { continue; }
            $daftar = $kelompok[$kunci];
            $dom = 'grup_'.($kunci !== '' ? strtolower($kunci) : 'tanpa');
            $buka = ($filter_grup !== ''); ?>
        <div class="accordion-item mb-2 border rounded overflow-hidden">
            <h2 class="accordion-header">
                <button class="accordion-button fw-bold <?= $buka ? '' : 'collapsed' ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#<?= $dom ?>" aria-expanded="<?= $buka ? 'true' : 'false' ?>">
                    <span class="badge me-2" style="background: <?= $warna[$kunci] ?>"><?= $label ?></span>
                    <span class="text-muted fw-normal"><?= count($daftar) ?> karyawan</span>
                </button>
            </h2>
            <div id="<?= $dom ?>" class="accordion-collapse collapse <?= $buka ? 'show' : '' ?>" data-bs-parent="#accordionFormasi">
                <div class="accordion-body p-0">
                    <?php if (empty($daftar)): ?>
                        <p class="text-center text-muted small py-4 mb-0">Belum ada karyawan di grup ini.</p>
                    <?php else: ?>
                    <div class="formasi-scroll">
                        <table class="table table-hover formasi-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:110px">NIK</th>
                                    <th>Nama</th>
                                    <th>Bagian</th>
                                    <th style="width:180px">Area</th>
                                    <th style="width:110px">Group</th>
                                    <th style="width:210px">Shift Utama</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftar as $k): $id = (int)$k->id; ?>
                                <tr>
                                    <td><?= html_escape($k->nik_internal) ?></td>
                                    <td class="fw-bold"><?= html_escape($k->nama) ?></td>
                                    <td><?= html_escape($k->bagian_nama ?? '-') ?></td>
                                    <td>
                                        <input type="text" name="area[<?= $id ?>]" class="form-control form-control-sm" maxlength="50"
                                               list="daftarArea" placeholder="Area kerja" value="<?= html_escape($k->area ?? '') ?>">
                                    </td>
                                    <td>
                                        <select name="grup[<?= $id ?>]" class="form-select form-select-sm">
                                            <option value="">-</option>
                                            <?php foreach (array('A', 'B', 'C', 'D') as $g): ?>
                                                <option value="<?= $g ?>" <?= $k->grup === $g ? 'selected' : '' ?>><?= $g ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="shift_id[<?= $id ?>]" class="form-select form-select-sm" required>
                                            <?php foreach ($shifts as $s): ?>
                                                <option value="<?= $s->id ?>" <?= (int)$k->shift_id === (int)$s->id ? 'selected' : '' ?>>
                                                    <?= html_escape($s->nama) ?> (<?= substr($s->jam_masuk, 0, 5) ?>–<?= substr($s->jam_pulang, 0, 5) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>

        <div class="text-end mt-3">
            <button type="submit" class="btn text-white" style="background:#FF7A00">
                <i class="bi bi-save me-1"></i> Simpan Semua Perubahan
            </button>
        </div>
    </form>
    <?php endif; ?>

    <datalist id="daftarArea">
        <?php foreach ($saran_area as $a): ?><option value="<?= html_escape($a) ?>"></option><?php endforeach; ?>
    </datalist>
</div>

<script>
(function () {
    var form = document.getElementById('formFormasi');
    if (!form) { return; }
    // Kirim seluruh baris sebagai satu field JSON: form dengan 300+ karyawan
    // (3 field per baris) melebihi max_input_vars PHP dan terpotong diam-diam.
    form.addEventListener('submit', function () {
        var rows = [];
        form.querySelectorAll('tbody tr').forEach(function (tr) {
            var area = tr.querySelector('input[name^="area["]');
            var grup = tr.querySelector('select[name^="grup["]');
            var shift = tr.querySelector('select[name^="shift_id["]');
            if (!area || !grup || !shift) { return; }
            var m = area.name.match(/\[(\d+)\]/);
            if (!m) { return; }
            rows.push({
                id: parseInt(m[1], 10),
                area: area.value,
                grup: grup.value,
                shift_id: parseInt(shift.value, 10) || 0
            });
        });
        document.getElementById('formPayload').value = JSON.stringify(rows);
    });

    // Bagi otomatis: karyawan dikelompokkan per area (fallback: bagian),
    // lalu dibagi rata berurutan ke Grup A, B, C, D.
    var btnBagi = document.getElementById('btnBagiGrup');
    if (btnBagi) {
        btnBagi.addEventListener('click', function () {
            var rows = [];
            form.querySelectorAll('tbody tr').forEach(function (tr) {
                var area = tr.querySelector('input[name^="area["]');
                var grup = tr.querySelector('select[name^="grup["]');
                if (!area || !grup) { return; }
                var bagian = tr.children[2] ? tr.children[2].textContent.trim() : '';
                var nama = tr.children[1] ? tr.children[1].textContent.trim() : '';
                rows.push({
                    kunci: area.value.trim() || bagian || 'Tanpa Area',
                    nama: nama,
                    sel: grup
                });
            });
            if (!rows.length) { return; }
            if (!confirm('Grup A/B/C/D untuk ' + rows.length + ' karyawan yang tampil akan diisi otomatis per area/bagian. Lanjutkan?')) {
                return;
            }

            var perKunci = {};
            rows.forEach(function (r) {
                (perKunci[r.kunci] = perKunci[r.kunci] || []).push(r);
            });

            var labels = ['A', 'B', 'C', 'D'];
            Object.keys(perKunci).forEach(function (kunci) {
                var list = perKunci[kunci].sort(function (a, b) {
                    return a.nama.localeCompare(b.nama, 'id');
                });
                var n = list.length;
                var base = Math.floor(n / 4);
                var lebih = n % 4;
                var idx = 0;
                for (var g = 0; g < 4; g++) {
                    var jumlah = base + (g < lebih ? 1 : 0);
                    for (var i = 0; i < jumlah; i++) {
                        list[idx++].sel.value = labels[g];
                    }
                }
            });

            var info = document.getElementById('infoBagiGrup');
            if (info) { info.classList.remove('d-none'); }
        });
    }
})();
</script>
