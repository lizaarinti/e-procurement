-- SQL untuk menambahkan menu quotation ke sistem
-- Jalankan query ini di database Anda

-- 1. Tambah menu ke _user_menu
INSERT INTO `_user_menu` (`id`, `menu`, `url`, `icon`) 
VALUES (NULL, 'Quotation Management', 'quotation', 'fe-file-text');

-- 2. Berikan akses ke role admin (role_id = 1)
-- Ganti X dengan ID menu yang baru dibuat dari query pertama
INSERT INTO `_user_access_menu` (`id`, `role_id`, `menu_id`, `can_create`, `can_edit`, `can_delete`) 
VALUES (NULL, 1, (SELECT id FROM `_user_menu` WHERE url = 'quotation'), 1, 1, 1);

-- 3. Optional: Berikan akses ke role lain jika diperlukan
-- INSERT INTO `_user_access_menu` (`id`, `role_id`, `menu_id`, `can_create`, `can_edit`, `can_delete`) 
-- VALUES (NULL, 2, (SELECT id FROM `_user_menu` WHERE url = 'quotation'), 1, 1, 0);