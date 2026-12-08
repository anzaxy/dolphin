<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Karyawan PT Dolphin sendiri. Hanya admin PT Dolphin yang boleh mengakses model ini. */
class M_karyawan_dolphin extends CI_Model {

    public function getAll($filter = array()) {
        $this->db->select('karyawan_dolphin.*, bagian.nama AS bagian_nama');
        $this->db->from('karyawan_dolphin');
        $this->db->join('bagian', 'bagian.id = karyawan_dolphin.bagian_id', 'left');
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('karyawan_dolphin.nama', $filter['q']);
            $this->db->or_like('karyawan_dolphin.nik_internal', $filter['q']);
            $this->db->or_like('karyawan_dolphin.id_fingerprint', $filter['q']);
            $this->db->group_end();
        }
        if (!empty($filter['status'])) {
            $this->db->where('karyawan_dolphin.aktif', ($filter['status'] === 'aktif') ? 1 : 0);
        }
        $this->db->order_by('karyawan_dolphin.aktif', 'DESC')->order_by('karyawan_dolphin.nama', 'ASC');
        return $this->db->get()->result();
    }

    public function getById($id) { return $this->db->get_where('karyawan_dolphin', array('id' => $id))->row(); }
    public function getAktif()   { return $this->db->where('aktif', 1)->order_by('nama')->get('karyawan_dolphin')->result(); }
    public function insert($d)   { $this->db->insert('karyawan_dolphin', $d); return $this->db->insert_id(); }
    public function update($id, $d) { return $this->db->where('id', $id)->update('karyawan_dolphin', $d); }
    public function setAktif($id, $aktif) { return $this->db->where('id', $id)->update('karyawan_dolphin', array('aktif' => $aktif ? 1 : 0)); }

    public function nik_ada($nik, $exceptId = NULL) {
        $this->db->where('nik_internal', $nik);
        if ($exceptId) { $this->db->where('id !=', $exceptId); }
        return $this->db->count_all_results('karyawan_dolphin') > 0;
    }
}
