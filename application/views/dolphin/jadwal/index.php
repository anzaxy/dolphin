<?php 
// =========================================================================
// FUNGSI BANTUAN UNTUK MERENDER JADWAL (ACCORDION)
// =========================================================================
if (!function_exists('_render_accordion_jadwal')) {
    function _render_accordion_jadwal($data_jadwal, $shift_master, $tipe, $bulan, $tahun, $minggu_ke) {
        if (empty($data_jadwal)) {
            echo '<div class="alert alert-warning">Belum ada data jadwal di minggu ini.</div>';
            return;
        }
        
        ksort($data_jadwal);
        $accordion_id = 'accordion_' . $tipe;

        echo '<div class="accordion" id="' . $accordion_id . '">';
        
        $index = 0;
        foreach ($data_jadwal as $tanggal => $shifts) {
            $index++;
            $collapse_id = 'collapse_' . $tipe . '_' . $index;
            $is_first = ($index == 1) ? 'show' : '';
            $collapsed = ($index == 1) ? '' : 'collapsed';
            
            $total_karyawan = 0;
            foreach ($shifts as $shift_data) {
                $total_karyawan += count($shift_data);
            }

            echo '<div class="accordion-item mb-2 border rounded shadow-sm">';
            echo '<h2 class="accordion-header" id="heading_' . $index . '">';
            
            echo '<div class="d-flex align-items-center bg-white border rounded p-2" style="cursor: pointer;">';
            
            echo '<button class="accordion-button ' . $collapsed . ' fw-bold fs-5 text-dark p-0 shadow-none bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#' . $collapse_id . '" aria-expanded="true" style="flex: 1;">';
            echo '<i class="bi bi-calendar-event me-2" style="color: #FF7A00;"></i> ' . date('l, d F Y', strtotime($tanggal));
            echo '<span class="badge ms-3 rounded-pill" style="background-color: #FF7A00;">' . $total_karyawan . ' Karyawan</span>';
            echo '</button>';
            
            // TOMBOL TAMBAH & CETAK JADWAL
            echo '<div class="ms-auto d-flex gap-2 me-2">';
            
            // Tombol Cetak
            echo '<a href="' . site_url('dolphin/jadwal/cetak?tanggal=' . $tanggal . '&tipe=' . $tipe) . '" target="_blank" class="btn btn-sm btn-secondary" title="Cetak Pengumuman">';
            echo '<i class="bi bi-printer"></i> Cetak';
            echo '</a>';
            
            // Tombol Tambah
            echo '<button type="button" class="btn btn-sm" style="background-color: #FF7A00; color: white;" onclick="event.stopPropagation(); openTambahJadwal(\'' . $tanggal . '\', \'' . $tipe . '\', ' . $bulan . ', ' . $tahun . ', ' . $minggu_ke . ')">';
            echo '<i class="bi bi-plus-lg"></i> Tambah';
            echo '</button>';
            
            echo '</div>'; // End Button Group
            
            echo '</div>'; // End Container
            echo '</h2>';
            
            echo '<div id="' . $collapse_id . '" class="accordion-collapse collapse ' . $is_first . '" data-bs-parent="#' . $accordion_id . '">';
            echo '<div class="accordion-body bg-light">';
            
            echo '<div class="row g-3">';
            foreach ($shift_master as $s) {
                $karyawan_di_shift_ini = $shifts[$s->id] ?? [];
                
                echo '<div class="col-md-4">';
                echo '<div class="card h-100 shadow-sm border-0 border-top border-4" style="border-top-color: #FF7A00 !important;">';
                echo '<div class="card-header bg-white fw-bold text-center border-0 pt-3" style="color: #FF7A00;">';
                echo html_escape($s->nama) . '<br><small class="text-muted">' . date('H:i', strtotime($s->jam_masuk)) . ' - ' . date('H:i', strtotime($s->jam_pulang)) . '</small>';
                echo '</div>';
                
                echo '<div class="card-body p-0" style="max-height: 300px; overflow-y: auto;">';
                if (empty($karyawan_di_shift_ini)) {
                    echo '<p class="text-center text-muted small py-4 mb-0">Belum ada jadwal</p>';
                } else {
                    echo '<ul class="list-group list-group-flush">';
                    foreach ($karyawan_di_shift_ini as $k) {
                        echo '<li class="list-group-item py-2">';
                        echo '<div class="d-flex justify-content-between align-items-center">';
                        
                        // Bagian Nama + Formasi
                        echo '<div style="max-width: 145px;">';
                        echo '<strong class="d-block text-truncate" title="' . html_escape($k->nama) . '">' . html_escape($k->nama) . '</strong>';
                        echo '<small class="text-muted d-block text-truncate">' . html_escape($k->bagian_nama ?? '-') . '</small>';
                        $meta = array();
                        if (!empty($k->f_grup)) { $meta[] = '<span class="badge bg-light text-dark border" title="Group">Grup ' . html_escape($k->f_grup) . '</span>'; }
                        if (!empty($k->f_area)) { $meta[] = '<span class="badge bg-light text-dark border" title="Area">' . html_escape($k->f_area) . '</span>'; }
                        if (!empty($meta)) { echo '<div class="mt-1 d-flex flex-wrap gap-1">' . implode('', $meta) . '</div>'; }
                        echo '</div>';
                        
                        // Bagian Form Ubah Shift
                        echo '<form method="post" action="' . site_url('dolphin/jadwal/simpan') . '" class="d-flex align-items-center gap-1">';
                        echo '<input type="hidden" name="karyawan_id" value="' . $k->id . '">';
                        echo '<input type="hidden" name="tipe_karyawan" value="' . $tipe . '">';
                        echo '<input type="hidden" name="tanggal" value="' . $k->tanggal . '">';
                        echo '<input type="hidden" name="bulan" value="' . $bulan . '">';
                        echo '<input type="hidden" name="tahun" value="' . $tahun . '">';
                        echo '<input type="hidden" name="minggu" value="' . $minggu_ke . '">';
                        
                        echo '<select name="shift_id" class="form-select form-select-sm" style="width: 100px; font-size: 0.75rem;">';
                        foreach ($shift_master as $opt) {
                            $selected = ($opt->id == $k->shift_id_jadwal) ? 'selected' : '';
                            echo '<option value="' . $opt->id . '" ' . $selected . '>' . html_escape($opt->nama) . '</option>';
                        }
                        echo '</select>';
                        
                        echo '<button type="submit" class="btn btn-sm" style="background-color: #FF7A00; color: white; padding: 2px 8px;" title="Pindah Shift">';
                        echo '<i class="bi bi-arrow-repeat"></i>';
                        echo '</button>';
                        
                        echo '</form>';
                        echo '</div>';
                        echo '</li>';
                    }
                    echo '</ul>';
                }
                echo '</div></div></div>';
            }
            echo '</div></div></div></div>';
        }
        echo '</div>';
    }
}
?>

<!-- STYLING CSS -->
<style>
    .nav-tabs .nav-link { color: #6c757d; border: none; border-bottom: 3px solid transparent; font-weight: bold; transition: all 0.3s ease; }
    .nav-tabs .nav-link:hover { color: #FF7A00; border-bottom: 3px solid #FFE0B2; }
    .nav-tabs .nav-link.active { color: #FF7A00 !important; background-color: transparent !important; border-bottom: 3px solid #FF7A00 !important; }
    .accordion-button:not(.collapsed) { background-color: transparent; box-shadow: none; }
    .accordion-button:focus { box-shadow: none; border-color: transparent; }
</style>

<!-- KONTEN UTAMA -->
<div class="content-card">
    <!-- Notifikasi -->
    <?php if($this->session->flashdata('sukses')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('sukses') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Jadwal Shift Kerja</h3>
        
        <div class="d-flex gap-2">
            <!-- FILTER BULAN & TAHUN -->
            <form method="get" class="d-flex gap-2">
                <select name="bulan" class="form-select" onchange="this.form.submit()">
                    <?php for($i=1; $i<=12; $i++): ?>
                        <option value="<?= sprintf('%02d', $i) ?>" <?= ($bulan == $i) ? 'selected' : '' ?>>
                            <?= date('F', mktime(0,0,0,$i,1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <input type="number" name="tahun" class="form-control" value="<?= $tahun ?>" onchange="this.form.submit()" style="width: 100px;">
            </form>

            <!-- TOMBOL TERAPKAN FORMASI -->
            <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#modalFormasi">
                <i class="bi bi-diagram-3 me-1"></i> Terapkan Formasi
            </button>

            <!-- TOMBOL SALIN JADWAL -->
            <button type="button" class="btn" style="background-color: #FF7A00; color: white;" data-bs-toggle="modal" data-bs-target="#modalClone">
                <i class="bi bi-files me-1"></i> Salin Jadwal
            </button>
        </div>
    </div>

    <!-- NAVIGASI MINGGU -->
    <div class="d-flex justify-content-center mb-4">
        <div class="btn-group shadow-sm">
            <?php for($m=1; $m<=5; $m++): ?>
                <a href="<?= site_url('dolphin/jadwal?bulan='.$bulan.'&tahun='.$tahun.'&minggu='.$m) ?>" 
                   class="btn <?= ($minggu_ke == $m) ? 'text-white' : 'btn-light' ?>"
                   style="<?= ($minggu_ke == $m) ? 'background-color: #FF7A00; border-color: #FF7A00;' : 'color: #FF7A00; border-color: #FF7A00;' ?>">
                    Minggu <?= $m ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Tabs Yayasan vs Dolphin -->
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="yayasan-tab" data-bs-toggle="tab" data-bs-target="#yayasan" type="button">
                <i class="bi bi-people-fill me-1"></i> Karyawan Yayasan
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="dolphin-tab" data-bs-toggle="tab" data-bs-target="#dolphin" type="button">
                <i class="bi bi-person-badge-fill me-1"></i> Karyawan PT Dolphin
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="yayasan" role="tabpanel">
            <?php _render_accordion_jadwal($jadwal_yayasan, $shift, 'yayasan', $bulan, $tahun, $minggu_ke); ?>
        </div>
        <div class="tab-pane fade" id="dolphin" role="tabpanel">
            <?php _render_accordion_jadwal($jadwal_dolphin, $shift, 'dolphin', $bulan, $tahun, $minggu_ke); ?>
        </div>
    </div>
</div>

<!-- MODAL SALIN JADWAL -->
<div class="modal fade" id="modalClone" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #FF7A00;">
                <h5 class="modal-title">Salin Jadwal Shift</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= site_url('dolphin/jadwal/clone_jadwal') ?>">
                <div class="modal-body">
                    <p>Fitur ini akan menyalin jadwal dari **bulan sebelumnya** ke bulan yang kamu pilih.</p>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Bulan Tujuan</label>
                        <select name="bulan_tujuan" class="form-select" required>
                            <?php for($i=1; $i<=12; $i++): ?>
                                <option value="<?= sprintf('%02d', $i) ?>" <?= ($bulan == $i) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0,0,0,$i,1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Tujuan</label>
                        <input type="number" name="tahun_tujuan" class="form-control" value="<?= $tahun ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #FF7A00; color: white;">Salin Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TERAPKAN FORMASI -->
<div class="modal fade" id="modalFormasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #FF7A00;">
                <h5 class="modal-title">Terapkan Formasi ke Jadwal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= site_url('dolphin/jadwal/terapkan_formasi') ?>"
                  onsubmit="return confirm('Terapkan formasi ke jadwal minggu ini? Shift jadwal yang sudah ada akan diperbarui mengikuti formasi.')">
                <div class="modal-body">
                    <input type="hidden" name="bulan" value="<?= html_escape($bulan) ?>">
                    <input type="hidden" name="tahun" value="<?= html_escape($tahun) ?>">
                    <input type="hidden" name="minggu" value="<?= html_escape($minggu_ke) ?>">

                    <div class="alert alert-info py-2 small mb-3">
                        Penerapan untuk <strong>Minggu <?= (int)$minggu_ke ?></strong>
                        <?php if (!empty($tanggal_minggu)): ?>
                            (<?= date('d M', strtotime($tanggal_minggu[0])) ?> &ndash; <?= date('d M Y', strtotime(end($tanggal_minggu))) ?>)
                        <?php endif; ?>
                        pada hari kerja Senin&ndash;Jumat.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Karyawan</label>
                        <select name="tipe" class="form-select" required>
                            <option value="yayasan">Karyawan Yayasan</option>
                            <option value="dolphin">Karyawan PT Dolphin</option>
                        </select>
                    </div>

                    <ul class="small text-muted mb-0 ps-3">
                        <li>Jadwal yang belum ada akan dibuat otomatis.</li>
                        <li>Jadwal yang sudah ada akan diperbarui mengikuti shift pada formasi.</li>
                        <li>Karyawan tanpa formasi akan dilewati.</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #FF7A00; color: white;">Terapkan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH JADWAL -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color: #FF7A00;">
                <h5 class="modal-title">Tambah Jadwal Shift</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?= site_url('dolphin/jadwal/tambah') ?>">
                <div class="modal-body">
                    <div class="alert alert-info py-2 small" id="infoTanggalTambah"></div>
                    
                    <input type="hidden" name="tanggal" id="tgl_tambah">
                    <input type="hidden" name="tipe_karyawan" id="tipe_tambah">
                    <input type="hidden" name="bulan" value="<?= $bulan ?>">
                    <input type="hidden" name="tahun" value="<?= $tahun ?>">
                    <input type="hidden" name="minggu" value="<?= $minggu_ke ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Karyawan</label>
                        <select name="karyawan_id" id="select_karyawan" class="form-select" required>
                            <option value="">-- Pilih Karyawan --</option>
                        </select>
                        <small class="text-muted">Hanya menampilkan karyawan yang belum memiliki jadwal di tanggal ini.</small>
                        <div id="infoFormasi" class="alert alert-light border py-2 px-3 small mt-2 mb-0 d-none"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Shift</label>
                        <select name="shift_id" id="select_shift" class="form-select" required>
                            <option value="">-- Pilih Shift --</option>
                            <?php foreach($shift as $s): ?>
                                <option value="<?= $s->id ?>"><?= $s->nama ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_repeat" value="1" id="checkRepeat" checked>
                        <label class="form-check-label" for="checkRepeat">
                            <strong>Daftarkan sampai akhir bulan</strong> <br>
                            <small class="text-muted">Sistem akan otomatis memasukkan karyawan ini ke hari kerja (Senin-Jumat) berikutnya di bulan ini.</small>
                        </label>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn" style="background-color: #FF7A00; color: white;">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var formasiMap = {};

document.getElementById('select_karyawan').addEventListener('change', function () {
    var f = formasiMap[this.value];
    var info = document.getElementById('infoFormasi');
    var shiftSel = document.getElementById('select_shift');

    if (!f) { info.classList.add('d-none'); return; }

    var parts = [];
    if (f.grup) { parts.push('Grup ' + f.grup); }
    if (f.area) { parts.push('Area ' + f.area); }
    if (f.formasi_shift_id) {
        shiftSel.value = String(f.formasi_shift_id);
        var opt = shiftSel.options[shiftSel.selectedIndex];
        if (opt) { parts.push('Shift: ' + opt.text); }
    }

    info.innerHTML = '<i class="bi bi-diagram-3 me-1" style="color:#FF7A00"></i>' +
        (parts.length ? parts.join(' &bull; ') : 'Karyawan ini belum memiliki formasi. Pilih shift manual.');
    info.classList.remove('d-none');
});

function openTambahJadwal(tanggal, tipe, bulan, tahun, minggu) {
    // Set nilai ke dalam form modal
    document.getElementById('tgl_tambah').value = tanggal;
    document.getElementById('tipe_tambah').value = tipe;
    document.getElementById('infoFormasi').classList.add('d-none');
    
    // Format tanggal ke Bahasa Indonesia
    var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    var dateObj = new Date(tanggal);
    var formattedDate = dateObj.toLocaleDateString('id-ID', options);
    
    document.getElementById('infoTanggalTambah').innerHTML = 'Menambahkan jadwal untuk tanggal: <strong>' + formattedDate + '</strong>';
    
    // Kosongkan dropdown dulu
    var selectKaryawan = document.getElementById('select_karyawan');
    formasiMap = {};
    selectKaryawan.innerHTML = '<option value="">Memuat data...</option>';
    
    // Ambil data karyawan via AJAX
    fetch('<?= site_url("dolphin/jadwal/get_available_karyawan") ?>?tanggal=' + tanggal + '&tipe=' + tipe)
        .then(response => response.json())
        .then(data => {
            selectKaryawan.innerHTML = '<option value="">-- Pilih Karyawan --</option>';
            if(data.length === 0) {
                selectKaryawan.innerHTML = '<option value="">Semua karyawan sudah dijadwalkan di hari ini.</option>';
            } else {
                data.forEach(k => {
                    var opt = document.createElement('option');
                    opt.value = k.id;
                    opt.innerHTML = k.nama + ' (' + k.nik_internal + ')';
                    selectKaryawan.appendChild(opt);
                    formasiMap[k.id] = k;
                });
            }
        });
    
    // Tampilkan Modal
    var myModal = new bootstrap.Modal(document.getElementById('modalTambah'));
    myModal.show();
}
</script>