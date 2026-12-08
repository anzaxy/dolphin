<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Formasi shift karyawan: area kerja, group (A/B/C/D), dan shift utama (1/2/3).
 * Satu baris per karyawan (dibedakan tipe_karyawan), dikelola Admin PT Dolphin.
 */
class M_formasi extends CI_Model {

    private $tabel = array('yayasan' => 'karyawan', 'dolphin' => 'karyawan_dolphin');

    public function tipe_valid($tipe) { return isset($this->tabel[$tipe]); }

    public function shifts() { return $this->db->order_by('id')->get('shift')->result(); }

    /** Semua karyawan aktif beserta formasinya, diurutkan per bagian lalu nama. */
    public function semua($tipe, $q = '') {
        $this->_query($tipe, $q);
        return $this->db->order_by('b.nama', 'ASC')->order_by('k.nama', 'ASC')->get()->result();
    }

    private function _query($tipe, $q) {
        $tabel = $this->tabel[$tipe];
        $this->db->select('k.id, k.nik_internal, k.nama, b.nama AS bagian_nama, f.area, f.grup, f.shift_id')
            ->from($tabel.' k')
            ->join('bagian b', 'b.id = k.bagian_id', 'left')
            ->join('formasi_karyawan f', "f.karyawan_id = k.id AND f.tipe_karyawan = '".$tipe."'", 'left');
        $this->db->where('k.aktif', 1);
        if ($q !== '') {
            $this->db->group_start()->like('k.nama', $q)->or_like('k.nik_internal', $q)->group_end();
        }
    }

    public function getFor($tipe, $karyawan_id) {
        return $this->db->get_where('formasi_karyawan', array('tipe_karyawan' => $tipe, 'karyawan_id' => $karyawan_id))->row();
    }

    public function simpan($tipe, $karyawan_id, $data) {
        $ada = $this->getFor($tipe, $karyawan_id);
        $data['karyawan_id'] = $karyawan_id;
        $data['tipe_karyawan'] = $tipe;
        if ($ada) {
            return $this->db->where('id', $ada->id)->update('formasi_karyawan', $data);
        }
        return $this->db->insert('formasi_karyawan', $data);
    }

    /** Daftar karyawan aktif yang sudah punya formasi shift (untuk penerapan jadwal). */
    public function berformasi($tipe) {
        $tabel = $this->tabel[$tipe];
        $this->db->select('k.id, k.nama, f.area, f.grup, f.shift_id')
            ->from('formasi_karyawan f')
            ->join($tabel.' k', 'k.id = f.karyawan_id')
            ->where('f.tipe_karyawan', $tipe)->where('k.aktif', 1)
            ->group_start()->where('f.shift_id IS NOT NULL', NULL, FALSE)->group_end();
        return $this->db->order_by('k.nama')->get()->result();
    }

    /** Saran area: gabungan area formasi yang sudah dipakai + nama bagian. */
    public function saran_area() {
        $hasil = array();
        foreach ($this->db->select('area')->where('area IS NOT NULL', NULL, FALSE)->group_by('area')->get('formasi_karyawan')->result() as $r) {
            $hasil[$r->area] = $r->area;
        }
        foreach ($this->db->select('nama')->get('bagian')->result() as $b) { $hasil[$b->nama] = $b->nama; }
        ksort($hasil);
        return array_values($hasil);
    }
}
