<?php
// Debug script to test PO system
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include CodeIgniter bootstrap
require_once('index.php');

// Test database connection
$host = '172.28.1.12';
$username = 'bahari';
$password = 'Seniati12345';
$database = 'eproc';

echo "=== PO System Debug ===\n";

$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Test 1: Check if tables exist
echo "1. Testing table existence:\n";
$tables = ['purchase_orders', 'purchase_order_items', 'vendor', 'tender', 'user'];
foreach ($tables as $table) {
    $result = $mysqli->query("SHOW TABLES LIKE '$table'");
    echo "  $table: " . ($result->num_rows > 0 ? "✓ EXISTS" : "✗ MISSING") . "\n";
}

// Test 2: Check table data
echo "\n2. Testing table data:\n";
$queries = [
    'purchase_orders' => "SELECT COUNT(*) as count FROM purchase_orders",
    'vendor' => "SELECT COUNT(*) as count FROM vendor",
    'tender' => "SELECT COUNT(*) as count FROM tender",
    'user' => "SELECT COUNT(*) as count FROM user"
];

foreach ($queries as $table => $query) {
    $result = $mysqli->query($query);
    $row = $result->fetch_assoc();
    echo "  $table: " . $row['count'] . " records\n";
}

// Test 3: Test the actual JOIN query
echo "\n3. Testing PO list query:\n";
$query = "SELECT po.*, v.company_name, t.tender_title, creator.nama as created_by_name
          FROM purchase_orders po
          JOIN vendor v ON v.id_vendor = po.id_vendor
          JOIN tender t ON t.id_tender = po.id_tender
          LEFT JOIN user creator ON creator.user_id = po.created_by
          ORDER BY po.created_at DESC";

$result = $mysqli->query($query);
if ($result === false) {
    echo "  Query failed: " . $mysqli->error . "\n";
} else {
    echo "  Query executed successfully, returned " . $result->num_rows . " rows\n";
}

// Test 4: Sample data for testing
echo "\n4. Checking for sample data we can use:\n";
$tender_result = $mysqli->query("SELECT id_tender, tender_title FROM tender LIMIT 1");
$vendor_result = $mysqli->query("SELECT id_vendor, company_name FROM vendor LIMIT 1");
$user_result = $mysqli->query("SELECT user_id, nama FROM user LIMIT 1");

if ($tender_result->num_rows > 0 && $vendor_result->num_rows > 0 && $user_result->num_rows > 0) {
    $tender = $tender_result->fetch_assoc();
    $vendor = $vendor_result->fetch_assoc();
    $user = $user_result->fetch_assoc();
    
    echo "  Available data for testing:\n";
    echo "    Tender: " . $tender['tender_title'] . " (ID: " . $tender['id_tender'] . ")\n";
    echo "    Vendor: " . $vendor['company_name'] . " (ID: " . $vendor['id_vendor'] . ")\n";
    echo "    User: " . $user['nama'] . " (ID: " . $user['user_id'] . ")\n";
} else {
    echo "  Missing required data for testing\n";
}

$mysqli->close();
?>