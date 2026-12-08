<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_izin extends CI_Model {

    public function getAll($status = NULL, $tipe = NULL) {
        $this->db->select("ki.*, COALESCE(k.nama, d.nama) AS nama, COALESCE(k.nik_internal, d.nik_internal) AS nik_internal, u1.nama_lengkap AS pencatat, u2.nama_lengkap AS verifikator", FALSE);
        $this->db->from('keterangan_absensi ki');
        $this->db->join('karyawan k', "ki.tipe_karyawan = 'yayasan' AND k.id = ki.karyawan_id", 'left');
        $this->db->join('karyawan_dolphin d', "ki.tipe_karyawan = 'dolphin' AND d.id = ki.karyawan_id", 'left');
        $this->db->join('users u1', 'u1.id = ki.dicatat_oleh', 'left');
        $this->db->join('users u2', 'u2.id = ki.diverifikasi_oleh', 'left');
        if ($status) { $this->db->where('ki.status_verifikasi', $status); }
        if ($tipe) { $this->db->where('ki.tipe_karyawan', $tipe); }
        $this->db->order_by('ki.created_at', 'DESC')->order_by('ki.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getById($id) { return $this->db->get_where('keterangan_absensi', array('id' => $id))->row(); }
    public function insert($data) { $this->db->insert('keterangan_absensi', $data); return $this->db->insert_id(); }
    public function update($id, $data) { return $this->db->where('id', $id)->update('keterangan_absensi', $data); }
    public function delete($id) { return $this->db->where('id', $id)->delete('keterangan_absensi'); }
}
