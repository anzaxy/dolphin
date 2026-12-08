-- Isi absensi realistis untuk minggu ini (30 Nov - 4 Des 2026),
-- berdasarkan jadwal_kerja. Dijalankan sekali; aman diulang (UNIQUE tipe+karyawan+tanggal).
DELETE FROM absensi WHERE tanggal BETWEEN '2026-11-30' AND '2026-12-04';

INSERT INTO absensi (karyawan_id, tipe_karyawan, tanggal, shift_id, jam_masuk, jam_pulang, status, menit_terlambat)
SELECT
    j.karyawan_id,
    j.tipe_karyawan,
    j.tanggal,
    j.shift_id,
    CASE
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.80 THEN s.jam_masuk
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.92
            THEN ADDTIME(s.jam_masuk, SEC_TO_TIME((5 + FLOOR(RAND(CRC32(CONCAT('m', j.tipe_karyawan, j.karyawan_id, j.tanggal))) * 41)) * 60))
        ELSE NULL
    END,
    CASE
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.92 THEN s.jam_pulang
        ELSE NULL
    END,
    CASE
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.80 THEN 'hadir'
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.92 THEN 'terlambat'
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.95 THEN 'izin'
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.975 THEN 'sakit'
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.99 THEN 'cuti'
        ELSE 'alfa'
    END,
    CASE
        WHEN RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) >= 0.80
         AND RAND(CRC32(CONCAT(j.tipe_karyawan, j.karyawan_id, j.tanggal))) < 0.92
        THEN 5 + FLOOR(RAND(CRC32(CONCAT('m', j.tipe_karyawan, j.karyawan_id, j.tanggal))) * 41)
        ELSE 0
    END
FROM jadwal_kerja j
JOIN shift s ON s.id = j.shift_id
WHERE j.tanggal BETWEEN '2026-11-30' AND '2026-12-04'
ON DUPLICATE KEY UPDATE
    shift_id = VALUES(shift_id),
    jam_masuk = VALUES(jam_masuk),
    jam_pulang = VALUES(jam_pulang),
    status = VALUES(status),
    menit_terlambat = VALUES(menit_terlambat);
