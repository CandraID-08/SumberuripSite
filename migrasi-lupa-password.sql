-- =========================================================================
-- migrasi-lupa-password.sql
-- Menambahkan kolom untuk fitur "Lupa Password" ke tabel `users`.
-- Import lewat phpMyAdmin > database desa_sumberurip_db > tab Import.
-- Aman dijalankan sekali saja (kalau dijalankan 2x akan error "duplicate
-- column", tapi itu artinya kolomnya memang sudah ada, jadi tidak masalah).
-- =========================================================================

ALTER TABLE `users`
    ADD COLUMN `reset_token` VARCHAR(64) NULL DEFAULT NULL AFTER `remember_token`,
    ADD COLUMN `reset_token_expires` DATETIME NULL DEFAULT NULL AFTER `reset_token`;
