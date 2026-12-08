<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data karyawan: HANYA Yayasan yang boleh menambah, mengubah, dan
 * menentukan karyawan aktif / nonaktif.
 */
class Karyawan extends Yayasan_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_karyawan');
    }

    public function index() {
        $filter = array('q' => $this->input->get('q'), 'status' => $this->input->get('status'));
        $this->render('shared/karyawan', array(
            'title'    => 'Data Karyawan Yayasan',
            'karyawan' => $this->M_karyawan->getAll($filter),
            'filter'   => $filter,
            'can_edit' => TRUE,
            'base'     => 'yayasan/karyawan',
        ));
    }

    public function tambah()   { $this->_form(NULL); }
    public function edit($id)  { $this->_form($this->_milik($id)); }

    public function simpan()   { $this->_simpan(NULL); }
    public function update($id){ $this->_simpan($this->_milik($id)); }

    /** Aktifkan / nonaktifkan karyawan (keputusan Yayasan). */
    public function toggle($id) {
        if ($this->input->method() !== 'post') { redirect('yayasan/karyawan'); }
        $k = $this->_milik($id);
        $baru = $k->aktif ? 0 : 1;
        $this->M_karyawan->setAktif($k->id, $baru);
        $this->catat_log($baru ? 'Aktifkan karyawan' : 'Nonaktifkan karyawan', $k->nik_internal.' - '.$k->nama);
        $this->session->set_flashdata('sukses', $k->nama.($baru ? ' diaktifkan.' : ' dinonaktifkan.'));
        redirect('yayasan/karyawan');
    }

    // ---------- private ----------
    private function _milik($id) {
        $k = $this->M_karyawan->getById((int)$id);
        if (!$k || (int)$k->instansi_id !== (int)$this->session->userdata('instansi_id')) {
            show_404();
        }
        return $k;
    }

    private function _form($k) {
        $this->render('yayasan/karyawan/form', array(
            'title'    => $k ? 'Edit Karyawan' : 'Tambah Karyawan',
            'karyawan' => $k,
            'bagian'   => $this->M_karyawan->bagian(),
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

        $nik = trim($this->input->post('nik_internal'));
        $fp  = trim($this->input->post('id_fingerprint'));
        $ok  = $this->form_validation->run();
        if ($ok && $this->M_karyawan->nik_ada($nik, $id)) {
            $this->session->set_flashdata('error', 'NIK sudah dipakai karyawan lain.'); $ok = FALSE;
        } elseif ($ok && $this->M_karyawan->fp_dipakai($fp, 'karyawan', $id)) {
            $this->session->set_flashdata('error', 'ID fingerprint sudah dipakai karyawan lain.'); $ok = FALSE;
        }
        if (!$ok) {
            $this->session->keep_flashdata('error');
            return $this->_form($k);
        }

        $data = array(
            'nik_internal'   => $nik,
            'nama'           => trim($this->input->post('nama')),
            'id_fingerprint' => $fp,
            'bagian_id'      => $this->input->post('bagian_id') ?: NULL,
            'jenis_kelamin'  => $this->input->post('jenis_kelamin'),
            'alamat'         => trim($this->input->post('alamat')) ?: NULL,
            'tanggal_masuk'  => $this->input->post('tanggal_masuk') ?: NULL,
        );
        if ($k) {
            $this->M_karyawan->update($k->id, $data);
            $this->catat_log('Ubah data karyawan', $nik.' - '.$data['nama']);
            $this->session->set_flashdata('sukses', 'Data karyawan diperbarui.');
        } else {
            $data['instansi_id'] = (int)$this->session->userdata('instansi_id');
            $data['aktif'] = 1;
            $this->M_karyawan->insert($data);
            $this->catat_log('Tambah karyawan', $nik.' - '.$data['nama']);
            $this->session->set_flashdata('sukses', 'Karyawan berhasil ditambahkan.');
        }
        redirect('yayasan/karyawan');
    }
}
