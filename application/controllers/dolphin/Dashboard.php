<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Dolphin_Controller {
    public function index() {
        $data['title'] = 'Dashboard PT Dolphin';
        $awal = date('Y-m-01');

        // Dua kelompok karyawan: Yayasan dan PT Dolphin.
        $data['yayasan_total'] = $this->db->where('instansi_id', 1)->count_all_results('karyawan');
        $data['yayasan_aktif'] = $this->db->where('instansi_id', 1)->where('aktif', 1)->count_all_results('karyawan');
        $data['dolphin_total'] = $this->db->count_all_results('karyawan_dolphin');
        $data['dolphin_aktif'] = $this->db->where('aktif', 1)->count_all_results('karyawan_dolphin');

        $data['menunggu'] = $this->db->where('status_verifikasi', 'menunggu')->count_all_results('keterangan_absensi');

        $data['alfa_bulan']   = $this->db->where('status', 'alfa')->where('tanggal >=', $awal)->count_all_results('absensi');
        $data['alfa_yayasan'] = $this->db->where('status', 'alfa')->where('tipe_karyawan', 'yayasan')->where('tanggal >=', $awal)->count_all_results('absensi');
        $data['alfa_dolphin'] = $this->db->where('status', 'alfa')->where('tipe_karyawan', 'dolphin')->where('tanggal >=', $awal)->count_all_results('absensi');

        $data['hari'] = $this->_rekap_hari(date('Y-m-d'));

        $data['aktivitas'] = $this->db->select('l.aktivitas, l.detail, l.created_at, u.nama_lengkap AS nama')
            ->from('log_aktivitas l')
            ->join('users u', 'u.id = l.user_id', 'left')
            ->order_by('l.id', 'DESC')
            ->limit(6)
            ->get()->result();

        $this->render('dolphin/dashboard', $data);
    }

    /** Rekap absensi satu hari untuk semua tipe karyawan. */
    private function _rekap_hari($tanggal) {
        $hasil = array('hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'alfa' => 0);
        $rows = $this->db->select('status, COUNT(*) AS jumlah')
            ->where('tanggal', $tanggal)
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
