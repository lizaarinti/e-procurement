-- Fix PO menu access by adding menu items to database
-- This will resolve the route blocking issue

-- 1. Insert Purchase Order menu for admin
INSERT IGNORE INTO `_user_menu` (`title`, `url`, `ket`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES ('Purchase Orders', 'purchase_order', 'Manage Purchase Orders', 'fe-shopping-cart', 0, 1, 85);

-- 2. Insert Vendor PO menu for vendors
INSERT IGNORE INTO `_user_menu` (`title`, `url`, `ket`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES ('My Purchase Orders', 'vendor_po', 'View My Purchase Orders', 'fe-shopping-bag', 0, 1, 75);

-- 3. Grant access to Admin roles (role_id 1, 2, 3)
INSERT IGNORE INTO `_user_access_menu` (`role_id`, `menu_id`, `can_create`, `can_edit`, `can_delete`) 
SELECT r.role_id, m.id, 1, 1, 1
FROM (SELECT 1 as role_id UNION SELECT 2 UNION SELECT 3) r
CROSS JOIN `_user_menu` m 
WHERE m.title = 'Purchase Orders';

-- 4. Grant access to Vendor role (role_id 4 or 5)
INSERT IGNORE INTO `_user_access_menu` (`role_id`, `menu_id`, `can_create`, `can_edit`, `can_delete`) 
SELECT r.role_id, m.id, 1, 1, 0
FROM (SELECT 4 as role_id UNION SELECT 5) r
CROSS JOIN `_user_menu` m 
WHERE m.title = 'My Purchase Orders';

-- 5. Also add vendor_negotiation to menu if not exists
INSERT IGNORE INTO `_user_menu` (`title`, `url`, `ket`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) 
VALUES ('Vendor Negotiation', 'vendor_negotiation', 'Vendor Negotiation', 'fe-message-circle', 0, 1, 70);

-- 6. Grant vendor_negotiation access to vendors
INSERT IGNORE INTO `_user_access_menu` (`role_id`, `menu_id`, `can_create`, `can_edit`, `can_delete`) 
SELECT r.role_id, m.id, 1, 1, 0
FROM (SELECT 4 as role_id UNION SELECT 5) r
CROSS JOIN `_user_menu` m 
WHERE m.title = 'Vendor Negotiation';

-- 7. Verify the menu structure
SELECT 
    m.id,
    m.title,
    m.url,
    m.icon,
    m.is_main_menu,
    m.is_aktif,
    m.no_urut,
    GROUP_CONCAT(DISTINCT am.role_id) as allowed_roles
FROM `_user_menu` m
LEFT JOIN `_user_access_menu` am ON m.id = am.menu_id
WHERE m.title IN ('Purchase Orders', 'My Purchase Orders', 'Vendor Negotiation')
GROUP BY m.id, m.title, m.url, m.icon, m.is_main_menu, m.is_aktif, m.no_urut
ORDER BY m.no_urut;