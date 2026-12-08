<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Izin / sakit / cuti: pengajuan dicatat oleh PT Dolphin.
 * Status selalu "menunggu" dan diverifikasi oleh Admin Yayasan.
 */
class Izin extends Dolphin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('M_izin', 'M_karyawan', 'M_karyawan_dolphin', 'M_absensi'));
    }

    public function index() {
        $status = $this->input->get('status');
        if (!in_array($status, array('menunggu', 'terverifikasi', 'ditolak'), TRUE)) { $status = NULL; }
        $this->render('dolphin/izin/index', array(
            'title' => 'Kelola Izin, Sakit & Cuti', 'pengajuan' => $this->M_izin->getAll($status), 'status' => $status,
        ));
    }

    public function tambah()    { $this->_form(NULL); }
    public function edit($id)   { $this->_form($this->_bisa_diubah($id)); }
    public function simpan()    { $this->_simpan(NULL); }
    public function update($id) { $this->_simpan($this->_bisa_diubah($id)); }

    public function hapus($id) {
        if ($this->input->method() !== 'post') { redirect('dolphin/izin'); }
        $row = $this->_bisa_diubah($id);
        $this->M_izin->delete($row->id);
        $this->M_absensi->proses_rentang($row->tanggal_mulai, $row->tanggal_selesai, $row->tipe_karyawan);
        $this->catat_log('Hapus izin', '#'.$row->id);
        $this->session->set_flashdata('sukses', 'Data izin dihapus.');
        redirect('dolphin/izin');
    }

    // ---------- private ----------
    private function _ambil($id) {
        $row = $this->M_izin->getById((int)$id);
        if (!$row) { show_404(); }
        return $row;
    }

    /**
     * Karyawan Yayasan: hanya pengajuan "menunggu" yang boleh diubah (menunggu verifikasi).
     * Karyawan Dolphin: langsung tercatat, jadi selalu boleh diubah/dihapus.
     */
    private function _bisa_diubah($id) {
        $row = $this->_ambil($id);
        if ($row->tipe_karyawan === 'yayasan' && $row->status_verifikasi !== 'menunggu') {
            $this->session->set_flashdata('error', 'Pengajuan karyawan Yayasan yang sudah diverifikasi tidak dapat diubah. Hubungi Admin Yayasan.');
            redirect('dolphin/izin');
        }
        return $row;
    }

    private function _form($row) {
        $this->render('dolphin/izin/form', array(
            'title' => $row ? 'Edit Izin' : 'Catat Izin / Sakit / Cuti', 'izin' => $row,
            'karyawan_yayasan' => $this->M_karyawan->getAktif(),
            'karyawan_dolphin' => $this->M_karyawan_dolphin->getAktif(),
        ));
    }

    private function _simpan($row) {
        $this->form_validation->set_rules('karyawan', 'Karyawan', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required|in_list[izin,sakit,cuti]');
        $this->form_validation->set_rules('tanggal_mulai', 'Tanggal mulai', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $this->form_validation->set_rules('tanggal_selesai', 'Tanggal selesai', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $this->form_validation->set_rules('alasan', 'Alasan', 'trim|max_length[255]');

        $mulai = $this->input->post('tanggal_mulai'); $selesai = $this->input->post('tanggal_selesai');
        $tipe = NULL; $kid = 0;
        if (preg_match('/^(yayasan|dolphin):(\d+)$/', (string)$this->input->post('karyawan'), $m)) { $tipe = $m[1]; $kid = (int)$m[2]; }

        $ok = $this->form_validation->run();
        if ($ok && $selesai < $mulai) { $this->session->set_flashdata('error', 'Tanggal selesai tidak boleh sebelum tanggal mulai.'); $ok = FALSE; }
        if ($ok) {
            $ada = ($tipe === 'yayasan') ? $this->M_karyawan->getById($kid) : (($tipe === 'dolphin') ? $this->M_karyawan_dolphin->getById($kid) : NULL);
            if (!$ada) { $this->session->set_flashdata('error', 'Karyawan tidak ditemukan.'); $ok = FALSE; }
        }
        if (!$ok) { $this->session->keep_flashdata('error'); return $this->_form($row); }

        // Karyawan Dolphin tidak perlu verifikasi Yayasan: langsung terverifikasi.
        $otomatis = ($tipe === 'dolphin');
        $data = array(
            'tipe_karyawan' => $tipe, 'karyawan_id' => $kid, 'jenis' => $this->input->post('jenis'),
            'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'alasan' => trim($this->input->post('alasan')),
            'status_verifikasi' => $otomatis ? 'terverifikasi' : 'menunggu',
            'diverifikasi_oleh' => $otomatis ? $this->session->userdata('user_id') : NULL,
        );
        if ($row) {
            $this->M_izin->update($row->id, $data);
            $this->M_absensi->proses_rentang($row->tanggal_mulai, $row->tanggal_selesai, $row->tipe_karyawan);   // rentang lama
            $this->M_absensi->proses_rentang($mulai, $selesai, $tipe);                                          // rentang baru
            $this->catat_log('Ubah izin', '#'.$row->id);
            $this->session->set_flashdata('sukses', $otomatis
                ? 'Data izin karyawan Dolphin diperbarui dan langsung tercatat di absensi.'
                : 'Data izin diperbarui dan dikirim ulang untuk verifikasi Yayasan.');
        } else {
            $data['dicatat_oleh'] = $this->session->userdata('user_id');
            $id = $this->M_izin->insert($data);
            $this->M_absensi->proses_rentang($mulai, $selesai, $tipe);
            $this->catat_log('Catat izin', '#'.$id.' '.$data['jenis'].' ('.$tipe.')');
            $this->session->set_flashdata('sukses', $otomatis
                ? 'Izin karyawan Dolphin disimpan dan langsung tercatat di absensi.'
                : 'Pengajuan izin disimpan dan menunggu verifikasi Yayasan.');
        }
        redirect('dolphin/izin');
    }
}
