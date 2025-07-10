-- Add Purchase Order menu to the system

-- 1. Insert main menu "Purchase Management" (if not exists)
INSERT IGNORE INTO `_user_menu` (`id`, `title`, `url`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES (NULL, 'Purchase Management', '#', 'fe-shopping-cart', 0, 1, 80);

-- Get the ID of Purchase Management menu
SET @purchase_menu_id = (SELECT id FROM `_user_menu` WHERE title = 'Purchase Management' AND is_main_menu = 0);

-- 2. Insert Purchase Order submenu
INSERT IGNORE INTO `_user_menu` (`id`, `title`, `url`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES 
(NULL, 'Purchase Orders', 'purchase_order', 'fe-file-text', @purchase_menu_id, 1, 1),
(NULL, 'PO Statistics', 'purchase_order/statistics', 'fe-bar-chart', @purchase_menu_id, 1, 2);

-- 3. Add Vendor PO menu for vendors
INSERT IGNORE INTO `_user_menu` (`id`, `title`, `url`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES (NULL, 'My Purchase Orders', 'vendor_po', 'fe-shopping-bag', 0, 1, 75);

-- 4. Grant access to Admin roles (role_id 1, 2, 3)
INSERT IGNORE INTO `_user_access_menu` (`role_id`, `menu_id`) 
SELECT r.role_id, m.id 
FROM (SELECT 1 as role_id UNION SELECT 2 UNION SELECT 3) r
CROSS JOIN `_user_menu` m 
WHERE m.title IN ('Purchase Management', 'Purchase Orders', 'PO Statistics');

-- 5. Grant access to Vendor role (role_id 4)
INSERT IGNORE INTO `_user_access_menu` (`role_id`, `menu_id`) 
SELECT 4, id FROM `_user_menu` WHERE title = 'My Purchase Orders';

-- 6. Update Quotation menu to include Create PO option (if needed)
UPDATE `_user_menu` SET `url` = 'quotation' WHERE `title` = 'Quotation Management' OR `title` = 'Daftar Quotation';

-- 7. Add Create PO button integration in quotation views
-- This will be handled in the view files

-- Verify the menu structure
SELECT 
    parent.title as parent_menu,
    child.title as child_menu,
    child.url,
    child.icon,
    child.no_urut
FROM `_user_menu` parent
LEFT JOIN `_user_menu` child ON child.is_main_menu = parent.id
WHERE parent.title = 'Purchase Management' OR parent.id = 0
ORDER BY parent.no_urut, child.no_urut;