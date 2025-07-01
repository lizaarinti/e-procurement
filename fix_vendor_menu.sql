-- Fix vendor menu URL to match the actual route pattern
-- The issue is that the menu URL 'vendors/tender' is being checked as 'vendors' (first segment)
-- but the menu system expects single segment URLs that match controllers

-- Update the vendor tender menu to use the correct URL pattern
UPDATE _user_menu 
SET url = 'vendor_tender'
WHERE id = 44 AND url = 'vendors/tender';

-- Alternatively, if you want to add a proper 'vendors' menu entry for the first segment:
-- INSERT INTO _user_menu (id, title, url, ket, icon, is_main_menu, is_aktif, no_urut) 
-- VALUES (45, 'Vendors Dashboard', 'vendors', 'Vendor Dashboard Access', 'fe-users', '0', '1', '8')
-- ON DUPLICATE KEY UPDATE url = 'vendors';

-- And then add access for role 5 (vendor):
-- INSERT INTO _user_access_menu (role_id, menu_id) 
-- VALUES (5, 45)
-- ON DUPLICATE KEY UPDATE role_id = 5;