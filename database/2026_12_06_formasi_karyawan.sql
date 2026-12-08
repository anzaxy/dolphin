-- Formasi shift karyawan (sesuai alur: area, group A/B/C/D, shift 1/2/3).
-- Dikelola oleh Admin PT Dolphin; satu baris per karyawan per tipe.

CREATE TABLE IF NOT EXISTS `formasi_karyawan` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipe_karyawan` ENUM('yayasan','dolphin') NOT NULL,
  `karyawan_id` INT(10) UNSIGNED NOT NULL,
  `area` VARCHAR(50) DEFAULT NULL,
  `grup` ENUM('A','B','C','D') DEFAULT NULL,
  `shift_id` INT(10) UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_formasi_karyawan` (`tipe_karyawan`, `karyawan_id`),
  KEY `idx_formasi_shift` (`shift_id`),
  CONSTRAINT `fk_formasi_shift` FOREIGN KEY (`shift_id`) REFERENCES `shift` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed awal: area mengikuti bagian, shift mengikuti jadwal terakhir karyawan
-- (fallback Shift 1). Group dibiarkan kosong agar diisi Admin PT Dolphin.
INSERT IGNORE INTO `formasi_karyawan` (`tipe_karyawan`, `karyawan_id`, `area`, `grup`, `shift_id`)
SELECT 'yayasan', k.id, b.nama, NULL,
       COALESCE((SELECT j.shift_id FROM jadwal_kerja j
                  WHERE j.tipe_karyawan = 'yayasan' AND j.karyawan_id = k.id
                  ORDER BY j.tanggal DESC LIMIT 1), 1)
FROM karyawan k LEFT JOIN bagian b ON b.id = k.bagian_id
WHERE k.aktif = 1;

INSERT IGNORE INTO `formasi_karyawan` (`tipe_karyawan`, `karyawan_id`, `area`, `grup`, `shift_id`)
SELECT 'dolphin', d.id, b.nama, NULL,
       COALESCE((SELECT j.shift_id FROM jadwal_kerja j
                  WHERE j.tipe_karyawan = 'dolphin' AND j.karyawan_id = d.id
                  ORDER BY j.tanggal DESC LIMIT 1), 1)
FROM karyawan_dolphin d LEFT JOIN bagian b ON b.id = d.bagian_id
WHERE d.aktif = 1;
