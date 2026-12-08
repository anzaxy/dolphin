<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends Dolphin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_formasi');
    }

    // ==========================================
    // 1. TAMPILAN DAFTAR JADWAL (PAGINATION MINGGUAN)
    // ==========================================
    public function index() {
        $data['title'] = 'Daftar Jadwal Shift Kerja';
        
        // Filter Bulan & Tahun
        $bulan = (int)($this->input->get('bulan') ?: date('m'));
        if ($bulan < 1 || $bulan > 12) { $bulan = (int)date('m'); }
        $tahun = (int)($this->input->get('tahun') ?: date('Y'));
        if ($tahun < 2000 || $tahun > 2100) { $tahun = (int)date('Y'); }
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        // Navigasi Minggu
        $minggu_ke = (int)($this->input->get('minggu') ?: 1);
        $minggu_ke = max(1, min(5, $minggu_ke));
        $data['minggu_ke'] = $minggu_ke;

        // 1. Ambil Karyawan Yayasan
        $this->db->select('karyawan.*, bagian.nama as bagian_nama, j.tanggal, j.shift_id AS shift_id_jadwal, f.area AS f_area, f.grup AS f_grup, f.shift_id AS f_shift_id');
        $this->db->from('karyawan');
        $this->db->join('bagian', 'bagian.id = karyawan.bagian_id', 'left');
        $this->db->join('jadwal_kerja j', "j.karyawan_id = karyawan.id AND j.tipe_karyawan = 'yayasan'", 'left');
        $this->db->join('formasi_karyawan f', "f.karyawan_id = karyawan.id AND f.tipe_karyawan = 'yayasan'", 'left');
        $this->db->where('karyawan.instansi_id', 1);
        $this->db->where('karyawan.aktif', 1);
        $this->db->where('MONTH(j.tanggal)', $bulan);
        $this->db->where('YEAR(j.tanggal)', $tahun);
        $this->db->where('DAYOFWEEK(j.tanggal) BETWEEN 2 AND 6');
        $this->db->order_by('j.tanggal', 'ASC')->order_by('karyawan.nama', 'ASC');
        $raw_yayasan = $this->db->get()->result();
        
        // 2. Ambil Karyawan Dolphin
        $this->db->select('karyawan_dolphin.*, bagian.nama as bagian_nama, j.tanggal, j.shift_id AS shift_id_jadwal, f.area AS f_area, f.grup AS f_grup, f.shift_id AS f_shift_id');
        $this->db->from('karyawan_dolphin');
        $this->db->join('bagian', 'bagian.id = karyawan_dolphin.bagian_id', 'left');
        $this->db->join('jadwal_kerja j', "j.karyawan_id = karyawan_dolphin.id AND j.tipe_karyawan = 'dolphin'", 'left');
        $this->db->join('formasi_karyawan f', "f.karyawan_id = karyawan_dolphin.id AND f.tipe_karyawan = 'dolphin'", 'left');
        $this->db->where('karyawan_dolphin.aktif', 1);
        $this->db->where('MONTH(j.tanggal)', $bulan);
        $this->db->where('YEAR(j.tanggal)', $tahun);
        $this->db->where('DAYOFWEEK(j.tanggal) BETWEEN 2 AND 6');
        $this->db->order_by('j.tanggal', 'ASC')->order_by('karyawan_dolphin.nama', 'ASC');
        $raw_dolphin = $this->db->get()->result();

        // Potong data berdasarkan minggu yang dipilih
        $raw_yayasan = $this->_filter_by_week($raw_yayasan, $minggu_ke);
        $raw_dolphin = $this->_filter_by_week($raw_dolphin, $minggu_ke);
        
        $data['shift'] = $this->db->get('shift')->result();
        $data['tanggal_minggu'] = $this->_tanggal_minggu((int)$bulan, (int)$tahun, (int)$minggu_ke);
        $data['jadwal_yayasan'] = $this->_group_by_date_shift($raw_yayasan);
        $data['jadwal_dolphin'] = $this->_group_by_date_shift($raw_dolphin);

        $this->render('dolphin/jadwal/index', $data);
    }

    // ==========================================
    // 2. FUNGSI TAMBAH JADWAL (DENGAN AUTO-FILL)
    // ==========================================
    public function tambah() {
        $karyawan_id   = (int)$this->input->post('karyawan_id');
        $tipe_karyawan = $this->input->post('tipe_karyawan');
        $shift_id      = (int)$this->input->post('shift_id');
        $tanggal_mulai = $this->input->post('tanggal');
        $is_repeat     = $this->input->post('is_repeat');
        
        $bulan         = $this->input->post('bulan');
        $tahun         = $this->input->post('tahun');
        $minggu        = $this->input->post('minggu');

        $kembali = 'dolphin/jadwal?bulan=' . $bulan . '&tahun=' . $tahun . '&minggu=' . $minggu;

        $validasi = $this->_validasi_jadwal($tipe_karyawan, $karyawan_id, $shift_id, $tanggal_mulai);
        if (!empty($validasi)) {
            $this->session->set_flashdata('error', 'Jadwal tidak valid: ' . implode('; ', $validasi) . '. Silakan perbaiki jadwal.');
            redirect($kembali);
        }

        if ($is_repeat == '1') {
            // LOOPING SAMPAI AKHIR BULAN
            $start_date = new DateTime($tanggal_mulai);
            $end_date = new DateTime(date('Y-m-t', strtotime($tanggal_mulai)));
            $end_date->modify('+1 day');
            
            $interval = new DateInterval('P1D');
            $daterange = new DatePeriod($start_date, $interval, $end_date);

            $inserted = 0;
            foreach($daterange as $date){
                $tgl_str = $date->format("Y-m-d");
                $day_of_week = $date->format("w");
                
                // Hanya Senin - Jumat
                if ($day_of_week >= 1 && $day_of_week <= 5) {
                    $cek = $this->db->get_where('jadwal_kerja', [
                        'karyawan_id'   => $karyawan_id,
                        'tipe_karyawan' => $tipe_karyawan,
                        'tanggal'       => $tgl_str
                    ])->row();

                    if (!$cek) {
                        $this->db->insert('jadwal_kerja', [
                            'karyawan_id'   => $karyawan_id,
                            'tipe_karyawan' => $tipe_karyawan,
                            'tanggal'       => $tgl_str,
                            'shift_id'      => $shift_id
                        ]);
                        $inserted++;
                    }
                }
            }
            $pesan = 'Berhasil mendaftarkan ' . $inserted . ' jadwal untuk bulan ini.';
        } else {
            // HANYA 1 HARI
            $cek = $this->db->get_where('jadwal_kerja', [
                'karyawan_id'   => $karyawan_id,
                'tipe_karyawan' => $tipe_karyawan,
                'tanggal'       => $tanggal_mulai
            ])->row();

            if ($cek) {
                $this->db->where('id', $cek->id)->update('jadwal_kerja', ['shift_id' => $shift_id]);
            } else {
                $this->db->insert('jadwal_kerja', [
                    'karyawan_id'   => $karyawan_id,
                    'tipe_karyawan' => $tipe_karyawan,
                    'tanggal'       => $tanggal_mulai,
                    'shift_id'      => $shift_id
                ]);
            }
            $pesan = 'Jadwal baru berhasil ditambahkan!';
        }

        $this->session->set_flashdata('sukses', $pesan);
        redirect('dolphin/jadwal?bulan=' . $bulan . '&tahun=' . $tahun . '&minggu=' . $minggu);
    }

    // ==========================================
    // 3. FUNGSI AJAX FILTER KARYAWAN
    // ==========================================
    public function get_available_karyawan() {
        $tanggal = $this->input->get('tanggal');
        $tipe = $this->input->get('tipe');
        $tipe = ($tipe === 'yayasan') ? 'yayasan' : 'dolphin';

        $d = DateTime::createFromFormat('Y-m-d', (string)$tanggal);
        if (!$d || $d->format('Y-m-d') !== (string)$tanggal) { echo json_encode(array()); return; }

        $table = ($tipe === 'yayasan') ? 'karyawan' : 'karyawan_dolphin';
        $where_instansi = ($tipe === 'yayasan') ? 'AND k.instansi_id = 1' : '';

        $sql = "SELECT k.id, k.nama, k.nik_internal, f.area, f.grup, f.shift_id AS formasi_shift_id
                FROM $table k
                LEFT JOIN formasi_karyawan f ON f.karyawan_id = k.id AND f.tipe_karyawan = ?
                WHERE k.aktif = 1 $where_instansi
                AND k.id NOT IN (
                    SELECT karyawan_id FROM jadwal_kerja 
                    WHERE tanggal = ? AND tipe_karyawan = ?
                )
                ORDER BY k.nama ASC";
                
        $query = $this->db->query($sql, array($tipe, $tanggal, $tipe))->result();
        echo json_encode($query);
    }

    // ==========================================
    // 4. FUNGSI CETAK PENGUMUMAN HARIAN
    // ==========================================
    public function cetak() {
        $tanggal = $this->input->get('tanggal');
        $tipe = $this->input->get('tipe');
        
        if (empty($tanggal) || empty($tipe)) {
            show_error('Parameter tanggal atau tipe tidak valid.', 400);
        }

        $data['tanggal'] = $tanggal;
        $data['tipe'] = $tipe;

        if ($tipe == 'yayasan') {
            $this->db->select('karyawan.nama, bagian.nama as bagian_nama, s.nama as shift_nama, s.jam_masuk, s.jam_pulang');
            $this->db->from('jadwal_kerja j');
            $this->db->join('karyawan', 'karyawan.id = j.karyawan_id');
            $this->db->join('bagian', 'bagian.id = karyawan.bagian_id', 'left');
            $this->db->join('shift s', 's.id = j.shift_id');
            $this->db->where('j.tipe_karyawan', 'yayasan');
            $this->db->where('j.tanggal', $tanggal);
            $this->db->order_by('s.id', 'ASC')->order_by('karyawan.nama', 'ASC');
        } else {
            $this->db->select('karyawan_dolphin.nama, bagian.nama as bagian_nama, s.nama as shift_nama, s.jam_masuk, s.jam_pulang');
            $this->db->from('jadwal_kerja j');
            $this->db->join('karyawan_dolphin', 'karyawan_dolphin.id = j.karyawan_id');
            $this->db->join('bagian', 'bagian.id = karyawan_dolphin.bagian_id', 'left');
            $this->db->join('shift s', 's.id = j.shift_id');
            $this->db->where('j.tipe_karyawan', 'dolphin');
            $this->db->where('j.tanggal', $tanggal);
            $this->db->order_by('s.id', 'ASC')->order_by('karyawan_dolphin.nama', 'ASC');
        }

        $result = $this->db->get()->result();
        $shift_data = [];
        foreach ($result as $row) {
            $shift_data[$row->shift_nama][] = $row;
        }
        
        $data['jadwal'] = $shift_data;

        // Load view khusus cetak
        $this->load->view('dolphin/jadwal/cetak', $data);
    }

    // ==========================================
    // 5. FUNGSI SALIN JADWAL (CLONE) BULAN LALU
    // ==========================================
    public function clone_jadwal() {
        $bulan_tujuan = $this->input->post('bulan_tujuan');
        $tahun_tujuan = $this->input->post('tahun_tujuan');
        
        $waktu_sumber = strtotime("-1 month", strtotime($tahun_tujuan . '-' . $bulan_tujuan . '-01'));
        $bulan_sumber = date('m', $waktu_sumber);
        $tahun_sumber = date('Y', $waktu_sumber);

        $this->db->where('MONTH(tanggal)', $bulan_sumber);
        $this->db->where('YEAR(tanggal)', $tahun_sumber);
        $jadwal_lama = $this->db->get('jadwal_kerja')->result();

        $inserted = 0;
        
        foreach ($jadwal_lama as $j) {
            $tgl_lama = strtotime($j->tanggal);
            $tgl_baru = mktime(0, 0, 0, $bulan_tujuan, date('d', $tgl_lama), $tahun_tujuan);
            $tgl_baru_str = date('Y-m-d', $tgl_baru);

            if (date('m', $tgl_baru) == $bulan_tujuan) {
                $cek = $this->db->get_where('jadwal_kerja', [
                    'karyawan_id'   => $j->karyawan_id,
                    'tipe_karyawan' => $j->tipe_karyawan,
                    'tanggal'       => $tgl_baru_str
                ])->row();

                if (!$cek) {
                    $this->db->insert('jadwal_kerja', [
                        'karyawan_id'   => $j->karyawan_id,
                        'tipe_karyawan' => $j->tipe_karyawan,
                        'tanggal'       => $tgl_baru_str,
                        'shift_id'      => $j->shift_id
                    ]);
                    $inserted++;
                }
            }
        }

        $this->session->set_flashdata('sukses', 'Berhasil menyalin ' . $inserted . ' data jadwal.');
        redirect('dolphin/jadwal?bulan=' . $bulan_tujuan . '&tahun=' . $tahun_tujuan);
    }

    // ==========================================
    // FUNGSI BANTUAN (PRIVATE)
    // ==========================================
    private function _group_by_date_shift($data) {
        $result = [];
        foreach ($data as $row) {
            if ($row->tanggal) {
                $result[$row->tanggal][$row->shift_id_jadwal][] = $row;
            }
        }
        return $result;
    }

    private function _filter_by_week($data, $minggu_ke) {
        $unique_dates = [];
        foreach ($data as $row) {
            if (!in_array($row->tanggal, $unique_dates)) {
                $unique_dates[] = $row->tanggal;
            }
        }
        
        $start_index = ($minggu_ke - 1) * 5;
        $allowed_dates = array_slice($unique_dates, $start_index, 5);

        $result = [];
        foreach ($data as $row) {
            if (in_array($row->tanggal, $allowed_dates)) {
                $result[] = $row;
            }
        }
        return $result;
    }

    // ==========================================
    // 6. FUNGSI UBAH SHIFT INDIVIDU
    // ==========================================
    public function simpan() {
        $karyawan_id   = (int)$this->input->post('karyawan_id');
        $tipe_karyawan = $this->input->post('tipe_karyawan');
        $shift_id      = (int)$this->input->post('shift_id');
        $tanggal       = $this->input->post('tanggal');
        
        $bulan         = $this->input->post('bulan');
        $tahun         = $this->input->post('tahun');
        $minggu        = $this->input->post('minggu');

        $kembali = 'dolphin/jadwal?bulan=' . $bulan . '&tahun=' . $tahun . '&minggu=' . $minggu;

        $validasi = $this->_validasi_jadwal($tipe_karyawan, $karyawan_id, $shift_id, $tanggal);
        if (!empty($validasi)) {
            $this->session->set_flashdata('error', 'Jadwal tidak valid: ' . implode('; ', $validasi) . '. Silakan perbaiki jadwal.');
            redirect($kembali);
        }

        $cek = $this->db->get_where('jadwal_kerja', [
            'karyawan_id'   => $karyawan_id,
            'tipe_karyawan' => $tipe_karyawan,
            'tanggal'       => $tanggal
        ])->row();

        if ($cek) {
            $this->db->where('id', $cek->id)->update('jadwal_kerja', ['shift_id' => $shift_id]);
        } else {
            $this->db->insert('jadwal_kerja', [
                'karyawan_id'   => $karyawan_id,
                'tipe_karyawan' => $tipe_karyawan,
                'tanggal'       => $tanggal,
                'shift_id'      => $shift_id
            ]);
        }

        $this->session->set_flashdata('sukses', 'Jadwal shift berhasil diubah!');
        redirect($kembali);
    }

    // ==========================================
    // 7. VALIDASI JADWAL (SEBELUM DISIMPAN)
    // ==========================================
    /** Kembalikan daftar kesalahan; kosong berarti jadwal valid. */
    private function _validasi_jadwal($tipe, $karyawan_id, $shift_id, $tanggal) {
        $err = array();

        if (!in_array($tipe, array('yayasan', 'dolphin'), TRUE)) {
            $err[] = 'tipe karyawan tidak dikenali';
        }
        if ($karyawan_id <= 0) {
            $err[] = 'karyawan belum dipilih';
        }
        if ($shift_id <= 0) {
            $err[] = 'shift belum dipilih';
        }

        $d = DateTime::createFromFormat('Y-m-d', (string)$tanggal);
        if (!$d || $d->format('Y-m-d') !== (string)$tanggal) {
            $err[] = 'tanggal tidak valid';
        }

        if (!empty($err)) { return $err; }

        $tabel = ($tipe === 'yayasan') ? 'karyawan' : 'karyawan_dolphin';
        $karyawan = $this->db->select('id, aktif')->get_where($tabel, array('id' => $karyawan_id))->row();
        if (!$karyawan || !$karyawan->aktif) {
            $err[] = 'karyawan tidak ditemukan atau nonaktif';
        }
        if (!$this->db->get_where('shift', array('id' => $shift_id))->row()) {
            $err[] = 'shift tidak dikenali';
        }

        return $err;
    }

    // ==========================================
    // 8. TERAPKAN FORMASI KE JADWAL MINGGU INI
    // ==========================================
    public function terapkan_formasi() {
        if ($this->input->method() !== 'post') { redirect('dolphin/jadwal'); }

        $tipe   = $this->input->post('tipe');
        if (!in_array($tipe, array('yayasan', 'dolphin'), TRUE)) { $tipe = 'dolphin'; }

        $bulan  = (int)$this->input->post('bulan');
        $tahun  = (int)$this->input->post('tahun');
        $minggu = (int)$this->input->post('minggu');
        if ($bulan < 1 || $bulan > 12) { $bulan = (int)date('m'); }
        if ($tahun < 2000 || $tahun > 2100) { $tahun = (int)date('Y'); }
        $minggu = max(1, min(5, $minggu ?: 1));

        $kembali = 'dolphin/jadwal?bulan=' . $bulan . '&tahun=' . $tahun . '&minggu=' . $minggu;
        $tanggal_list = $this->_tanggal_minggu($bulan, $tahun, $minggu);
        if (empty($tanggal_list)) {
            $this->session->set_flashdata('error', 'Formasi tidak dapat diterapkan: tidak ada hari kerja pada minggu ini.');
            redirect($kembali);
        }

        $karyawan = $this->M_formasi->berformasi($tipe);
        $tabel    = ($tipe === 'yayasan') ? 'karyawan' : 'karyawan_dolphin';
        $aktif    = (int)$this->db->where('aktif', 1)->count_all_results($tabel);

        $baru = 0; $ubah = 0;
        foreach ($karyawan as $k) {
            foreach ($tanggal_list as $tgl) {
                $cek = $this->db->get_where('jadwal_kerja', array(
                    'karyawan_id' => $k->id, 'tipe_karyawan' => $tipe, 'tanggal' => $tgl,
                ))->row();
                if (!$cek) {
                    $this->db->insert('jadwal_kerja', array(
                        'karyawan_id' => $k->id, 'tipe_karyawan' => $tipe, 'tanggal' => $tgl, 'shift_id' => $k->shift_id,
                    ));
                    $baru++;
                } elseif ((int)$cek->shift_id !== (int)$k->shift_id) {
                    $this->db->where('id', $cek->id)->update('jadwal_kerja', array('shift_id' => $k->shift_id));
                    $ubah++;
                }
            }
        }

        $tanpa = max(0, $aktif - count($karyawan));
        $pesan = 'Formasi diterapkan minggu ' . $minggu . ': ' . $baru . ' jadwal baru, ' . $ubah . ' shift diperbarui';
        if ($tanpa > 0) { $pesan .= ', ' . $tanpa . ' karyawan tanpa formasi dilewati'; }
        $this->catat_log('Terapkan formasi', $tipe.' minggu '.$minggu.' '.$bulan.'/'.$tahun.': '.$baru.' baru, '.$ubah.' ubah');
        $this->session->set_flashdata('sukses', $pesan . '.');
        redirect($kembali);
    }

    /** Semua hari Senin-Jumat pada satu bulan. */
    private function _tanggal_kerja_bulan($bulan, $tahun) {
        $hasil = array();
        $jumlah = (int)(new DateTime(sprintf('%04d-%02d-01', $tahun, $bulan)))->format('t');
        for ($i = 1; $i <= $jumlah; $i++) {
            $tgl = new DateTime(sprintf('%04d-%02d-%02d', $tahun, $bulan, $i));
            $hari = (int)$tgl->format('N');
            if ($hari >= 1 && $hari <= 5) { $hasil[] = $tgl->format('Y-m-d'); }
        }
        return $hasil;
    }

    /** Lima hari kerja untuk minggu ke-$minggu_ke (1-5). */
    private function _tanggal_minggu($bulan, $tahun, $minggu_ke) {
        return array_slice($this->_tanggal_kerja_bulan($bulan, $tahun), ($minggu_ke - 1) * 5, 5);
    }
}