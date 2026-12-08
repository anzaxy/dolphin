<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data karyawan PT Dolphin sendiri. Hanya admin PT Dolphin yang dapat mengakses
 * (Admin Yayasan ditolak oleh Dolphin_Controller). Admin Dolphin mengelola penuh
 * (tambah, ubah, aktif/nonaktif) dan hanya MELIHAT karyawan Yayasan (dolphin/karyawan).
 */
class Karyawan_dolphin extends Dolphin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('M_karyawan_dolphin', 'M_karyawan'));
    }

    public function index() {
        $filter = array('q' => $this->input->get('q'), 'status' => $this->input->get('status'));
        $this->render('dolphin/karyawan_dolphin/index', array(
            'title' => 'Data Karyawan PT Dolphin', 'karyawan' => $this->M_karyawan_dolphin->getAll($filter),
            'filter' => $filter, 'can_edit' => TRUE, 'base' => 'dolphin/karyawan_dolphin',
        ));
    }

    public function tambah()    { $this->_form(NULL); }
    public function edit($id)   { $this->_form($this->_ambil($id)); }
    public function simpan()    { $this->_simpan(NULL); }
    public function update($id) { $this->_simpan($this->_ambil($id)); }

    public function toggle($id) {
        if ($this->input->method() !== 'post') { redirect('dolphin/karyawan_dolphin'); }
        $k = $this->_ambil($id);
        $baru = $k->aktif ? 0 : 1;
        $this->M_karyawan_dolphin->setAktif($k->id, $baru);
        $this->catat_log($baru ? 'Aktifkan karyawan Dolphin' : 'Nonaktifkan karyawan Dolphin', $k->nik_internal.' - '.$k->nama);
        $this->session->set_flashdata('sukses', $k->nama.($baru ? ' diaktifkan.' : ' dinonaktifkan.'));
        redirect('dolphin/karyawan_dolphin');
    }

    private function _ambil($id) {
        $k = $this->M_karyawan_dolphin->getById((int)$id);
        if (!$k) { show_404(); }
        return $k;
    }

    private function _form($k) {
        $this->render('dolphin/karyawan_dolphin/form', array(
            'title' => $k ? 'Edit Karyawan Dolphin' : 'Tambah Karyawan Dolphin', 'karyawan' => $k, 'bagian' => $this->M_karyawan->bagian(),
        ));
    }

    private function _simpan($k) {
        $id = $k ? $k->id : NULL;
        $this->form_validation->set_rules('nik_internal', 'NIK', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('id_fingerprint', 'ID Fingerprint', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis kelamin', 'required|in_list[L,P]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[500]');
        $this->form_validation->set_rules('tanggal_masuk', 'Tanggal masuk', 'trim|regex_match[/^\d{4}-\d{2}-\d{2}$/]');

        $nik = trim($this->input->post('nik_internal')); $fp = trim($this->input->post('id_fingerprint'));
        $ok = $this->form_validation->run();
        if ($ok && $this->M_karyawan_dolphin->nik_ada($nik, $id)) { $this->session->set_flashdata('error', 'NIK sudah dipakai karyawan Dolphin lain.'); $ok = FALSE; }
        elseif ($ok && $this->M_karyawan->fp_dipakai($fp, 'karyawan_dolphin', $id)) { $this->session->set_flashdata('error', 'ID fingerprint sudah dipakai karyawan lain.'); $ok = FALSE; }
        if (!$ok) { $this->session->keep_flashdata('error'); return $this->_form($k); }

        $data = array(
            'nik_internal' => $nik, 'nama' => trim($this->input->post('nama')), 'id_fingerprint' => $fp,
            'jenis_kelamin' => $this->input->post('jenis_kelamin'), 'alamat' => trim($this->input->post('alamat')) ?: NULL,
            'bagian_id' => $this->input->post('bagian_id') ?: NULL, 'tanggal_masuk' => $this->input->post('tanggal_masuk') ?: NULL,
        );
        if ($k) {
            $this->M_karyawan_dolphin->update($k->id, $data);
            $this->catat_log('Ubah karyawan Dolphin', $nik.' - '.$data['nama']);
            $this->session->set_flashdata('sukses', 'Data karyawan diperbarui.');
        } else {
            $data['aktif'] = 1;
            $this->M_karyawan_dolphin->insert($data);
            $this->catat_log('Tambah karyawan Dolphin', $nik.' - '.$data['nama']);
            $this->session->set_flashdata('sukses', 'Karyawan Dolphin berhasil ditambahkan.');
        }
        redirect('dolphin/karyawan_dolphin');
    }
}
