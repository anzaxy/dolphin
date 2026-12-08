<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_karyawan extends CI_Model {

    public function getAll($filter = array()) {
        // Menghapus join ke tabel shift & kolom shift_id
        $this->db->select('k.*, b.nama AS bagian');
        $this->db->from('karyawan k');
        $this->db->join('bagian b', 'b.id = k.bagian_id', 'left');
        
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('k.nama', $filter['q']);
            $this->db->or_like('k.nik_internal', $filter['q']);
            $this->db->or_like('k.id_fingerprint', $filter['q']);
            $this->db->group_end();
        }
        if (isset($filter['status']) && $filter['status'] === 'aktif') {
            $this->db->where('k.aktif', 1);
        } elseif (isset($filter['status']) && $filter['status'] === 'nonaktif') {
            $this->db->where('k.aktif', 0);
        }
        $this->db->order_by('k.aktif', 'DESC')->order_by('k.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function getById($id) {
        return $this->db->get_where('karyawan', array('id' => $id))->row();
    }

    public function getAktif() {
        return $this->db->where('aktif', 1)->order_by('nama')->get('karyawan')->result();
    }

    public function insert($data) {
        $this->db->insert('karyawan', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('karyawan', $data);
    }

    public function setAktif($id, $aktif) {
        return $this->db->where('id', $id)->update('karyawan', array('aktif' => $aktif ? 1 : 0));
    }

    public function bagian() { 
        return $this->db->order_by('nama')->get('bagian')->result(); 
    }

    /** 
     * Fungsi shifts() sudah tidak dipakai lagi di sini
     * karena pembagian shift menjadi hak preogratif PT Dolphin
     */

    /** True jika NIK / ID fingerprint sudah dipakai karyawan lain. */
    public function nik_ada($nik, $exceptId = NULL) {
        $this->db->where('nik_internal', $nik);
        if ($exceptId) { $this->db->where('id !=', $exceptId); }
        return $this->db->count_all_results('karyawan') > 0;
    }
    
    public function fp_ada($fp, $exceptId = NULL) {
        $this->db->where('id_fingerprint', $fp);
        if ($exceptId) { $this->db->where('id !=', $exceptId); }
        return $this->db->count_all_results('karyawan') > 0;
    }

    /**
     * True jika ID fingerprint sudah dipakai di tabel karyawan (Yayasan) atau karyawan_dolphin.
     * $tabel + $exceptId = baris yang sedang diedit (dikecualikan).
     */
    public function fp_dipakai($fp, $tabel = NULL, $exceptId = NULL) {
        foreach (array('karyawan', 'karyawan_dolphin') as $t) {
            $this->db->where('id_fingerprint', $fp);
            if ($tabel === $t && $exceptId) { $this->db->where('id !=', $exceptId); }
            if ($this->db->count_all_results($t) > 0) { return TRUE; }
        }
        return FALSE;
    }
}
