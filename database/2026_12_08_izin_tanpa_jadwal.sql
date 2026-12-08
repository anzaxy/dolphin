-- Izin/sakit/cuti terverifikasi harus tetap tampil di absensi walaupun karyawan
-- tidak punya jadwal shift pada tanggal tersebut (shift_id NULL, "Tanpa shift").

DROP PROCEDURE IF EXISTS sp_proses_absensi;
DELIMITER $$
CREATE PROCEDURE sp_proses_absensi(IN p_tanggal DATE)
BEGIN
  -- hapus hasil lama yang jadwalnya sudah tidak ada, kecuali masih ada izin terverifikasi
  DELETE FROM absensi
   WHERE tipe_karyawan = 'yayasan' AND tanggal = p_tanggal
     AND karyawan_id NOT IN (SELECT karyawan_id FROM jadwal_kerja
                              WHERE tanggal = p_tanggal AND tipe_karyawan = 'yayasan')
     AND karyawan_id NOT IN (SELECT karyawan_id FROM keterangan_absensi
                              WHERE tipe_karyawan = 'yayasan' AND status_verifikasi = 'terverifikasi'
                                AND p_tanggal BETWEEN tanggal_mulai AND tanggal_selesai);

  INSERT INTO absensi (karyawan_id, tipe_karyawan, tanggal, shift_id, jam_masuk, jam_pulang, status, menit_terlambat)
  SELECT k.id, 'yayasan', p_tanggal, s.id,
         TIME(MIN(l.waktu_scan)),
         CASE WHEN COUNT(l.id) > 1 THEN TIME(MAX(l.waktu_scan)) ELSE NULL END,
         CASE
           WHEN COUNT(l.id) = 0 THEN COALESCE(
                (SELECT ka.jenis FROM keterangan_absensi ka
                  WHERE ka.tipe_karyawan = 'yayasan' AND ka.karyawan_id = k.id
                    AND p_tanggal BETWEEN ka.tanggal_mulai AND ka.tanggal_selesai
                    AND ka.status_verifikasi = 'terverifikasi'
                  LIMIT 1), 'alfa')
           WHEN TIMESTAMPDIFF(SECOND, TIMESTAMP(p_tanggal, s.jam_masuk), MIN(l.waktu_scan))
                > s.toleransi_menit * 60 THEN 'terlambat'
           ELSE 'hadir'
         END,
         CASE WHEN COUNT(l.id) = 0 THEN 0
              ELSE GREATEST(0, TIMESTAMPDIFF(MINUTE, TIMESTAMP(p_tanggal, s.jam_masuk), MIN(l.waktu_scan)))
         END
  FROM karyawan k
  JOIN jadwal_kerja j ON j.karyawan_id = k.id AND j.tipe_karyawan = 'yayasan' AND j.tanggal = p_tanggal
  JOIN shift s        ON s.id = j.shift_id
  LEFT JOIN log_fingerprint l
         ON l.id_fingerprint = k.id_fingerprint
        AND l.waktu_scan >= TIMESTAMP(p_tanggal, s.jam_masuk) - INTERVAL 2 HOUR
        AND l.waktu_scan <  TIMESTAMP(p_tanggal, s.jam_masuk)
                            + INTERVAL ((MOD(TIME_TO_SEC(s.jam_pulang) - TIME_TO_SEC(s.jam_masuk) + 86400, 86400) DIV 60) + 120) MINUTE
  WHERE k.aktif = 1 AND k.instansi_id = 1
  GROUP BY k.id, s.id, s.jam_masuk, s.toleransi_menit, s.jam_pulang
  ON DUPLICATE KEY UPDATE
    shift_id = VALUES(shift_id), jam_masuk = VALUES(jam_masuk), jam_pulang = VALUES(jam_pulang),
    status = VALUES(status), menit_terlambat = VALUES(menit_terlambat);

  -- izin/sakit/cuti terverifikasi pada hari tanpa jadwal shift:
  -- tetap tampil di kartu shift sesuai formasi (fallback "Tanpa shift" bila formasi kosong)
  INSERT INTO absensi (karyawan_id, tipe_karyawan, tanggal, shift_id, jam_masuk, jam_pulang, status, menit_terlambat)
  SELECT k.id, 'yayasan', p_tanggal, f.shift_id, NULL, NULL, ka.jenis, 0
  FROM karyawan k
  JOIN keterangan_absensi ka
    ON ka.tipe_karyawan = 'yayasan' AND ka.karyawan_id = k.id
   AND ka.status_verifikasi = 'terverifikasi'
   AND p_tanggal BETWEEN ka.tanggal_mulai AND ka.tanggal_selesai
  LEFT JOIN jadwal_kerja j
    ON j.karyawan_id = k.id AND j.tipe_karyawan = 'yayasan' AND j.tanggal = p_tanggal
  LEFT JOIN formasi_karyawan f
    ON f.tipe_karyawan = 'yayasan' AND f.karyawan_id = k.id
  WHERE k.aktif = 1 AND k.instansi_id = 1 AND j.id IS NULL
  GROUP BY k.id
  ON DUPLICATE KEY UPDATE
    shift_id = VALUES(shift_id), jam_masuk = NULL, jam_pulang = NULL,
    status = VALUES(status), menit_terlambat = 0;
END$$
DELIMITER ;

DROP PROCEDURE IF EXISTS sp_proses_absensi_dolphin;
DELIMITER $$
CREATE PROCEDURE sp_proses_absensi_dolphin(IN p_tanggal DATE)
BEGIN
  DELETE FROM absensi
   WHERE tipe_karyawan = 'dolphin' AND tanggal = p_tanggal
     AND karyawan_id NOT IN (SELECT karyawan_id FROM jadwal_kerja
                              WHERE tanggal = p_tanggal AND tipe_karyawan = 'dolphin')
     AND karyawan_id NOT IN (SELECT karyawan_id FROM keterangan_absensi
                              WHERE tipe_karyawan = 'dolphin' AND status_verifikasi = 'terverifikasi'
                                AND p_tanggal BETWEEN tanggal_mulai AND tanggal_selesai);

  INSERT INTO absensi (karyawan_id, tipe_karyawan, tanggal, shift_id, jam_masuk, jam_pulang, status, menit_terlambat)
  SELECT k.id, 'dolphin', p_tanggal, s.id,
         TIME(MIN(l.waktu_scan)),
         CASE WHEN COUNT(l.id) > 1 THEN TIME(MAX(l.waktu_scan)) ELSE NULL END,
         CASE
           WHEN COUNT(l.id) = 0 THEN COALESCE(
                (SELECT ka.jenis FROM keterangan_absensi ka
                  WHERE ka.tipe_karyawan = 'dolphin' AND ka.karyawan_id = k.id
                    AND p_tanggal BETWEEN ka.tanggal_mulai AND ka.tanggal_selesai
                    AND ka.status_verifikasi = 'terverifikasi'
                  LIMIT 1), 'alfa')
           WHEN TIMESTAMPDIFF(SECOND, TIMESTAMP(p_tanggal, s.jam_masuk), MIN(l.waktu_scan))
                > s.toleransi_menit * 60 THEN 'terlambat'
           ELSE 'hadir'
         END,
         CASE WHEN COUNT(l.id) = 0 THEN 0
              ELSE GREATEST(0, TIMESTAMPDIFF(MINUTE, TIMESTAMP(p_tanggal, s.jam_masuk), MIN(l.waktu_scan)))
         END
  FROM karyawan_dolphin k
  JOIN jadwal_kerja j ON j.karyawan_id = k.id AND j.tipe_karyawan = 'dolphin' AND j.tanggal = p_tanggal
  JOIN shift s        ON s.id = j.shift_id
  LEFT JOIN log_fingerprint l
         ON l.id_fingerprint = k.id_fingerprint
        AND l.waktu_scan >= TIMESTAMP(p_tanggal, s.jam_masuk) - INTERVAL 2 HOUR
        AND l.waktu_scan <  TIMESTAMP(p_tanggal, s.jam_masuk)
                            + INTERVAL ((MOD(TIME_TO_SEC(s.jam_pulang) - TIME_TO_SEC(s.jam_masuk) + 86400, 86400) DIV 60) + 120) MINUTE
  WHERE k.aktif = 1
  GROUP BY k.id, s.id, s.jam_masuk, s.toleransi_menit, s.jam_pulang
  ON DUPLICATE KEY UPDATE
    shift_id = VALUES(shift_id), jam_masuk = VALUES(jam_masuk), jam_pulang = VALUES(jam_pulang),
    status = VALUES(status), menit_terlambat = VALUES(menit_terlambat);

  INSERT INTO absensi (karyawan_id, tipe_karyawan, tanggal, shift_id, jam_masuk, jam_pulang, status, menit_terlambat)
  SELECT k.id, 'dolphin', p_tanggal, f.shift_id, NULL, NULL, ka.jenis, 0
  FROM karyawan_dolphin k
  JOIN keterangan_absensi ka
    ON ka.tipe_karyawan = 'dolphin' AND ka.karyawan_id = k.id
   AND ka.status_verifikasi = 'terverifikasi'
   AND p_tanggal BETWEEN ka.tanggal_mulai AND ka.tanggal_selesai
  LEFT JOIN jadwal_kerja j
    ON j.karyawan_id = k.id AND j.tipe_karyawan = 'dolphin' AND j.tanggal = p_tanggal
  LEFT JOIN formasi_karyawan f
    ON f.tipe_karyawan = 'dolphin' AND f.karyawan_id = k.id
  WHERE k.aktif = 1 AND j.id IS NULL
  GROUP BY k.id
  ON DUPLICATE KEY UPDATE
    shift_id = VALUES(shift_id), jam_masuk = NULL, jam_pulang = NULL,
    status = VALUES(status), menit_terlambat = 0;
END$$
DELIMITER ;
