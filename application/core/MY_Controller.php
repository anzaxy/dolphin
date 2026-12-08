<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller Utama (diletakkan di application/core agar dimuat otomatis oleh CodeIgniter).
 */
class MY_Controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    /** Tampilkan halaman lengkap: header + sidebar sesuai role + notifikasi + isi + footer. */
    protected function render($view, $data = array()) {
        $sidebar = ($this->session->userdata('role') === 'admin_yayasan')
            ? 'templates/sidebar_yayasan' : 'templates/sidebar_dolphin';
        $this->load->view('templates/header', $data);
        $this->load->view($sidebar, $data);
        $this->load->view('templates/flash');
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    /** Kembalikan tanggal Y-m-d yang valid, atau $default (hari ini) jika tidak valid. */
    protected function tanggal_valid($s, $default = NULL) {
        $d = DateTime::createFromFormat('Y-m-d', (string)$s);
        if ($d && $d->format('Y-m-d') === $s) { return $s; }
        return $default === NULL ? date('Y-m-d') : $default;
    }

    /** Kirim file CSV (UTF-8 dengan BOM agar terbaca di Excel) lalu hentikan eksekusi. */
    protected function kirim_csv($namaFile, $header, $baris) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="'.$namaFile.'"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, $header);
        foreach ($baris as $b) { fputcsv($out, $b); }
        fclose($out);
        exit;
    }

    /** Catat aktivitas admin ke tabel log_aktivitas. */
    protected function catat_log($aktivitas, $detail = '') {
        $this->db->insert('log_aktivitas', array(
            'user_id'   => $this->session->userdata('user_id'),
            'aktivitas' => $aktivitas,
            'detail'    => $detail,
        ));
    }
}

/** Area Yayasan: hanya admin_yayasan. */
class Yayasan_Controller extends MY_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') !== 'admin_yayasan') {
            show_error('Akses ditolak. Area ini hanya untuk Admin Yayasan.', 403);
        }
    }
}

/** Area PT Dolphin: hanya admin_dolphin. */
class Dolphin_Controller extends MY_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') !== 'admin_dolphin') {
            show_error('Akses ditolak. Area ini hanya untuk Admin PT Dolphin.', 403);
        }
    }
}
