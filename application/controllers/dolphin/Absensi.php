<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Absensi (area PT Dolphin).
 * Admin Dolphin dapat melihat absensi karyawan Yayasan DAN karyawan Dolphin sendiri,
 * menjalankan mesin fingerprint (simulasi), impor CSV, dan memproses absensi.
 */
class Absensi extends Dolphin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_absensi');
    }

    public function index()   { redirect('dolphin/absensi/yayasan'); }
    public function yayasan() { $this->_tampil('yayasan'); }
    public function dolphin() { $this->_tampil('dolphin'); }

    private function _tampil($tipe) {
        $tanggal = $this->tanggal_valid($this->input->get('tanggal'));
        $q = trim((string)$this->input->get('q'));
        $rows = $this->M_absensi->harian($tipe, $tanggal, $q);
        $shifts = array();
        foreach ($this->M_absensi->shifts() as $s) { $shifts[$s->id] = $s; }
        $this->render('shared/absensi', array(
            'title'       => $tipe === 'yayasan' ? 'Absensi Karyawan Yayasan' : 'Absensi Karyawan PT Dolphin',
            'title_tabel' => $tipe === 'yayasan' ? 'Absensi Karyawan Yayasan' : 'Absensi Karyawan PT Dolphin',
            'tipe' => $tipe, 'base_url' => 'dolphin/absensi/'.$tipe, 'tanggal' => $tanggal, 'q' => $q,
            'absensi' => $this->M_absensi->per_shift($rows), 'ringkasan' => $this->M_absensi->ringkasan($rows),
            'shifts' => $shifts, 'can_proses' => TRUE, 'tabs' => TRUE,
        ));
    }

    /** Unduh absensi satu hari (CSV). */
    public function export($tipe = 'yayasan') {
        if (!$this->M_absensi->tipe_valid($tipe)) { show_404(); }
        $tanggal = $this->tanggal_valid($this->input->get('tanggal'));
        $baris = array();
        foreach ($this->M_absensi->harian($tipe, $tanggal) as $r) {
            $baris[] = array($r->tanggal, $r->nik_internal, $r->nama_karyawan, $r->bagian, $r->shift, $r->jam_masuk, $r->jam_pulang, $r->status, $r->menit_terlambat);
        }
        $this->kirim_csv('absensi_'.$tipe.'_'.$tanggal.'.csv', array('Tanggal','NIK','Nama','Bagian','Shift','Masuk','Pulang','Status','Terlambat (menit)'), $baris);
    }

    /** Olah absensi satu tanggal dari log fingerprint (POST). */
    public function proses_absen() {
        if ($this->input->method() !== 'post') { redirect('dolphin/absensi'); }
        $tanggal = $this->tanggal_valid($this->input->post('tanggal'));
        $tipe = $this->input->post('tipe');
        if (!$this->M_absensi->tipe_valid($tipe)) { $tipe = 'yayasan'; }
        if ($tanggal > date('Y-m-d')) {
            $this->session->set_flashdata('error', 'Tanggal yang belum terjadi tidak dapat diproses.');
        } else {
            // juga olah hari sebelumnya agar shift malam yang berakhir hari ini ikut terhitung
            $this->M_absensi->proses(date('Y-m-d', strtotime($tanggal.' -1 day')), $tipe);
            $this->M_absensi->proses($tanggal, $tipe);
            $this->catat_log('Proses absensi', $tipe.' '.$tanggal);
            $this->session->set_flashdata('sukses', 'Absensi '.($tipe === 'yayasan' ? 'karyawan Yayasan' : 'karyawan PT Dolphin').' tanggal '.date('d-m-Y', strtotime($tanggal)).' berhasil diproses.');
        }
        redirect('dolphin/absensi/'.$tipe.'?tanggal='.$tanggal);
    }

    // ---------------- Simulasi mesin fingerprint ----------------
    public function mesin() {
        $this->render('dolphin/absensi/mesin', array('title' => 'Simulasi Mesin Fingerprint'));
    }

    public function proses_scan() {
        if ($this->input->method() !== 'post') { redirect('dolphin/absensi/mesin'); }
        $fp = trim((string)$this->input->post('id_fingerprint'));
        $tipe = NULL; $orang = NULL;
        if ($fp !== '') {
            $orang = $this->db->get_where('karyawan', array('id_fingerprint' => $fp, 'aktif' => 1))->row();
            if ($orang) { $tipe = 'yayasan'; }
            else {
                $orang = $this->db->get_where('karyawan_dolphin', array('id_fingerprint' => $fp, 'aktif' => 1))->row();
                if ($orang) { $tipe = 'dolphin'; }
            }
        }
        if (!$orang) {
            $this->session->set_flashdata('error', 'ID fingerprint "'.$fp.'" tidak dikenali atau karyawan tidak aktif.');
            redirect('dolphin/absensi/mesin');
        }
        $mesin = $this->db->where('aktif', 1)->order_by('id')->get('mesin_fingerprint', 1)->row();
        $waktu = date('Y-m-d H:i:s');
        $this->db->query('INSERT IGNORE INTO log_fingerprint (mesin_id, id_fingerprint, waktu_scan, sumber) VALUES (?,?,?,?)',
            array($mesin ? $mesin->id : NULL, $fp, $waktu, 'otomatis'));
        // perbarui rekap hari ini dan kemarin (shift malam melewati tengah malam)
        $this->M_absensi->proses(date('Y-m-d', strtotime('-1 day')), $tipe);
        $this->M_absensi->proses(date('Y-m-d'), $tipe);
        $this->session->set_flashdata('sukses', 'Scan tercatat: '.$orang->nama.' ('.($tipe === 'yayasan' ? 'Yayasan' : 'Dolphin').') pukul '.date('H:i:s', strtotime($waktu)).'.');
        redirect('dolphin/absensi/mesin');
    }

    // ---------------- Impor CSV ----------------
    public function import() {
        $this->render('dolphin/absensi/import', array('title' => 'Import Absensi dari CSV'));
    }

    /**
     * Format: kolom 1 = ID fingerprint, kolom 2 = waktu scan
     * (2026-12-01 07:00:00 / 01/12/2026 07:00). Baris header, data ganda,
     * dan ID yang tidak dikenal dilewati. Absensi langsung diolah ulang.
     */
    public function proses_import() {
        if (empty($_FILES['file_csv']['tmp_name']) || (int)$_FILES['file_csv']['size'] <= 0) {
            $this->session->set_flashdata('error', 'File CSV tidak ditemukan atau kosong.');
            redirect('dolphin/absensi/import');
        }
        $dikenal = array();
        foreach (array('karyawan', 'karyawan_dolphin') as $t) {
            foreach ($this->db->select('id_fingerprint')->get($t)->result() as $r) { $dikenal[$r->id_fingerprint] = TRUE; }
        }
        $mesin = $this->db->where('aktif', 1)->order_by('id')->get('mesin_fingerprint', 1)->row();
        $this->db->insert('import_excel', array('nama_file' => substr($_FILES['file_csv']['name'], 0, 255),
            'diunggah_oleh' => $this->session->userdata('user_id'), 'status' => 'berhasil'));
        $import_id = $this->db->insert_id();

        $h = fopen($_FILES['file_csv']['tmp_name'], 'r');
        $baris1 = fgets($h); rewind($h);
        $delim = (substr_count((string)$baris1, ';') > substr_count((string)$baris1, ',')) ? ';' : ',';
        $baru = 0; $ganda = 0; $asing = 0; $gagal = 0; $min = NULL; $max = NULL; $n = 0;
        while (($row = fgetcsv($h, 0, $delim)) !== FALSE) {
            if (count($row) < 2) { continue; }
            $n++;
            $fp = trim(preg_replace('/^\xEF\xBB\xBF/', '', $row[0]));
            $w = $this->_waktu(trim($row[1]));
            if ($fp === '') { continue; }
            if ($w === FALSE) { if ($n > 1) { $gagal++; } continue; }   // baris pertama yang tak terbaca dianggap header
            if (!isset($dikenal[$fp])) { $asing++; continue; }
            $this->db->query('INSERT IGNORE INTO log_fingerprint (mesin_id, id_fingerprint, waktu_scan, sumber, import_id) VALUES (?,?,?,?,?)',
                array($mesin ? $mesin->id : NULL, $fp, $w, 'import_excel', $import_id));
            if ($this->db->affected_rows() > 0) { $baru++; } else { $ganda++; }
            $d = substr($w, 0, 10);
            if ($min === NULL || $d < $min) { $min = $d; }
            if ($max === NULL || $d > $max) { $max = $d; }
        }
        fclose($h);
        $this->db->where('id', $import_id)->update('import_excel', array('jumlah_baris' => $baru, 'periode_mulai' => $min, 'periode_selesai' => $max,
            'status' => ($gagal || $asing) ? ($baru ? 'sebagian' : 'gagal') : 'berhasil'));

        $pesan = "Import selesai: $baru data baru, $ganda sudah ada, $asing ID tidak dikenal, $gagal baris tidak terbaca.";
        if ($min) {
            $this->M_absensi->proses_rentang(date('Y-m-d', strtotime($min.' -1 day')), $max);
            $pesan .= ' Absensi tanggal '.$min.' s/d '.$max.' sudah diperbarui.';
        }
        $this->catat_log('Import fingerprint', $_FILES['file_csv']['name'].": $baru baru");
        $this->session->set_flashdata($baru ? 'sukses' : 'error', $pesan);
        redirect('dolphin/absensi/import');
    }

    private function _waktu($s) {
        foreach (array('Y-m-d H:i:s', 'Y-m-d H:i', 'd/m/Y H:i:s', 'd/m/Y H:i', 'd-m-Y H:i:s', 'd-m-Y H:i') as $fmt) {
            $d = DateTime::createFromFormat($fmt, $s);
            if ($d && $d->format($fmt) === $s) { return $d->format('Y-m-d H:i:s'); }
        }
        return FALSE;
    }
}
