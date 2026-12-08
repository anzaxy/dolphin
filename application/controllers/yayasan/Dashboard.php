<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Yayasan_Controller {
    public function index() {
        $data['title'] = 'Dashboard Yayasan';
        $awal = date('Y-m-01');

        // POV Yayasan: hanya karyawan Yayasan.
        $data['total']    = $this->db->where('instansi_id', 1)->count_all_results('karyawan');
        $data['aktif']    = $this->db->where('instansi_id', 1)->where('aktif', 1)->count_all_results('karyawan');
        $data['nonaktif'] = $this->db->where('instansi_id', 1)->where('aktif', 0)->count_all_results('karyawan');

        $data['fp_aktif'] = $this->db->where('instansi_id', 1)->where('aktif', 1)
            ->where('id_fingerprint IS NOT NULL', NULL, FALSE)
            ->where('id_fingerprint !=', '')
            ->count_all_results('karyawan');

        $data['alfa'] = $this->db->where('tipe_karyawan', 'yayasan')
            ->where('status', 'alfa')
            ->where('tanggal >=', $awal)
            ->count_all_results('absensi');

        $data['hari'] = $this->_rekap_hari(date('Y-m-d'));

        $this->render('yayasan/dashboard', $data);
    }

    /** Rekap absensi hari ini khusus karyawan Yayasan. */
    private function _rekap_hari($tanggal) {
        $hasil = array('hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'alfa' => 0);
        $rows = $this->db->select('status, COUNT(*) AS jumlah')
            ->where('tanggal', $tanggal)
            ->where('tipe_karyawan', 'yayasan')
            ->group_by('status')
            ->get('absensi')->result();
        foreach ($rows as $r) {
            if ($r->status === 'sakit' || $r->status === 'cuti') {
                $hasil['izin'] += (int)$r->jumlah;
            } elseif (isset($hasil[$r->status])) {
                $hasil[$r->status] = (int)$r->jumlah;
            }
        }
        return $hasil;
    }
}
