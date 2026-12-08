<?php $z = $izin; $v = function ($f, $d = '') use ($z) { return set_value($f, $z ? $z->$f : $d); };
$pilih = set_value('karyawan', $z ? $z->tipe_karyawan.':'.$z->karyawan_id : ''); ?>
<div class="content-card" style="max-width:720px">
    <h3 class="fw-bold"><?= $z ? 'Edit Izin' : 'Catat Izin / Sakit / Cuti' ?></h3><hr>
    <form method="post" action="<?= site_url($z ? 'dolphin/izin/update/'.$z->id : 'dolphin/izin/simpan') ?>">
        <div class="row g-3">
            <div class="col-12"><label class="form-label">Karyawan</label>
                <div class="row g-2 mb-2">
                    <div class="col-sm-7"><input type="text" id="cariKaryawan" class="form-control" placeholder="Cari nama / NIK (contoh: DOL-001)"></div>
                    <div class="col-sm-5"><select id="filterAsal" class="form-select">
                        <option value="">Semua karyawan</option>
                        <option value="yayasan">Karyawan Yayasan</option>
                        <option value="dolphin">Karyawan PT Dolphin</option>
                    </select></div>
                </div>
                <select id="pilihKaryawan" name="karyawan" class="form-select" required><option value="">- Pilih karyawan aktif -</option>
                <optgroup label="Karyawan Yayasan">
                <?php foreach ($karyawan_yayasan as $k): $val = 'yayasan:'.$k->id; ?><option value="<?= $val ?>" <?= $pilih === $val ? 'selected' : '' ?>><?= html_escape($k->nik_internal.' - '.$k->nama) ?></option><?php endforeach; ?>
                </optgroup>
                <optgroup label="Karyawan PT Dolphin">
                <?php foreach ($karyawan_dolphin as $k): $val = 'dolphin:'.$k->id; ?><option value="<?= $val ?>" <?= $pilih === $val ? 'selected' : '' ?>><?= html_escape($k->nik_internal.' - '.$k->nama) ?></option><?php endforeach; ?>
                </optgroup>
                </select>
                <div class="form-text">Karyawan PT Dolphin ada di grup "Karyawan PT Dolphin"; gunakan kolom cari agar lebih cepat.</div></div>
            <div class="col-md-4"><label class="form-label">Jenis</label>
                <select name="jenis" class="form-select">
                <?php foreach (array('izin'=>'Izin','sakit'=>'Sakit','cuti'=>'Cuti') as $val => $lb): ?><option value="<?= $val ?>" <?= $v('jenis','izin') === $val ? 'selected' : '' ?>><?= $lb ?></option><?php endforeach; ?>
                </select></div>
            <div class="col-md-4"><label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?= html_escape($v('tanggal_mulai', date('Y-m-d'))) ?>" required></div>
            <div class="col-md-4"><label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?= html_escape($v('tanggal_selesai', date('Y-m-d'))) ?>" required></div>
            <div class="col-12"><label class="form-label">Alasan / Keterangan</label>
                <input type="text" name="alasan" class="form-control" maxlength="255" value="<?= html_escape($v('alasan')) ?>"></div>
            <div class="col-12">
                <div class="alert alert-warning mb-0 small"><i class="bi bi-info-circle me-1"></i>Karyawan <b>Yayasan</b> akan berstatus <b>Menunggu</b> (verifikasi Admin Yayasan). Karyawan <b>PT Dolphin</b> langsung tercatat tanpa verifikasi.</div>
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('dolphin/izin') ?>" class="btn btn-outline-secondary">Batal</a></div>
    </form>
</div>
<script>
(function () {
    var sel = document.getElementById('pilihKaryawan');
    var cari = document.getElementById('cariKaryawan');
    var asal = document.getElementById('filterAsal');
    if (!sel || !cari || !asal) { return; }

    var placeholder = sel.options[0] ? sel.options[0].text : '- Pilih karyawan aktif -';
    var groups = [];
    Array.prototype.forEach.call(sel.getElementsByTagName('optgroup'), function (g) {
        var opts = [];
        Array.prototype.forEach.call(g.getElementsByTagName('option'), function (o) {
            opts.push({ v: o.value, t: o.text });
        });
        groups.push({ label: g.label, tipe: g.label.toLowerCase().indexOf('dolphin') !== -1 ? 'dolphin' : 'yayasan', opts: opts });
    });

    function render() {
        var q = String(cari.value || '').toLowerCase().trim();
        var f = asal.value;
        var keep = sel.value;

        while (sel.options.length) { sel.remove(0); }
        var def = document.createElement('option');
        def.value = ''; def.text = placeholder;
        sel.appendChild(def);

        var ketemu = false;
        groups.forEach(function (g) {
            if (f !== '' && g.tipe !== f) { return; }
            var og = document.createElement('optgroup');
            og.label = g.label;
            g.opts.forEach(function (o) {
                if (q !== '' && o.t.toLowerCase().indexOf(q) === -1 && o.v.toLowerCase().indexOf(q) === -1) { return; }
                var op = document.createElement('option');
                op.value = o.v; op.text = o.t;
                og.appendChild(op);
                if (o.v === keep) { op.selected = true; ketemu = true; }
            });
            if (og.children.length) { sel.appendChild(og); }
        });
        if (!ketemu) { sel.value = ''; }
    }

    cari.addEventListener('input', render);
    asal.addEventListener('change', render);
})();
</script>
