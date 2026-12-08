<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Formasi shift karyawan (area, group A/B/C/D, shift 1/2/3).
 * Langkah sebelum menetapkan shift per tanggal di menu Jadwal.
 */
class Formasi extends Dolphin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_formasi');
    }

    public function index() { $this->_tampil(); }

    /** Simpan semua baris formasi yang ditampilkan sekaligus. */
    public function simpan_semua() {
        if ($this->input->method() !== 'post') { redirect('dolphin/formasi'); }

        $tipe   = $this->input->post('tipe');
        $q      = trim((string)$this->input->post('q'));
        $filter = (string)$this->input->post('filter_grup');
        if (!in_array($filter, array('A', 'B', 'C', 'D', 'none'), TRUE)) { $filter = ''; }
        if (!$this->M_formasi->tipe_valid($tipe)) { $tipe = 'yayasan'; }

        $kembali = 'dolphin/formasi?tipe='.$tipe.'&q='.urlencode($q).($filter !== '' ? '&grup='.$filter : '');

        // Baris dikirim sebagai satu field JSON agar tidak terkena batas
        // max_input_vars PHP (satu form bisa berisi 300+ karyawan x 3 field).
        $rows = array();
        $payload = (string)$this->input->post('payload');
        if ($payload !== '') {
            $decoded = json_decode($payload, TRUE);
            if (is_array($decoded)) {
                foreach ($decoded as $r) {
                    if (!is_array($r)) { continue; }
                    $id = (int)(isset($r['id']) ? $r['id'] : 0);
                    if ($id <= 0) { continue; }
                    $rows[$id] = array(
                        'area'     => isset($r['area']) ? (string)$r['area'] : '',
                        'grup'     => isset($r['grup']) ? (string)$r['grup'] : '',
                        'shift_id' => isset($r['shift_id']) ? (int)$r['shift_id'] : 0,
                    );
                }
            }
        }

        // Fallback tanpa JavaScript: baca field per baris (rawan terpotong bila
        // jumlah karyawan melebihi max_input_vars, jadi divalidasi di bawah).
        if (empty($rows)) {
            $areas  = (array)$this->input->post('area');
            $grups  = (array)$this->input->post('grup');
            $shifts = (array)$this->input->post('shift_id');
            foreach (array_keys($shifts) as $id) {
                $id = (int)$id;
                if ($id <= 0) { continue; }
                $rows[$id] = array(
                    'area'     => isset($areas[$id]) ? (string)$areas[$id] : '',
                    'grup'     => isset($grups[$id]) ? (string)$grups[$id] : '',
                    'shift_id' => (int)$shifts[$id],
                );
            }
        }

        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Tidak ada data formasi untuk disimpan.');
            redirect($kembali);
        }

        $expected = (int)$this->input->post('expected_rows');
        if ($payload === '' && $expected > 0 && count($rows) < $expected) {
            $this->session->set_flashdata('error', 'Data formasi terkirim tidak lengkap ('
                .count($rows).' dari '.$expected.' baris). Muat ulang halaman lalu simpan lagi.');
            redirect($kembali);
        }

        $shift_valid = array();
        foreach ($this->M_formasi->shifts() as $s) { $shift_valid[(int)$s->id] = TRUE; }

        $tabel = ($tipe === 'yayasan') ? 'karyawan' : 'karyawan_dolphin';
        $disimpan = 0; $dilewati = 0;

        foreach ($rows as $id => $r) {
            $k = $this->db->select('id')->get_where($tabel, array('id' => $id, 'aktif' => 1))->row();
            if (!$k) { $dilewati++; continue; }

            $shift_id = (int)$r['shift_id'];
            if (!isset($shift_valid[$shift_id])) { $dilewati++; continue; }

            $area = trim($r['area']);
            if ($area !== '' && (strlen($area) > 50 || !preg_match('/^[\p{L}\p{N} .\/-]+$/u', $area))) { $dilewati++; continue; }

            $grup = strtoupper(trim($r['grup']));
            if ($grup !== '' && !in_array($grup, array('A', 'B', 'C', 'D'), TRUE)) { $dilewati++; continue; }

            $this->M_formasi->simpan($tipe, $id, array(
                'area'     => $area !== '' ? $area : NULL,
                'grup'     => $grup !== '' ? $grup : NULL,
                'shift_id' => $shift_id,
            ));
            $disimpan++;
        }

        $this->catat_log('Simpan formasi massal', $tipe.': '.$disimpan.' disimpan, '.$dilewati.' dilewati');
        if ($disimpan > 0) {
            $pesan = 'Formasi disimpan untuk '.$disimpan.' karyawan.';
            if ($dilewati > 0) { $pesan .= ' '.$dilewati.' baris dilewati karena data tidak valid.'; }
            $this->session->set_flashdata('sukses', $pesan);
        } else {
            $this->session->set_flashdata('error', 'Tidak ada formasi yang tersimpan. Periksa kembali area, group, dan shift.');
        }
        redirect($kembali);
    }

    private function _tampil() {
        $tipe = $this->input->get('tipe');
        if (!$this->M_formasi->tipe_valid($tipe)) { $tipe = 'yayasan'; }
        $q = trim((string)$this->input->get('q'));
        $filter = (string)$this->input->get('grup');
        if (!in_array($filter, array('A', 'B', 'C', 'D', 'none'), TRUE)) { $filter = ''; }

        // Kelompokkan per grup: A, B, C, D, dan '' untuk yang belum diatur.
        $kelompok = array('A' => array(), 'B' => array(), 'C' => array(), 'D' => array(), '' => array());
        foreach ($this->M_formasi->semua($tipe, $q) as $row) {
            $kunci = in_array($row->grup, array('A', 'B', 'C', 'D'), TRUE) ? $row->grup : '';
            $kelompok[$kunci][] = $row;
        }
        $jumlah = array();
        foreach ($kelompok as $kunci => $daftar) { $jumlah[$kunci] = count($daftar); }

        $tampil = $kelompok;
        if ($filter !== '') {
            $kunci = ($filter === 'none') ? '' : $filter;
            $tampil = array($kunci => $kelompok[$kunci]);
        }

        $this->render('dolphin/formasi/index', array(
            'title'        => 'Formasi Shift Karyawan',
            'tipe'         => $tipe,
            'q'            => $q,
            'filter_grup'  => $filter,
            'total'        => array_sum($jumlah),
            'kelompok'     => $tampil,
            'jumlah_grup'  => $jumlah,
            'shifts'       => $this->M_formasi->shifts(),
            'saran_area'   => $this->M_formasi->saran_area(),
        ));
    }
}
