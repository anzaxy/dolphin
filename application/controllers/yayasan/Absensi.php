<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Absensi untuk Yayasan: hanya karyawan Yayasan, hanya lihat (pemrosesan dilakukan PT Dolphin). */
class Absensi extends Yayasan_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_absensi');
    }

    public function index() { redirect('yayasan/absensi/karyawan'); }

    public function karyawan() {
        $tanggal = $this->tanggal_valid($this->input->get('tanggal'));
        $q = trim((string)$this->input->get('q'));
        $rows = $this->M_absensi->harian('yayasan', $tanggal, $q);
        $shifts = array();
        foreach ($this->M_absensi->shifts() as $s) { $shifts[$s->id] = $s; }
        $this->render('shared/absensi', array(
            'title' => 'Absensi Karyawan Yayasan', 'title_tabel' => 'Absensi Karyawan Yayasan',
            'tipe' => 'yayasan', 'base_url' => 'yayasan/absensi/karyawan', 'tanggal' => $tanggal, 'q' => $q,
            'absensi' => $this->M_absensi->per_shift($rows), 'ringkasan' => $this->M_absensi->ringkasan($rows),
            'shifts' => $shifts, 'can_proses' => FALSE, 'tabs' => FALSE,
        ));
    }

    public function mesin() {
        $contoh = $this->db->select('k.nama, b.nama AS bagian, k.id_fingerprint')
            ->from('karyawan k')
            ->join('bagian b', 'b.id = k.bagian_id', 'left')
            ->where('k.aktif', 1)
            ->where('k.id_fingerprint IS NOT NULL', NULL, FALSE)
            ->where('k.id_fingerprint !=', '')
            ->order_by('k.id')->limit(5)
            ->get()->result();
        $this->render('yayasan/absensi/mesin', array('title' => 'Simulasi Mesin Fingerprint', 'contoh' => $contoh));
    }

    public function proses_scan() {
        if ($this->input->method() !== 'post') { redirect('yayasan/absensi/mesin'); }
        $fp = trim((string)$this->input->post('id_fingerprint'));
        $orang = $fp !== '' ? $this->db->get_where('karyawan', array('id_fingerprint' => $fp, 'aktif' => 1))->row() : NULL;
        if (!$orang) {
            $lain = $fp !== '' ? $this->db->get_where('karyawan_dolphin', array('id_fingerprint' => $fp, 'aktif' => 1))->row() : NULL;
            $pesan = $lain
                ? 'ID fingerprint "'.$fp.'" milik karyawan PT Dolphin. Mesin Yayasan hanya menerima karyawan Yayasan.'
                : 'ID fingerprint "'.$fp.'" tidak dikenali atau karyawan tidak aktif.';
            $this->session->set_flashdata('error', $pesan);
            redirect('yayasan/absensi/mesin');
        }
        $mesin = $this->db->where('aktif', 1)->order_by('id')->get('mesin_fingerprint', 1)->row();
        $waktu = date('Y-m-d H:i:s');
        $this->db->query('INSERT IGNORE INTO log_fingerprint (mesin_id, id_fingerprint, waktu_scan, sumber) VALUES (?,?,?,?)',
            array($mesin ? $mesin->id : NULL, $fp, $waktu, 'otomatis'));
        $this->M_absensi->proses(date('Y-m-d', strtotime('-1 day')), 'yayasan');
        $this->M_absensi->proses(date('Y-m-d'), 'yayasan');
        $this->session->set_flashdata('sukses', 'Scan tercatat: '.$orang->nama.' (Yayasan) pukul '.date('H:i:s', strtotime($waktu)).'.');
        redirect('yayasan/absensi/mesin');
    }

    public function export() {
        $tanggal = $this->tanggal_valid($this->input->get('tanggal'));
        $baris = array();
        foreach ($this->M_absensi->harian('yayasan', $tanggal) as $r) {
            $baris[] = array($r->tanggal, $r->nik_internal, $r->nama_karyawan, $r->bagian, $r->shift, $r->jam_masuk, $r->jam_pulang, $r->status, $r->menit_terlambat);
        }
        $this->kirim_csv('absensi_yayasan_'.$tanggal.'.csv', array('Tanggal','NIK','Nama','Bagian','Shift','Masuk','Pulang','Status','Terlambat (menit)'), $baris);
    }
}
