<?php
// Test script untuk debug PO creation
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = '172.28.1.12';
$username = 'bahari';
$password = 'Seniati12345';
$database = 'eproc';

echo "=== Test PO Creation Debug ===\n";

$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Test 1: Check winner quotation
echo "1. Testing winner quotation:\n";
$result = $mysqli->query("SELECT id_quotation, is_winner, id_vendor, id_tender FROM vendor_quotation WHERE is_winner = 1 LIMIT 1");
if ($result->num_rows > 0) {
    $quotation = $result->fetch_assoc();
    echo "  Found winner quotation: ID " . $quotation['id_quotation'] . "\n";
    echo "  Vendor ID: " . $quotation['id_vendor'] . "\n";
    echo "  Tender ID: " . $quotation['id_tender'] . "\n";
    $test_quotation_id = $quotation['id_quotation'];
} else {
    echo "  No winner quotations found\n";
    $test_quotation_id = null;
}

// Test 2: Check if PO already exists
if ($test_quotation_id) {
    echo "\n2. Testing existing PO:\n";
    $result = $mysqli->query("SELECT id_po, po_number FROM purchase_orders WHERE id_quotation = $test_quotation_id");
    if ($result->num_rows > 0) {
        $po = $result->fetch_assoc();
        echo "  PO already exists: " . $po['po_number'] . " (ID: " . $po['id_po'] . ")\n";
    } else {
        echo "  No existing PO found - ready to create\n";
    }
}

// Test 3: Check required tables and data
echo "\n3. Testing required data:\n";
$tables = [
    'vendor_quotation' => "SELECT COUNT(*) as count FROM vendor_quotation WHERE is_winner = 1",
    'vendor' => "SELECT COUNT(*) as count FROM vendor",
    'tender' => "SELECT COUNT(*) as count FROM tender",
    'vendor_quotation_items' => "SELECT COUNT(*) as count FROM vendor_quotation_items"
];

foreach ($tables as $table => $query) {
    $result = $mysqli->query($query);
    $row = $result->fetch_assoc();
    echo "  $table: " . $row['count'] . " records\n";
}

// Test 4: Test the exact query from model
if ($test_quotation_id) {
    echo "\n4. Testing model query:\n";
    $query = "SELECT vq.*, v.company_name, v.email, v.phone, v.address,
                     t.title, t.tender_number, t.estimated_budget,
                     vqi.device_type, vqi.device_brand, vqi.device_model, vqi.device_specification, 
                     vqi.quantity, vqi.monthly_rental_price, vqi.total_monthly_rental, 
                     vqi.rental_period_months, vqi.total_rental_cost
              FROM vendor_quotation vq
              JOIN vendor v ON v.id_vendor = vq.id_vendor
              JOIN tender t ON t.id_tender = vq.id_tender
              LEFT JOIN vendor_quotation_items vqi ON vqi.id_quotation = vq.id_quotation
              WHERE vq.id_quotation = $test_quotation_id";
    
    $result = $mysqli->query($query);
    if ($result === false) {
        echo "  Query failed: " . $mysqli->error . "\n";
    } else {
        echo "  Query executed successfully, returned " . $result->num_rows . " rows\n";
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "  Sample data - Company: " . $row['company_name'] . ", Tender: " . $row['title'] . "\n";
        }
    }
}

$mysqli->close();
?>