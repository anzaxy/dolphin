<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends Dolphin_Controller {
    public function __construct() { parent::__construct(); $this->load->model('M_absensi'); }

    public function index() {
        $tipe = $this->input->get('tipe');
        if (!$this->M_absensi->tipe_valid($tipe)) { $tipe = 'yayasan'; }
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $this->render('shared/laporan', array(
            'title' => 'Rekap Laporan Absensi', 'tipe' => $tipe, 'tabs' => TRUE,
            'rekap' => $this->M_absensi->rekap($tipe, $bulan, $tahun),
            'bulan' => $bulan, 'tahun' => $tahun, 'base' => 'dolphin/laporan',
        ));
    }
}
