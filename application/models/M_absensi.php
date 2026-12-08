<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Data absensi. Karyawan Yayasan (tabel karyawan) dan karyawan PT Dolphin
 * (tabel karyawan_dolphin) selalu dipisahkan lewat kolom tipe_karyawan.
 */
class M_absensi extends CI_Model {

    public function tipe_valid($tipe) { return in_array($tipe, array('yayasan', 'dolphin'), TRUE); }

    /** Absensi satu hari untuk satu tipe karyawan. */
    public function harian($tipe, $tanggal, $q = NULL) {
        $this->db->from('v_absensi_harian')->where('tipe_karyawan', $tipe)->where('tanggal', $tanggal);
        if ($q !== NULL && $q !== '') {
            $this->db->group_start()->like('nama_karyawan', $q)->or_like('nik_internal', $q)->group_end();
        }
        return $this->db->order_by('shift_id')->order_by('nama_karyawan')->get()->result();
    }

    /** Hitung jumlah per status dari hasil harian(). */
    public function ringkasan($rows) {
        $r = array('total' => 0, 'hadir' => 0, 'terlambat' => 0, 'alfa' => 0, 'izin' => 0, 'sakit' => 0, 'cuti' => 0);
        foreach ($rows as $x) { $r['total']++; $r[$x->status]++; }
        $r['persen'] = $r['total'] ? round(($r['hadir'] + $r['terlambat']) / $r['total'] * 100) : 0;
        return $r;
    }

    /** Kelompokkan baris absensi per shift: [shift_id => [rows]]. */
    public function per_shift($rows) {
        $out = array();
        foreach ($rows as $x) { $out[(int)$x->shift_id][] = $x; }
        return $out;
    }

    public function shifts() { return $this->db->order_by('jam_masuk')->get('shift')->result(); }

    public function rekap($tipe, $bulan, $tahun) {
        $periode = sprintf('%04d-%02d', (int)$tahun, (int)$bulan);
        return $this->db->where('tipe_karyawan', $tipe)->where('periode', $periode)->order_by('nama_karyawan')->get('v_rekap_bulanan')->result();
    }

    /** Olah absensi satu tanggal. $tipe: 'yayasan' | 'dolphin' | NULL (keduanya). */
    public function proses($tanggal, $tipe = NULL) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$tanggal)) { return FALSE; }
        $sp = ($tipe === 'yayasan') ? 'sp_proses_absensi' : (($tipe === 'dolphin') ? 'sp_proses_absensi_dolphin' : 'sp_proses_semua');
        $this->db->query('CALL '.$sp.'(?)', array($tanggal));
        $conn = $this->db->conn_id;
        while (is_object($conn) && $conn->more_results()) { $conn->next_result(); }
        return TRUE;
    }

    /** Olah ulang rentang tanggal (maks. 62 hari, tidak melewati hari ini). */
    public function proses_rentang($mulai, $selesai, $tipe = NULL) {
        $d1 = new DateTime($mulai);
        $d2 = new DateTime(min($selesai, date('Y-m-d')));
        $n = 0;
        while ($d1 <= $d2 && $n < 62) { $this->proses($d1->format('Y-m-d'), $tipe); $d1->modify('+1 day'); $n++; }
        return $n;
    }
}
