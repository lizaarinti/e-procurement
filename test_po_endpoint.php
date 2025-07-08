<?php
// Test endpoint untuk create PO
session_start();

// Simulate user session
$_SESSION['email'] = 'admin@example.com';
$_SESSION['user_id'] = 'admin';
$_SESSION['role_id'] = 1;

// Simulate POST data
$_POST['id_quotation'] = 12;

// Set up environment
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['CONTENT_TYPE'] = 'application/x-www-form-urlencoded';

// Capture output
ob_start();

// Include the controller
require_once 'application/controllers/Purchase_order.php';

// Create controller instance
$ci = new Purchase_order();

// Call the method
$ci->create_from_quotation();

// Get output
$output = ob_get_contents();
ob_end_clean();

echo "=== Controller Response ===\n";
echo $output;
echo "\n=== End Response ===\n";
?>