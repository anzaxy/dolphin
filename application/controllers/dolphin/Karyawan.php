<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** PT Dolphin hanya dapat MELIHAT data karyawan. Input dan status aktif dikelola Yayasan. */
class Karyawan extends Dolphin_Controller {
    public function __construct() { parent::__construct(); $this->load->model('M_karyawan'); }

    public function index() {
        $filter = array('q' => $this->input->get('q'), 'status' => $this->input->get('status'));
        $this->render('shared/karyawan', array(
            'title' => 'Data Karyawan Yayasan', 'karyawan' => $this->M_karyawan->getAll($filter),
            'filter' => $filter, 'can_edit' => FALSE, 'base' => 'dolphin/karyawan',
        ));
    }
}
