<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Verifikasi izin / sakit / cuti.
 * Pengajuan dicatat oleh PT Dolphin; Yayasan hanya menyetujui atau menolak.
 */
class Izin extends Yayasan_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('M_izin', 'M_absensi'));
    }

    public function index() {
        $status = $this->input->get('status');
        if (!in_array($status, array('menunggu', 'terverifikasi', 'ditolak'), TRUE)) { $status = NULL; }
        $this->render('yayasan/izin/index', array(
            'title' => 'Verifikasi Izin & Cuti',
            'pengajuan' => $this->M_izin->getAll($status, 'yayasan'), 'status' => $status,
            'jml_menunggu' => count($this->M_izin->getAll('menunggu', 'yayasan')),
        ));
    }

    /** Setujui / tolak pengajuan (POST). */
    public function verifikasi($id, $status) {
        if ($this->input->method() !== 'post' || !in_array($status, array('terverifikasi', 'ditolak'), TRUE)) {
            redirect('yayasan/izin');
        }
        $row = $this->M_izin->getById((int)$id);
        if (!$row) { show_404(); }
        if ($row->tipe_karyawan !== 'yayasan') {
            $this->session->set_flashdata('error', 'Izin karyawan PT Dolphin tidak memerlukan verifikasi Yayasan.');
            redirect('yayasan/izin');
        }
        $this->M_izin->update($row->id, array(
            'status_verifikasi' => $status,
            'diverifikasi_oleh' => $this->session->userdata('user_id'),
        ));
        $this->M_absensi->proses_rentang($row->tanggal_mulai, $row->tanggal_selesai, $row->tipe_karyawan);
        $this->catat_log('Verifikasi izin', '#'.$row->id.' -> '.$status);
        $this->session->set_flashdata('sukses', 'Pengajuan '.$row->jenis.' ditandai '.($status === 'terverifikasi' ? 'disetujui' : 'ditolak').'.');
        redirect('yayasan/izin');
    }
}
