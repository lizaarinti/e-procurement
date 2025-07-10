<?php
// Simple script to verify PO menu access
$host = '172.28.1.12';
$username = 'bahari';
$password = 'Seniati12345';
$database = 'eproc';

$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

echo "=== PO Menu Items Check ===\n";

// Check menu items
$query = "SELECT m.id, m.title, m.url, m.icon, m.is_main_menu, m.is_aktif, m.no_urut,
                 GROUP_CONCAT(DISTINCT am.role_id) as allowed_roles
          FROM _user_menu m
          LEFT JOIN _user_access_menu am ON m.id = am.menu_id
          WHERE m.title IN ('Purchase Orders', 'My Purchase Orders', 'Vendor Negotiation')
          GROUP BY m.id, m.title, m.url, m.icon, m.is_main_menu, m.is_aktif, m.no_urut
          ORDER BY m.no_urut";

$result = $mysqli->query($query);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Menu: " . $row['title'] . "\n";
        echo "  URL: " . $row['url'] . "\n";
        echo "  Icon: " . $row['icon'] . "\n";
        echo "  Active: " . ($row['is_aktif'] ? 'Yes' : 'No') . "\n";
        echo "  Allowed Roles: " . ($row['allowed_roles'] ?: 'None') . "\n";
        echo "  Order: " . $row['no_urut'] . "\n";
        echo "---\n";
    }
} else {
    echo "No PO menu items found!\n";
}

$mysqli->close();
?>