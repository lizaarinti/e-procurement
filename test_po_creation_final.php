<?php
// Final test untuk PO creation dengan semua fix
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = '172.28.1.12';
$username = 'bahari';
$password = 'Seniati12345';
$database = 'eproc';

echo "=== Final PO Creation Test ===\n";

$mysqli = new mysqli($host, $username, $password, $database);

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Test queries to ensure all table structures are compatible
echo "1. Testing table structures:\n";

$tables_to_check = [
    'purchase_orders' => 'po_number, id_tender, id_quotation, id_vendor, po_date, total_amount, tax_amount, grand_total',
    'purchase_order_items' => 'id_po, item_name, item_description, quantity, unit, unit_price, total_price',
    'purchase_order_approvals' => 'id_po, approval_level, approver_id, approval_status',
    'purchase_order_approval_config' => 'approval_level, role_id, min_amount, max_amount, is_active'
];

foreach ($tables_to_check as $table => $columns) {
    $result = $mysqli->query("SELECT $columns FROM $table LIMIT 1");
    if ($result === false) {
        echo "  ❌ $table: " . $mysqli->error . "\n";
    } else {
        echo "  ✅ $table: Structure OK\n";
    }
}

// Test winner quotation data
echo "\n2. Testing winner quotation data:\n";
$result = $mysqli->query("
    SELECT vq.*, v.*, t.title as tender_title, 
           COALESCE(pr.delivery_date, t.submission_deadline) as tender_delivery_date
    FROM vendor_quotation vq
    JOIN vendor v ON v.id_vendor = vq.id_vendor
    JOIN tender t ON t.id_tender = vq.id_tender
    LEFT JOIN pengajuan_pembelian_non_investasi pr ON pr.id_pengajuan_pembelian_non_investasi = t.id_pengajuan_pembelian_non_investasi
    WHERE vq.is_winner = 1 AND vq.id_quotation = 16
");

if ($result === false) {
    echo "  ❌ Quotation query: " . $mysqli->error . "\n";
} else if ($result->num_rows == 0) {
    echo "  ⚠️  No winner quotation found with ID 16\n";
} else {
    $quotation = $result->fetch_assoc();
    echo "  ✅ Winner quotation found: " . $quotation['company_name'] . "\n";
    echo "    Total Price: " . $quotation['total_price'] . "\n";
    echo "    Tender: " . $quotation['tender_title'] . "\n";
}

// Test approval config
echo "\n3. Testing approval config:\n";
$test_amount = 13200000;
$result = $mysqli->query("
    SELECT * FROM purchase_order_approval_config 
    WHERE min_amount <= $test_amount 
    AND (max_amount >= $test_amount OR max_amount IS NULL) 
    AND is_active = 1 
    ORDER BY approval_level ASC
");

if ($result === false) {
    echo "  ❌ Approval config query: " . $mysqli->error . "\n";
} else {
    echo "  ✅ Approval config found: " . $result->num_rows . " levels\n";
    while ($row = $result->fetch_assoc()) {
        echo "    Level " . $row['approval_level'] . ": Role " . $row['role_id'] . "\n";
    }
}

// Test quotation items data structure
echo "\n4. Testing quotation items:\n";
$result = $mysqli->query("SELECT * FROM vendor_quotation_items WHERE id_quotation = 16 LIMIT 1");
if ($result === false) {
    echo "  ❌ Quotation items query: " . $mysqli->error . "\n";
} else if ($result->num_rows == 0) {
    echo "  ⚠️  No quotation items found for ID 16\n";
} else {
    $item = $result->fetch_assoc();
    echo "  ✅ Quotation items found\n";
    echo "    Sample item: " . $item['device_type'] . " - " . $item['device_brand'] . "\n";
    echo "    Quantity: " . $item['quantity'] . "\n";
    echo "    Price: " . $item['monthly_rental_price'] . "\n";
}

echo "\n=== Test Complete ===\n";

$mysqli->close();
?>