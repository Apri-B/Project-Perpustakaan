-- Jalankan satu kali pada database perpustakaan yang sudah ada.
-- Tidak menghapus data peminjaman.

ALTER TABLE `loans`
  ADD COLUMN `denda` INT(10) UNSIGNED NOT NULL DEFAULT 0;

UPDATE `loans`
SET `denda` = GREATEST(DATEDIFF(`tgl_kembali`, `jatuh_tempo`), 0) * 1500
WHERE `tgl_kembali` IS NOT NULL;
