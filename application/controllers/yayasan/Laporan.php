<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends Yayasan_Controller {
    public function __construct() { parent::__construct(); $this->load->model('M_absensi'); }

    public function index() {
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $this->render('shared/laporan', array(
            'title' => 'Rekap Laporan Absensi Yayasan', 'tipe' => 'yayasan', 'tabs' => FALSE,
            'rekap' => $this->M_absensi->rekap('yayasan', $bulan, $tahun),
            'bulan' => $bulan, 'tahun' => $tahun, 'base' => 'yayasan/laporan',
        ));
    }
}
